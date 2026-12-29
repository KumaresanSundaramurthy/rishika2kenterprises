<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Middleware {

	public function validateJWT() {

		$CI = &get_instance();

		$Controller = trim($CI->router->fetch_class());
		$Method     = trim($CI->router->fetch_method());

		$ExcludeController = array("website", "login", "receipt", "launch", "doc", "signup", "razorpay", "pay");

		if(in_array($Controller, $ExcludeController)) {
			return;
		}

		$cookieName = getenv('JWT_COOKIE_NAME');
        $JwtEncoded = get_cookie($cookieName);

		// Save intended URL for post-login redirect (non-AJAX only)
        $_neverIntended = array_merge($ExcludeController, ['subscribe', 'signuppayment', 'subscription']);
        if (!$CI->input->is_ajax_request()) {
            $intendedUri = trim($CI->uri->uri_string(), '/');
            if (!empty($intendedUri) && !in_array(explode('/', $intendedUri)[0], $_neverIntended)) {
                $CI->session->set_userdata('intended_url', $intendedUri);
            }
        }

		if (empty($JwtEncoded)) {
			$this->_authFail($CI, 'Your session has expired. Please sign in to continue.');
        }

		try {

			$JwtData = JWT::decode($JwtEncoded, new Key(getenv('JWT_KEY'), 'HS256'));
			\Firebase\JWT\JWT::$leeway = 0;

			if(!empty($JwtData->key)) {

				$RedisData = $CI->upstashservice->getSession($JwtData->key);
				if($RedisData->Error) {

					if (!empty($RedisData->IsConnectionError)) {
						// Redis host unreachable — show friendly error, never expose host details
						if ($CI->input->is_ajax_request()) {
							$CI->output
								->set_status_header(503)
								->set_content_type('application/json', 'utf-8')
								->set_output(json_encode(['Error' => true, 'Message' => 'Service temporarily unavailable. Please try again in a few minutes.']))
								->_display();
							exit;
						}
						$CI->load->view('errors/service_unavailable');
						exit;
					}

					$this->_authFail($CI, 'Your session has expired. Please sign in to continue.');

				} else {

					$CI->pageData['JwtData']    = $RedisData->Value;
					$CI->pageData['JwtToken']   = $JwtEncoded;
					$CI->pageData['JwtUserKey'] = $JwtData->key;
					$CI->pageData['JwtExp']     = (int)($JwtData->exp ?? 0);

					// ── Permissions dirty check — rebuild menus when role permissions change ──
					/* PermsDirtyAt is embedded in the session by NestJS (at login and via fan-out when admin
					   saves role permissions). Zero extra Redis calls — session already loaded above. */
					if (!$CI->input->is_ajax_request()) {
						$_dirtyTs = (int)($CI->pageData['JwtData']->User->PermsDirtyAt ?? 0);
						$_seenTs  = (int)($CI->pageData['JwtData']->User->PermsSeenAt ?? 0);
						if ($_dirtyTs > 0 && $_dirtyTs !== $_seenTs) {
							$_rebuild = services_post(
								'api/auth/rebuildMenus',
								['sessionKey' => $JwtData->key, 'permsDirtyAt' => $_dirtyTs],
								services_server_headers(),
								3
							);
							/* Only update pageData on ok:true — checking empty($Error) passes for both
							   ok values and would overwrite PermsSeenAt with stale data on failure. */
							if (!empty($_rebuild->ok)) {
								$_fresh = $CI->upstashservice->getSession($JwtData->key);
								if (!$_fresh->Error && $_fresh->Value !== null) {
									$CI->pageData['JwtData'] = $_fresh->Value;
								}
							}
							unset($_rebuild, $_fresh);
						}
						unset($_dirtyTs, $_seenTs);
					}

					// ── Single-session enforcement ──
					$storedToken = $CI->pageData['JwtData']->User->SessionToken ?? null;
					$userUID     = $CI->pageData['JwtData']->User->UserUID ?? null;

					if ($storedToken && $userUID) {
						$activeKey   = $CI->redisservice->envKey('UserActiveSession_' . $userUID);
						$activeToken = $CI->upstashservice->get($activeKey);
						if ($activeToken === null) {
							// Upstash miss — fall back to service
							$tokenResp = services_get('api/users/getCurrentSessionToken?userId=' . (int)$userUID);
							// Service unreachable — do not terminate the session
							if ($tokenResp === null) return;
							$activeToken = $tokenResp->Data->CurrentSessionToken ?? null;
						}

						if ($activeToken !== $storedToken && $Controller !== 'billingcheckout') {
							$CI->upstashservice->del($JwtData->key);
							delete_cookie(getenv('JWT_COOKIE_NAME'));
							$this->_authFail($CI, 'Your session has been terminated because your account was logged in from another device or browser.', 'danger');
						}
					}

					// ── Subscription expiry check ──
					$sub = $CI->pageData['JwtData']->Subscription ?? null;
					if ($sub) {
						$endDateTs  = !empty($sub->EndDate) ? strtotime($sub->EndDate) : 0;
						$graceDays  = (int)($sub->GracePeriodDays ?? 7);
						$graceEndTs = $endDateTs + ($graceDays * 86400);
						$isExpired  = ($endDateTs > 0 && time() > $graceEndTs)
									|| in_array($sub->Status ?? '', ['Expired', 'Cancelled', 'Suspended']);

						/* Stale Redis guard: JWT subEnd passed but Redis still says Active.
						   Delete session so user re-logs in and gets a fresh expired state. */
						$_jwtSubEnd = (int)($JwtData->subEnd ?? 0);
						if (!$isExpired && $_jwtSubEnd > 0 && time() >= $_jwtSubEnd) {
							$CI->upstashservice->del($JwtData->key);
							$this->_authFail($CI, 'Your subscription has expired. Please sign in to continue.');
						}

						// Compute grace days once — reused by modal and banner
						$_todayMidnight    = strtotime(date('Y-m-d'));
						$_graceEndMidnight = strtotime(date('Y-m-d', $graceEndTs));
						$_graceDaysLeft    = max(0, (int)(($_graceEndMidnight - $_todayMidnight) / 86400));
						$_inGrace          = ($endDateTs > 0 && time() > $endDateTs && time() <= $graceEndTs);

						/* Subscription reminder modal: fires on page load only, suppressed on sub dashboard.
						   expiring_soon only fires while time() <= endDateTs to avoid showing it after expiry. */
						$_onSubDashboard = ($Controller === 'subscription' && $Method === 'dashboard');
						if ($endDateTs > 0 && !$CI->input->is_ajax_request() && !$_onSubDashboard) {
							$_endMidnight = strtotime(date('Y-m-d', $endDateTs));
							$_daysLeft    = (int)(($_endMidnight - $_todayMidnight) / 86400);
							if ($_daysLeft >= 0 && $_daysLeft <= 7 && time() <= $endDateTs) {
								$CI->pageData['SubscriptionModalType'] = 'expiring_soon';
								$CI->pageData['SubscriptionModalDays'] = $_daysLeft;
							} elseif ($_inGrace) {
								$CI->pageData['SubscriptionModalType'] = 'expired_today';
								$CI->pageData['SubscriptionModalDays'] = $_graceDaysLeft;
							}
						}

						// Grace banner: subscription ended but hard-lock not yet reached
						if ($_inGrace) {
							$CI->pageData['IsInGrace']          = true;
							$CI->pageData['GraceDaysRemaining'] = $_graceDaysLeft;
						}

						// Allow subscription/subscriptionrenew so expired users can renew
						if ($isExpired && !in_array($Controller, ['signuppayment', 'billingcheckout', 'subscription', 'subscriptionrenew'])) {
							$this->_respond($CI, 402, [
								'Error' => true, 'SubscriptionExpired' => true,
								'Message'  => 'Your subscription has expired. Please renew your plan to continue.',
								'RenewUrl' => base_url('subscription/renew?reason=expired'),
							], 'subscription/renew?reason=expired');
						}
					}

					// ── PendingPayment gate ──
					if (($sub->Status ?? '') === 'PendingPayment') {
						/* Allow onboarding so new signup users can complete their profile
						   before being redirected to the subscribe page. */
						if (!in_array($Controller, ['signuppayment', 'billingcheckout', 'onboarding'])) {
							$this->_respond($CI, 402, [
								'Error' => true, 'PaymentPending' => true,
								'Message' => 'Please complete your subscription payment to continue.',
							], 'subscribe');
						}
					}

					// ── Onboarding check (new Google signup only) ──
					/* Gate fires only while Status=PendingPayment and onboarding not done.
					   Active subscription skips this check — avoids re-login loop if DB lags Redis. */
					$isOnboardingDone = (int)($CI->pageData['JwtData']->Org->IsOnboardingComplete ?? 1);
					$_isPendingPayment = (($sub->Status ?? '') === 'PendingPayment');
					if ($_isPendingPayment && $isOnboardingDone === 0 && $Controller !== 'onboarding') {
						$this->_respond($CI, 403, [
							'Error' => true, 'OnboardingRequired' => true,
							'Message' => 'Please complete your organisation setup first.',
						], 'onboarding');
					}

					// ── Module access check — block URLs not in user's active plan ──
					$_currentCtrl = strtolower($CI->uri->segment(1) ?: $Controller);
					/* Internal authenticated APIs available in every plan. `cache` owns the
					   session-slide endpoint used after settings saves; it is not a customer module. */
					$_sysControllers = [
						'dashboard', 'settings', 'subscription', 'subscriptionrenew',
						'globally', 'auth', 'setpassword', 'onboarding',
						'signuppayment', 'billingcheckout', 'cache',
						'notifications',
					];
					if (!in_array($_currentCtrl, $_sysControllers, true)) {
						/* AllowedControllers is embedded in the session at login/refresh — 0 extra Redis calls.
						   Empty array means old session (pre-deploy); skip the check until next login. */
						$_allowedCtrl = (array)($CI->pageData['JwtData']->AllowedControllers ?? []);
						if (!empty($_allowedCtrl) && !in_array($_currentCtrl, $_allowedCtrl, true)) {
							$this->_respond($CI, 403, [
								'Error'   => true,
								'Message' => 'Access denied. This module is not available in your current plan.',
							], 'dashboard');
						}
					}

					// ── Activate any scheduled plan whose start date has arrived ──
					/* Fire-and-forget: returns immediately after sending; NestJS processes in background. */
					$_orgUID = (int)($CI->pageData['JwtData']->Org->OrgUID ?? 0);
					if ($_orgUID > 0 && !$CI->input->is_ajax_request()) {
						$_base = rtrim(getenv('SERVICES_BASE_URL') ?: '', '/');
						if ($_base) {
							$_ch = curl_init($_base . '/api/billing/checkAndActivateScheduledPlan');
							curl_setopt_array($_ch, [
								CURLOPT_POST           => true,
								CURLOPT_POSTFIELDS     => json_encode(['orgUID' => $_orgUID]),
								CURLOPT_RETURNTRANSFER => true,
								CURLOPT_HTTPHEADER     => array_merge(
									['Content-Type: application/json'],
									services_server_headers()
								),
								CURLOPT_TIMEOUT_MS     => 200,
								CURLOPT_NOSIGNAL       => 1,
							]);
							curl_exec($_ch);
							curl_close($_ch);
						}
					}

	$uriString = $CI->uri->uri_string;
					if ($uriString === '' || $uriString === '/') {
						redirect('dashboard');
					}

				}

			} else {
				$this->_authFail($CI, 'Your session has expired. Please sign in to continue.');
			}

		} catch (\Firebase\JWT\ExpiredException $e) {
			$this->_authFail($CI, 'Your session has expired. Please sign in to continue.');
		} catch (\Firebase\JWT\SignatureInvalidException $e) {
			$this->_authFail($CI, 'Invalid session. Please sign in again.', 'danger');
		} catch (Exception $e) {
			$this->_authFail($CI, 'An unexpected error occurred. Please sign in again.', 'danger');
		}

	}

	private function _respond($CI, int $status, array $json, string $redirectTo): void {
		if ($CI->input->is_ajax_request()) {
			$CI->output->set_status_header($status)->set_content_type('application/json', 'utf-8')
				->set_output(json_encode($json))->_display();
			exit;
		}
		redirect($redirectTo, 'refresh');
	}

	private function _authFail($CI, string $message, string $flash = 'warning'): void {
		if ($CI->input->is_ajax_request()) {
			$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
				->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => $message]))->_display();
			exit;
		}
		$CI->session->set_flashdata($flash, $message);
		redirect('login');
	}

}
