<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Middleware {
	
	public function validateJWT() {

		$CI = &get_instance();

		$Controller = trim($CI->router->fetch_class());  //Controller name
		$Method     = trim($CI->router->fetch_method());  //Method name

		$ExcludeController = array("website", "login", "receipt", "launch", "doc", "signup", "razorpay", "pay");
	    
		if(in_array($Controller, $ExcludeController)) {
			return;
		}

		$cookieName = getenv('JWT_COOKIE_NAME');
        $JwtEncoded = get_cookie($cookieName);

		// Save the intended URL so the login page can redirect back after successful login
        // Only for non-AJAX, non-excluded page requests
        $_neverIntended = array_merge($ExcludeController, ['subscribe', 'signuppayment', 'subscription']);
        if (!$CI->input->is_ajax_request()) {
            $intendedUri = trim($CI->uri->uri_string(), '/');
            if (!empty($intendedUri) && !in_array(explode('/', $intendedUri)[0], $_neverIntended)) {
                $CI->session->set_userdata('intended_url', $intendedUri);
            }
        }

		//check JWT
		if (empty($JwtEncoded)) {
			if ($CI->input->is_ajax_request()) {
				$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
					->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => 'Your session has expired. Please sign in to continue.']))->_display();
				exit;
			}
			$CI->session->set_flashdata('warning', 'Your session has expired. Please sign in to continue.');
			redirect('login', 'refresh');
        }

		try {

			$JwtData = JWT::decode($JwtEncoded, new Key(getenv('JWT_KEY'), 'HS256'));
			\Firebase\JWT\JWT::$leeway = 0;

			if(!empty($JwtData->key)) {

				$RedisData = $CI->redisservice->getCache($JwtData->key);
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

					if ($CI->input->is_ajax_request()) {
						$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
							->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => 'Your session has expired. Please sign in to continue.']))->_display();
						exit;
					}
					$CI->session->set_flashdata('warning', 'Your session has expired. Please sign in to continue.');
					redirect('login', 'refresh');

				} else {

					$CI->pageData['JwtData']    = $RedisData->Value;
					$CI->pageData['JwtToken']   = $JwtEncoded;
					$CI->pageData['JwtUserKey'] = $JwtData->key;
					$CI->pageData['JwtExp']     = (int)($JwtData->exp ?? 0);

					// ── Layer 1: permissions dirty check — rebuild menus on navigation ──
					/* On every non-AJAX page load: compare the role-perms-dirty-{roleUID} Redis
					   timestamp against PermsSeenAt in this user's session. If dirty > seen,
					   call rebuildMenus so the user gets fresh menus immediately on the next page. */
					if (!$CI->input->is_ajax_request()) {
						$_roleUID = (int)($CI->pageData['JwtData']->User->RoleUID ?? 0);
						if ($_roleUID > 0) {
							$_dirtyKey = $CI->redisservice->orgKey('role-perms-dirty-' . $_roleUID);
							$_dirtyData = $CI->redisservice->getCache($_dirtyKey);
							$_dirtyTs = !$_dirtyData->Error ? (int)$_dirtyData->Value : 0;
							$_seenTs  = (int)($CI->pageData['JwtData']->User->PermsSeenAt ?? 0);
							if ($_dirtyTs > 0 && $_dirtyTs !== $_seenTs) {
								$_rebuild = services_post(
									'api/auth/rebuildMenus',
									['sessionKey' => $JwtData->key, 'permsDirtyAt' => $_dirtyTs],
									services_server_headers(),
									3
								);
								/* Only update pageData when rebuildMenus confirms ok:true.
								   Both ok:true and ok:false lack an Error property, so checking
								   empty($Error) passes for both — that caused PermsSeenAt to be
								   overwritten with the unchanged session on failure. */
								if (!empty($_rebuild->ok)) {
									$_fresh = $CI->redisservice->getCache($JwtData->key);
									if (!$_fresh->Error && $_fresh->Value !== null) {
										$CI->pageData['JwtData'] = $_fresh->Value;
									}
								}
								unset($_rebuild, $_fresh);
							}
							unset($_dirtyKey, $_dirtyData, $_dirtyTs, $_seenTs);
						}
						unset($_roleUID);
					}
					// ────────────────────────────────────────────────────────────────────

					// ── Single-session enforcement ───────────────────────────
					// Each login embeds a unique SessionToken in the Redis payload.
					// A parallel login for the same user overwrites UserActiveSession_{uid}
					// in Redis and CurrentSessionToken in DB, so this older token no longer
					// matches and the session is immediately terminated.
					$storedToken = $CI->pageData['JwtData']->User->SessionToken ?? null;
					$userUID     = $CI->pageData['JwtData']->User->UserUID ?? null;

					if ($storedToken && $userUID) {
						$activeKey  = $CI->redisservice->envKey('UserActiveSession_' . $userUID);
						$activeData = $CI->redisservice->getCache($activeKey);

						if ($activeData->Error) {
							// Redis entry expired or missing — fall back to service
							$tokenResp   = services_get('api/users/getCurrentSessionToken?userId=' . (int)$userUID);
							// If service is unreachable, treat as unknown — do not terminate the session
							if ($tokenResp === null) return;
							$activeToken = $tokenResp->Data->CurrentSessionToken ?? null;
						} else {
							$activeToken = $activeData->Value;
						}

						if ($activeToken !== $storedToken && $Controller !== 'billingcheckout') {
							// This session was invalidated by a newer login elsewhere
							$CI->redisservice->deleteCache($JwtData->key);
							delete_cookie(getenv('JWT_COOKIE_NAME'));

							if ($CI->input->is_ajax_request()) {
								$response = new stdClass();
								$response->Error          = true;
								$response->SessionExpired = true;
								$response->Message        = 'Your session has been terminated because your account was logged in from another device or browser.';
								$CI->output
									->set_status_header(401)
									->set_content_type('application/json', 'utf-8')
									->set_output(json_encode($response))
									->_display();
								exit;
							}

							$CI->session->set_flashdata('danger', 'Your session has been terminated as your account was logged in from another device or browser.');
							redirect('login', 'refresh');
						}
					}
					// ────────────────────────────────────────────────────────

					// ── Subscription expiry check ─────────────────────────────────────────────
					$sub = $CI->pageData['JwtData']->Subscription ?? null;
					if ($sub) {
						$endDateTs  = !empty($sub->EndDate) ? strtotime($sub->EndDate) : 0;
						$graceDays  = (int)($sub->GracePeriodDays ?? 7);
						$graceEndTs = $endDateTs + ($graceDays * 86400);
						$isExpired  = ($endDateTs > 0 && time() > $graceEndTs)
									|| in_array($sub->Status ?? '', ['Expired', 'Cancelled', 'Suspended']);

						/* Stale Redis guard: Redis says Active but JWT subEnd has already passed.
						   The session was not invalidated when the subscription expired mid-session.
						   Delete the session key now — user re-logs in and gets a fresh expired session. */
						$_jwtSubEnd = (int)($JwtData->subEnd ?? 0);
						if (!$isExpired && $_jwtSubEnd > 0 && time() >= $_jwtSubEnd) {
							$CI->redisservice->deleteCache($JwtData->key);
							if ($CI->input->is_ajax_request()) {
								$CI->output
									->set_status_header(401)
									->set_content_type('application/json', 'utf-8')
									->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => 'Your session has expired. Please sign in to continue.']))
									->_display();
								exit;
							}
							$CI->session->set_flashdata('warning', 'Your subscription has expired. Please sign in to continue.');
							redirect('login', 'refresh');
						}

						/* Compute grace days remaining once — reused by both the modal and the banner. */
						$_todayMidnight    = strtotime(date('Y-m-d'));
						$_graceEndMidnight = strtotime(date('Y-m-d', $graceEndTs));
						$_graceDaysLeft    = max(0, (int)(($_graceEndMidnight - $_todayMidnight) / 86400));
						$_inGrace          = ($endDateTs > 0 && time() > $endDateTs && time() <= $graceEndTs);

						/* Subscription reminder modal — fires on page loads only, not AJAX.
						   Suppressed on subscription/dashboard (user is already on the renewal page).
						   expiring_soon guarded with time() <= endDateTs so a same-day expiry at e.g. 10 AM
						   does not keep showing "expires today" at 2 PM — expired_today fires instead. */
						$_subModalController = $CI->router->fetch_class();
						$_subModalMethod     = $CI->router->fetch_method();
						$_onSubDashboard     = ($_subModalController === 'subscription' && $_subModalMethod === 'dashboard');
						if ($endDateTs > 0 && !$CI->input->is_ajax_request() && !$_onSubDashboard) {
							$_endMidnight = strtotime(date('Y-m-d', $endDateTs));
							$_daysLeft    = (int)(($_endMidnight - $_todayMidnight) / 86400);
							if ($_daysLeft >= 0 && $_daysLeft <= 7 && time() <= $endDateTs) {
								/* Still before expiry timestamp — subscription is active */
								$CI->pageData['SubscriptionModalType'] = 'expiring_soon';
								$CI->pageData['SubscriptionModalDays'] = $_daysLeft;
							} elseif ($_inGrace) {
								/* Physically expired but within grace window — show remaining grace days */
								$CI->pageData['SubscriptionModalType'] = 'expired_today';
								$CI->pageData['SubscriptionModalDays'] = $_graceDaysLeft;
							}
						}

						/* Grace banner: subscription ended but hard-lock not yet reached */
						if ($_inGrace) {
							$CI->pageData['IsInGrace']          = true;
							$CI->pageData['GraceDaysRemaining'] = $_graceDaysLeft;
						}

							/* subscription/subscriptionrenew controllers must be reachable so expired users can renew */
						if ($isExpired && !in_array($CI->router->fetch_class(), ['signuppayment', 'billingcheckout', 'subscription', 'subscriptionrenew'])) {
							if ($CI->input->is_ajax_request()) {
								$CI->output
									->set_status_header(402)
									->set_content_type('application/json', 'utf-8')
									->set_output(json_encode([
										'Error'               => true,
										'SubscriptionExpired' => true,
										'Message'             => 'Your subscription has expired. Please renew your plan to continue.',
										'RenewUrl'            => base_url('subscription/renew?reason=expired'),
									]))
									->_display();
								exit;
							}
							redirect('subscription/renew?reason=expired', 'refresh');
						}
					}

					// ── PendingPayment gate (paid-plan signup, payment not yet completed) ──
					if (($sub->Status ?? '') === 'PendingPayment') {
						$_ppController = $CI->router->fetch_class();
						/* onboarding is allowed so new Google signup users can complete their
						   profile before being sent to the subscribe page to pick a plan. */
						if (!in_array($_ppController, ['signuppayment', 'billingcheckout', 'onboarding'])) {
							if ($CI->input->is_ajax_request()) {
								$CI->output
									->set_status_header(402)
									->set_content_type('application/json', 'utf-8')
									->set_output(json_encode([
										'Error'          => true,
										'PaymentPending' => true,
										'Message'        => 'Please complete your subscription payment to continue.',
									]))
									->_display();
								exit;
							}
							redirect('subscribe', 'refresh');
						}
					}

					// ── Onboarding check (new Google signup only) ──────────────────
					$isOnboardingDone = (int)($CI->pageData['JwtData']->Org->IsOnboardingComplete ?? 1);
					/* Gate fires ONLY while Status=PendingPayment (initial signup state) and the
					   user has not yet submitted the onboarding form. Once the subscription is
					   Active the gate is skipped unconditionally — an Active user has already
					   subscribed and therefore already completed onboarding. Checking
					   IsOnboardingComplete for Active users would cause a re-login redirect loop
					   if the DB write ever lags behind the Redis session update. */
					$_isPendingPayment = (($sub->Status ?? '') === 'PendingPayment');
					if ($_isPendingPayment && $isOnboardingDone === 0 && $CI->router->fetch_class() !== 'onboarding') {
						if ($CI->input->is_ajax_request()) {
							$CI->output
								->set_status_header(403)
								->set_content_type('application/json', 'utf-8')
								->set_output(json_encode(['Error' => true, 'OnboardingRequired' => true, 'Message' => 'Please complete your organisation setup first.']))
								->_display();
							exit;
						}
						redirect('onboarding', 'refresh');
					}

					// ── Module access check — block URLs not in user's active plan ──────
					$_currentCtrl = strtolower($CI->router->fetch_class());
					$_sysControllers = [
						'dashboard', 'settings', 'subscription', 'subscriptionrenew', 'organisation',
						'globally', 'auth', 'setpassword', 'onboarding',
						'signuppayment', 'billingcheckout', 'razorpay', 'users', 'roles',
						'packinglists', 'transactions', 'profile',
						'branches', 'activitylog', 'barcodeconfig', 'drive', 'printthemes',
						'notifications',
					];
					if (!in_array($_currentCtrl, $_sysControllers, true)) {
						$_subMenus  = $CI->redisservice->getUserCache('submenus') ?? [];
						$_mainMenus = $CI->redisservice->getUserCache('menus')	?? [];
						if (!empty($_subMenus) || !empty($_mainMenus)) {
							$_activeCtrl = [];
							foreach ($_subMenus as $_sm) {
								$_p = explode('/', ltrim($_sm->UrlPath ?? '', '/'));
								if (!empty($_p[0])) $_activeCtrl[$_p[0]] = true;
							}
							foreach ($_mainMenus as $_mm) {
								if (!empty($_mm->IsDirectLink) && !empty($_mm->DirectUrl)) {
									$_p = explode('/', ltrim($_mm->DirectUrl, '/'));
									if (!empty($_p[0])) $_activeCtrl[$_p[0]] = true;
								}
							}
							if (!isset($_activeCtrl[$_currentCtrl])) {
								if ($CI->input->is_ajax_request()) {
									$CI->output
										->set_status_header(403)
										->set_content_type('application/json', 'utf-8')
										->set_output(json_encode(['Error' => true, 'Message' => 'Access denied. This module is not available in your current plan.']))
										->_display();
									exit;
								}
								redirect('dashboard', 'refresh');
							}
						}
					}
					// ─────────────────────────────────────────────────────────────────

					// ── Activate any scheduled plan whose start date has arrived ────
					/* Fire-and-forget: PHP does not wait for a response.
					   CURLOPT_TIMEOUT_MS=1 returns immediately after sending the TCP packet;
					   NestJS still processes the request fully in the background. */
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
					// ─────────────────────────────────────────────────────────

					// Load per-user language file for t() helper
					$_uiLang = $CI->pageData['JwtData']->User->UILanguage ?? 'en';
					$CI->lang->load('app', $_uiLang === 'ta' ? 'tamil' : 'english');

					$uriString = $CI->uri->uri_string;
					if ($uriString === '' || $uriString === '/') {
						redirect('dashboard', 'refresh');
					}

				}

			} else {
				if ($CI->input->is_ajax_request()) {
					$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
						->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => 'Your session has expired. Please sign in to continue.']))->_display();
					exit;
				}
				$CI->session->set_flashdata('warning', 'Your session has expired. Please sign in to continue.');
				redirect('login', 'refresh');
			}

		} catch(\Firebase\JWT\ExpiredException $e) {

			/* Decode the expired payload (no signature check needed — only used for routing). */
			$_subEnd        = 0;
			$_expiredRedisKey = null;
			$_parts = explode('.', $JwtEncoded ?? '');
			if (count($_parts) === 3) {
				$_b64 = strtr($_parts[1], '-_', '+/');
				$_pad = strlen($_b64) % 4;
				if ($_pad > 0) $_b64 .= str_repeat('=', 4 - $_pad);
				$_expiredPayload = json_decode(base64_decode($_b64));
				$_subEnd         = (int)($_expiredPayload->subEnd ?? 0);
				$_expiredRedisKey = $_expiredPayload->key ?? null;
			}

			log_message('debug', '[JWT-EXPIRED] subEnd=' . $_subEnd . ' time=' . time() . ' diff=' . ($_subEnd - time()) . ' redisKey=' . ($_expiredRedisKey ?? 'null'));

			/* JWT was clamped to the subscription grace-end and has since expired.
			   Send the user to login — they will get a fresh 2 h JWT and be redirected to renewal. */
			if ($_subEnd > 0 && time() >= $_subEnd) {
				if ($CI->input->is_ajax_request()) {
					$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
						->set_output(json_encode([
							'Error'          => true,
							'SessionExpired' => true,
							'Message'        => 'Your session has expired. Please sign in to continue.',
						]))->_display();
					exit;
				}
				$CI->session->set_flashdata('warning', 'Your session has expired. Please sign in to continue.');
				redirect('login', 'refresh');
			}

			if ($CI->input->is_ajax_request()) {
				$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
					->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => 'Your session has expired. Please sign in to continue.']))->_display();
				exit;
			}
			$CI->session->set_flashdata('warning', 'Your session has expired. Please sign in to continue.');
			redirect('login', 'refresh');

		} catch (\Firebase\JWT\SignatureInvalidException $e) {

			if ($CI->input->is_ajax_request()) {
				$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
					->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => 'Invalid session. Please sign in again.']))->_display();
				exit;
			}
			$CI->session->set_flashdata('danger', 'Invalid session detected. Please sign in again.');
			redirect('login', 'refresh');

		} catch (Exception $e) {

			if ($CI->input->is_ajax_request()) {
				$CI->output->set_status_header(401)->set_content_type('application/json', 'utf-8')
					->set_output(json_encode(['Error' => true, 'SessionExpired' => true, 'Message' => 'An unexpected session error occurred. Please sign in again.']))->_display();
				exit;
			}
			$CI->session->set_flashdata('danger', 'An unexpected error occurred. Please sign in again.');
			redirect('login', 'refresh');

        }

	}
}