# Subscription Renewal — Architecture, Flow & Bug Reference

**Last updated:** 2026-12-14

---

## Table of Contents

1. [Token lifetimes at a glance](#1-token-lifetimes-at-a-glance)
2. [Scenario: Subscription fully expired at login](#2-scenario-subscription-fully-expired-at-login)
3. [Renewal page URL lifetime](#3-renewal-page-url-lifetime)
4. [Full end-to-end flow](#4-full-end-to-end-flow)
5. [Grace period reference table](#5-grace-period-reference-table)
6. [Key env vars & constants](#6-key-env-vars--constants)
7. [OrgSubscriptionTbl — StartDate rule](#7-orgsubscriptiontbl--startdate-rule)
8. [SubscriptionInvoicesTbl — FromDatetime / ToDatetime](#8-subscriptioninvoicestbl--fromdatetime--todatetime)
9. [ciSuccess response structure](#9-cisuccess-response-structure)
10. [Bug: Infinite redirect loop on subscription/renew](#10-bug-infinite-redirect-loop-on-subscriptionrenew)
11. [Bug: JWT not updated to 12 h after payment](#11-bug-jwt-not-updated-to-12-h-after-payment)
12. [NestJS subEnd enforcement (CiJwtGuard)](#12-nestjs-subend-enforcement-cijwtguard)
13. [JWT payment buffer — subscription expiring within session window](#13-jwt-payment-buffer--subscription-expiring-within-session-window)
14. [Infinity mode on plan cards (MaxUsers / MaxBranches / DurationDays = 0)](#14-infinity-mode-on-plan-cards)
15. [Stale Redis session — subscription expires mid-session](#15-stale-redis-session--subscription-expires-mid-session)

---

## 1. Token lifetimes at a glance

| Token | TTL | Where created |
|---|---|---|
| JWT — normal session | 43200 s (12 h) | NestJS `auth-token.service.ts` |
| JWT — fully expired subscription (payment window) | 7200 s (2 h) | Same — hardcoded cap |
| JWT — after successful payment | 43200 s (12 h) | `reissueJwt` via `billingcheckout/done` |
| `rnt_` renewal sid token | 7200 s (2 h) | Middleware.php + 2 NestJS files |
| `sub_pay_` billing checkout token | 86400 s (24 h) | `subscription.service.ts` |

---

## 2. Scenario: Subscription fully expired at login

> **Fully expired** = EndDate + GracePeriodDays is already in the past.
> Example: Plan ended 2026-11-01, GracePeriodDays = 7 → hard-lock at 2026-11-08.
> User logs in on 2026-12-13 (35 days after hard-lock).

### JWT TTL calculation (`auth-token.service.ts` → `signSession`)

```
graceEndTs     = EndDate_unix + (GracePeriodDays × 86400)
remaining      = graceEndTs > nowSecs  ?  graceEndTs − nowSecs  :  0
isFullyExpired = graceEndTs > 0  AND  graceEndTs <= nowSecs

expiresIn = remaining > 0 AND remaining < maxTtl  →  remaining   (clamped to subscription end)
          : isFullyExpired                         →  7200        (2 h payment window)
          :                                        →  maxTtl      (normal 12 h)
```

| Variable | Value in this scenario |
|---|---|
| `EndDate` | 2026-11-01 00:00:00 UTC |
| `GracePeriodDays` | 7 |
| `graceEndTs` | 2026-11-08 Unix timestamp |
| `nowSecs` (login at 2026-12-13) | > graceEndTs |
| `remaining` | 0 |
| `isFullyExpired` | **true** |
| `maxTtl` (`LOGIN_EXPIRE_SECS`) | 43200 |
| **`expiresIn`** | **7200 s (2 hours)** |

**JWT claims on login:**
```json
{
  "key":    "uuid-54",
  "subEnd": 1762617600,
  "exp":    NOW + 7200,
  "iss":    "app.example.com"
}
```

> Redis session TTL is also capped at 7200 s (session.service.ts uses the same `expiresIn`).

### Why the user is blocked on every page — not just login

Even though the JWT is valid for 2 hours, **CI3 Middleware intercepts every request**:

```
Middleware.php (runs on every page load)
  → reads Redis session
  → Subscription.Status = "Expired"  OR  time() > graceEndTs
  → $isExpired = true
  → generates rnt_ renewal token (TTL 7200 s)
  → redirects to subscription/renew?sid=TOKEN&reason=expired
```

In practice the user **never gets past middleware** until they pay. Every page → renew page.

---

## 3. Renewal page URL lifetime

### Short answer: **2 hours (7200 seconds)**

The `sid` parameter is a 32-char hex token stored in Redis under key `rnt_<token>`. It is recreated on every redirect so it stays fresh while the user is actively browsing.

### Where it is generated (3 places — all TTL = 7200)

| File | Trigger |
|---|---|
| `Middleware.php` | Every CI3 page request on an expired subscription |
| `subscription-check.service.ts` | NestJS subscription-check flow |
| `ci-exception.filter.ts` | NestJS JWT expiry handler (402 response) |

```php
$_rToken = bin2hex(random_bytes(16));
$CI->redisservice->setCache(
    $CI->redisservice->envKey('rnt_' . $_rToken),
    ['orgUID' => 42, 'createdAt' => time()],
    7200
);
redirect('subscription/renew?sid=' . $_rToken . '&reason=expired');
```

### Timeline example

| Event | Time (IST) |
|---|---|
| User logs in (subscription expired) | Dec 13, 10:00 AM |
| `rnt_` token created in Redis | Dec 13, 10:00 AM |
| Renewal URL valid until | **Dec 13, 12:00 noon** |
| URL becomes invalid (Redis key expires) | Dec 13, 12:00 noon |

If the user opens the renewal URL after 2 hours → `sid` gone from Redis → page shows "Invalid Link" → redirect to login.

### Live countdown timer on the renewal page

The page shows a countdown timer (top-left corner) driven by `createdAt` from the Redis `rnt_` value:

| Time remaining | Style | Behaviour |
|---|---|---|
| > 30 min | Teal | Normal |
| 10–30 min | Amber | Warning |
| < 10 min | Red + pulse glow | Urgent |
| 0 | Red "Expired" | `showUIBlock()` → redirect to login after 1.8 s |

---

## 4. Full end-to-end flow

```
1. LOGIN
   User logs in (subscription fully expired)
   → NestJS SessionService.createSession()
   → graceEndTs computed from EndDate + GracePeriodDays
   → isFullyExpired = true → JWT exp = now + 7200 s (2 h cap)
   → Redis session stored with Subscription.Status = "Expired"

2. EVERY REQUEST (Middleware.php)
   CI3 Middleware reads Redis session, sees Status = Expired
   → Generates rnt_ token (TTL 7200 s)
   → Redirects to: /app/subscription/renew?sid=TOKEN&reason=expired

   NOTE: subscriptionrenew is in $_sysControllers so it is never
   redirected to dashboard by the module-access check (see Bug #1).

3. RENEWAL PAGE (/app/subscription/renew)
   Subscriptionrenew::index() validates the sid token from Redis
   → Countdown timer displayed
   → User selects a plan → redirected to billing checkout

4. BILLING CHECKOUT (/app/billing/checkout?t=TOKEN)
   CI3 Middleware: JWT::$leeway = 86400 (24 h) for billingcheckout controller
   → Expired JWT still decoded and accepted
   → NestJS api/billing/* endpoints: clockTolerance = 86400
   → Razorpay checkout widget opens

5. PAYMENT SUCCESS
   JS calls NestJS confirmSubscriptionPayment:
   → Verifies Razorpay signature
   → Updates OrgSubscriptionTbl: Status=Active, EndDate=now+plan days
     (StartDate is NOT touched — see Section 7)
   → Inserts SubscriptionInvoicesTbl row with FromDatetime / ToDatetime
   → refreshSession patches Redis with fresh Active status
   → Returns {Error: false, ...} at top level (see Section 9)

5a. JS on payment success:
   window.location.href = site_url('billingcheckout/done')

6. billingcheckout/done (CI3)
   Middleware decodes expired JWT with 24h leeway → sets JwtUserKey (session key)
   CI3 calls NestJS POST api/billing/reissueJwt with { sessionKey }
   → NestJS reissueJwt:
     a. Reads session from Redis
     b. Calls refreshSession(extendToFull=true):
        - Rebuilds session from DB (picks up new Active status)
        - Sets Redis TTL = full 43200 s (12 h) instead of remaining leftover
     c. Signs fresh JWT: signSession(sessionKey, graceEndTs=0)
        → expiresIn = maxTtl = 43200 s (12 h)
     d. Returns {Error: false, token: "eyJ...", ttlSeconds: 43200}
        (payload is spread flat — no Data wrapper, see Section 9)
   CI3 reads $resp->token and $resp->ttlSeconds (NOT $resp->Data->token)
   → set_cookie(JWT_COOKIE_NAME, $resp->token, 43200)
   → redirect to dashboard

7. DASHBOARD
   Middleware reads Redis: Status=Active, EndDate in future
   → $isExpired = false
   → User reaches dashboard with a 12 h JWT
```

---

## 5. Grace period reference table

| State at login | `remaining` | `isFullyExpired` | JWT `expiresIn` | Middleware behaviour |
|---|---|---|---|---|
| Active, EndDate far away (> 12 h) | > 43200 | false | 43200 s (12 h) | Normal access |
| Active, EndDate within 12 h | < 43200 and > 0 | false | `remaining + SIGNUP_EXPIRE_SECS` | Normal; JWT outlives subscription end so user can pay |
| In grace period (past EndDate, grace not over) | > 0 | false | `remaining + SIGNUP_EXPIRE_SECS` | Shows grace banner; still allows access |
| **Fully expired (past grace period)** | **0** | **true** | **7200 s (2 h)** | Immediate redirect to renew |

---

## 6. Key env vars & constants

| Name | Location | Value (production) | Meaning |
|---|---|---|---|
| `LOGIN_EXPIRE_SECS` | NestJS `.env` | `43200` | Normal session TTL = 12 h |
| `SIGNUP_EXPIRE_SECS` | NestJS `.env` | `7200` | Payment window TTL = 2 h; added on top of `remaining` when subscription is expiring within session window |
| `GracePeriodDays` | `OrgSubscriptionTbl` row | per plan | Days after EndDate before hard-lock |
| `rnt_` TTL | Middleware.php + 2 NestJS files | `7200` | Renewal sid token lifetime |
| `JWT::$leeway` for billingcheckout | Middleware.php | `86400` | Accept expired JWTs up to 24 h past exp on checkout |
| `clockTolerance` for `api/billing/*` | NestJS CiJwtGuard | `86400` | Same 24 h tolerance on NestJS billing endpoints |

---

## 7. OrgSubscriptionTbl — StartDate rule

### Rule: **StartDate is set once at INSERT. Never updated.**

`StartDate` records when the subscription row was first created. It must not change on renewals, upgrades, or plan changes — only the `EndDate`, `Status`, `SectorPlanUID`, etc. are updated.

### Where StartDate is correctly set (INSERT only)

```ts
// signup.service.ts — row creation at signup
{
  SectorPlanUID: sectorPlanUID,
  FinancialYear: billingFy("long"),
  StartDate:     nowDateTime(),   // ← only here
  EndDate:       endDate,
  Status:        status,
  ...
}
```

### All UPDATE queries on OrgSubscriptionTbl — correct form

```sql
-- Renewal / upgrade / plan change
UPDATE Billing.OrgSubscriptionTbl
SET SectorPlanUID=?, FinancialYear=?, EndDate=?, Status='Active',
    GracePeriodDays=?, UpdatedBy=?, UpdatedOn=?
WHERE OrgUID=? AND Status NOT IN ('Cancelled')
ORDER BY StartDate DESC LIMIT 1
```

Notice: **no `StartDate=?`** in the SET clause.

### Files where this rule applies

| File | Method | Note |
|---|---|---|
| `billing-plan.service.ts` | `changePlan()` | Admin plan change |
| `billing-plan.service.ts` | `activatePlanFromOrder()` | Both renewal and upgrade paths share one unified query |
| `razorpay-invoice.service.ts` | Razorpay webhook (non-renewal flow) | Activated via webhook |
| `subscription-checkout.service.ts` | Renewal flow | ✓ already correct |
| `razorpay-invoice.service.ts` | Renewal flow | ✓ already correct |

### Example scenario — what breaks if StartDate is updated

```
Org created:  2025-01-01  → StartDate = 2025-01-01
Plan renewed: 2026-01-01  → EndDate updated to 2027-01-01

If StartDate were also updated:
  → StartDate becomes 2026-01-01 (wrong)
  → Historical billing queries using ORDER BY StartDate break
  → "First subscription date" reporting shows wrong date
  → Grace period logic (ORDER BY StartDate DESC LIMIT 1) may select wrong row
```

---

## 8. SubscriptionInvoicesTbl — FromDatetime / ToDatetime

Two new DATETIME columns were added to record the billing period covered by each invoice.

### ALTER TABLE

```sql
ALTER TABLE Billing.SubscriptionInvoicesTbl
  ADD COLUMN FromDatetime DATETIME NULL AFTER InvoiceDate,
  ADD COLUMN ToDatetime   DATETIME NULL AFTER FromDatetime;
```

### Column naming convention

All columns in `SubscriptionInvoicesTbl` use **PascalCase** (e.g. `InvoiceUID`, `OrgUID`, `InvoiceDate`). The new columns follow the same convention: `FromDatetime` and `ToDatetime`.

### How they are populated (`subscription-billing.service.ts`)

```ts
const now     = new Date().toISOString().replace("T", " ").slice(0, 19);
const endDate = calcPlanEndDate(plan.DurationDays);

await erpKnexWrite("Billing.SubscriptionInvoicesTbl").insert({
  ...
  FromDatetime: now,       // payment timestamp = subscription start
  ToDatetime:   endDate,   // plan end date
  ...
});
```

### Example scenario

```
Plan purchased: 2026-12-13 13:47:08 UTC
Plan duration:  365 days

SubscriptionInvoicesTbl row:
  InvoiceDate   = 2026-12-13
  FromDatetime  = 2026-12-13 13:47:08
  ToDatetime    = 2027-12-13 13:47:08
```

This lets future invoice PDF/email templates show "Valid from Dec 13, 2026 to Dec 13, 2027".

---

## 9. ciSuccess response structure

### Critical architecture note

`ciSuccess` in NestJS **spreads the payload directly at the top level** — there is NO `Data` wrapper:

```ts
// ci-response.ts
export function ciSuccess<T extends object>(payload: T, message?: string): CiResponse<T> {
  return { Error: false, ...(message ? { Message: message } : {}), ...payload };
}
```

**Example:**
```ts
return ciSuccess({ token: freshToken, ttlSeconds: fullTtl });
```

**Actual JSON response body:**
```json
{
  "Error": false,
  "token": "eyJhbGciOiJIUzI1NiJ9...",
  "ttlSeconds": 43200
}
```

**NOT:**
```json
{ "Error": false, "Data": { "token": "...", "ttlSeconds": 43200 } }
```

### Reading the response in CI3 PHP

```php
$resp = services_post('api/billing/reissueJwt', [...], services_server_headers());

// CORRECT
if ($resp && empty($resp->Error) && !empty($resp->token)) {
    $ttl = (int)($resp->ttlSeconds ?? 7200);
    set_cookie(..., $resp->token, $ttl);
}

// WRONG — Data wrapper does not exist
if (!empty($resp->Data->token)) { ... }   // ← always empty
```

### How to spot this mistake in Telegram debug logs

If you add a Telegram alert in the else-branch of this check and see:

```
respError: (empty string)   ← $resp->Error is false (correct success)
respMsg:   (empty)          ← Message field absent (ciSuccess adds it only when passed)
hasToken:  no               ← $resp->Data->token is null because Data doesn't exist
```

Then the response is a flat `ciSuccess` — read `$resp->token` directly.

---

## 10. Bug: Infinite redirect loop on subscription/renew

**Symptom:** Browser loops between `/app/subscription/renew?reason=expired` and `/app/dashboard`.

### Root cause

CI3 Middleware has two separate checks:

```
Check A (lines ~240-260): subscription expiry
  → if expired → redirect to subscription/renew

Check B (lines ~271-303): module access
  → if controller not in $_sysControllers AND not in user's menu list
  → redirect to dashboard
```

`subscriptionrenew` was **not in `$_sysControllers`**. So the loop was:

```
1. User hits any page
   → Check A fires: expired → redirect to /app/subscription/renew

2. /app/subscription/renew loads
   → Check A: expired → would redirect again (but Check B runs first on this controller)
   → Check B: 'subscriptionrenew' not in $_sysControllers
              'subscriptionrenew' not in user's menu list (it's a system page)
              → redirect to /app/dashboard

3. /app/dashboard loads
   → Check A fires: expired → redirect to /app/subscription/renew

4. → back to step 2 → infinite loop
```

### Fix (`Middleware.php`)

```php
$_sysControllers = [
    'dashboard', 'settings', 'subscription', 'subscriptionrenew',  // ← added
    'organisation', 'globally', 'auth', 'setpassword', 'onboarding',
    'signuppayment', 'billingcheckout', 'razorpay', 'users', 'roles',
    'packinglists', 'transactions', 'profile',
    'branches', 'activitylog', 'barcodeconfig', 'drive', 'printthemes',
];
```

### Diagnostic checklist for future redirect loops

1. Open browser DevTools → Network tab → check for a redirect cycle between two URLs.
2. Identify the two controllers involved.
3. Check `Middleware.php` — is either controller absent from `$_sysControllers`?
4. If not in the array AND not in the user's menu list → it will always bounce to dashboard.

---

## 11. Bug: JWT not updated to 12 h after payment

**Symptom:** After a successful renewal payment, the JWT cookie still shows a 2-hour expiry instead of 12 hours. The user is redirected to dashboard but gets kicked back to the renewal page shortly after.

This bug had **two root causes** that were fixed separately.

---

### Root cause A — NestJS class-level guard blocked `reissueJwt`

#### Background

`CiCheckoutController` originally had `@UseGuards(CiJwtGuard)` at the **class level**. In NestJS, a method-level guard **adds to** class-level guards — it does not replace them.

```ts
// Before fix — BROKEN
@UseGuards(CiJwtGuard)          // ← class level: runs on ALL methods
@Controller("api/billing")
export class CiCheckoutController {

  @Post("reissueJwt")
  @UseGuards(CiServerGuard)     // ← method level: adds to class guard
  async reissueJwt(...) { ... }
  //   ↑ Effective guards: CiJwtGuard + CiServerGuard (BOTH required)
}
```

`reissueJwt` is a **server-to-server** call from CI3 (`billingcheckout/done`). It sends no `Authorization: Bearer` header — only the server secret from `services_server_headers()`. With `CiJwtGuard` also running, the guard threw `401 Unauthorized` before the method body ever executed. The cookie was never set.

#### Fix

Move `@UseGuards(CiJwtGuard)` from the class to individual methods:

```ts
// After fix — CORRECT
@Controller("api/billing")
export class CiCheckoutController {

  @Post("createSubscriptionOrder")
  @UseGuards(CiJwtGuard)         // ← only browser-facing methods get CiJwtGuard
  async createSubscriptionOrder(...) { ... }

  @Post("confirmSubscriptionPayment")
  @UseGuards(CiJwtGuard)
  async confirmSubscriptionPayment(...) { ... }

  @Post("reissueJwt")
  @UseGuards(CiServerGuard)      // ← server-to-server: only CiServerGuard
  async reissueJwt(...) { ... }
}
```

#### Example scenario

```
billingcheckout/done calls:
  POST api/billing/reissueJwt
  Headers: { X-Server-Secret: "..." }   ← no Bearer token

With class-level CiJwtGuard:
  CiJwtGuard runs → no Bearer token → throws 401
  → reissueJwt never executes → cookie never set → user gets old 2h JWT

After fix:
  CiServerGuard runs → server secret valid → reissueJwt executes → 12h cookie set
```

---

### Root cause B — CI3 reading wrong response key (`$resp->Data->token`)

Even after Root Cause A was fixed, the JWT still wasn't updating. Telegram debug logs revealed:

```
reissueJwt — result
  jwtExpiresIn: 43200s (12.00h)      ← NestJS returned a perfect 12 h JWT

Billingcheckout::done — cookie NOT set
  respError:  (empty string)         ← $resp->Error is false (success)
  respMsg:    (empty)                ← Message field absent (not passed to ciSuccess)
  hasToken:   no                     ← $resp->Data->token is null
```

NestJS was returning the token correctly. CI3 was looking in the wrong place.

#### The mismatch

```ts
// NestJS — ciSuccess spreads payload flat
return ciSuccess({ token: freshToken, ttlSeconds: fullTtl });
// Actual JSON: { "Error": false, "token": "eyJ...", "ttlSeconds": 43200 }
```

```php
// CI3 before fix — looking for Data wrapper that does not exist
if (!empty($resp->Data->token)) {       // ← always null
    set_cookie(..., $resp->Data->token, ...);
}
```

#### Fix (`Billingcheckout.php`)

```php
// After fix — read top-level keys
if ($resp && empty($resp->Error) && !empty($resp->token)) {
    $ttl = max(60, (int)($resp->ttlSeconds ?? 7200));
    set_cookie(getenv('JWT_COOKIE_NAME'), $resp->token, $ttl);
}
```

#### How the Telegram logs pointed to this

The key insight from the debug output:

| Log field | Value | What it means |
|---|---|---|
| `respError: ` (empty) | `$resp->Error` = `false` | Response is a success — `ciSuccess` returned `Error: false` |
| `respMsg: (empty)` | `$resp->Message` = null | `ciSuccess` only adds `Message` when explicitly passed — confirms flat structure |
| `hasToken: no` | `$resp->Data->token` = null | `Data` property never existed — payload is at root level |

The absence of `Message` is the tell: a `Data`-wrapper API would always include a `Message` field. `ciSuccess` only adds `Message` when the caller explicitly passes it — no message = flat spread.

---

### refreshSession after payment — why it is needed

After payment succeeds, the Redis session still holds the **old** `Subscription.Status = "Expired"`. Simply signing a new JWT does not fix the middleware check — the middleware reads Redis, not the JWT.

`refreshSession(session, extendToFull=true)` does three things:

1. **Invalidates stale role caches** (menus, submenus, module actions, tabs)
2. **Re-reads the user and subscription from DB** — picks up `Status = Active` and the new `EndDate`
3. **Resets Redis TTL to full 43200 s** (instead of the leftover 2 h cap from the expired session)

```ts
// session.service.ts
const ttl = extendToFull
  ? this.tokens.sessionTtlSeconds          // 43200 — full 12 h
  : (remainingTtl > 0 ? remainingTtl : this.tokens.sessionTtlSeconds);

await this.redis.set(session.key, built.payload, ttl);
```

Without `extendToFull=true`, the Redis session would expire in whatever was left of the original 2 h window, and the user would be kicked to the renewal page again shortly after payment.

### Complete sequence after payment

```
1. confirmSubscriptionPayment (NestJS)
   → DB: OrgSubscriptionTbl.Status = Active, EndDate = new date
   → DB: SubscriptionInvoicesTbl row inserted
   → Redis: refreshSession (Expired → Active, TTL reset to 43200 s)
   → Returns {Error: false} to JS

2. JS: window.location.href = 'billingcheckout/done'

3. billingcheckout/done (CI3 → NestJS server-to-server)
   → NestJS reissueJwt:
     a. Reads session from Redis (now Active, TTL 43200)
     b. refreshSession(extendToFull=true) again (belt-and-suspenders)
     c. signSession(key, graceEndTs=0) → expiresIn = 43200
     d. Returns {Error: false, token: "eyJ...", ttlSeconds: 43200}
   → CI3: set_cookie(JWT_COOKIE_NAME, $resp->token, 43200)

4. redirect to dashboard
   → Middleware: Redis Status=Active → $isExpired=false → user through
   → JWT: 12 h validity
```

---

## 12. NestJS subEnd enforcement (CiJwtGuard)

### Problem

`CiJwtGuard` validated only the JWT signature and `exp` (session TTL). Someone could call NestJS endpoints directly with a valid JWT whose `subEnd` had already passed and get data back — bypassing the subscription check entirely.

### Fix — `src/common/guards/ci-jwt.guard.ts`

After signature verification, the guard now reads `subEnd` from the JWT claims:

```ts
const subEnd = Number(req.jwtClaims?.subEnd ?? 0);
if (subEnd > 0 && Math.floor(Date.now() / 1000) >= subEnd) {
  const allowed = this.reflector.getAllAndOverride<boolean>("allowExpiredSub", [
    context.getHandler(), context.getClass(),
  ]) ?? false;
  if (!allowed) {
    throw new HttpException(
      { message: "Your subscription has expired...", subscriptionExpired: true },
      HttpStatus.PAYMENT_REQUIRED,   // 402
    );
  }
}
```

### `@AllowExpiredSub()` decorator

Billing and renewal endpoints must remain reachable even when the subscription is expired (the user needs to pay). Decorate these controllers to bypass the `subEnd` gate:

| Controller | Route prefix | Why allowed |
|---|---|---|
| `CiCheckoutController` | `api/billing` | Payment order creation + confirmation |
| `RenewalController` | `api/renew` | Renewal order creation |
| `SubscribeController` | `api/subscribe` | Subscription management |
| `SubscriptionController` | `api/subscription` | Subscription dashboard data |

```ts
@Controller("api/renew")
@UseGuards(CiJwtGuard)
@AllowExpiredSub()          // ← bypass subEnd gate for this whole controller
export class RenewalController { ... }
```

All other controllers (~46) automatically return **HTTP 402** `{ SubscriptionExpired: true }` when `subEnd` has passed.

### Bug: `CiExceptionFilter` was swallowing 402 as 200

`CiExceptionFilter` (applied via `@UseFilters`) catches all `HttpException` instances. Before the fix, any status that wasn't 401 or 5xx fell through to:

```ts
res.status(HttpStatus.OK).json(ciError(message));  // ← 402 became 200
```

**Fix** — added a dedicated 402 case before the fallback:

```ts
if (status === HttpStatus.PAYMENT_REQUIRED) {
  res.status(HttpStatus.PAYMENT_REQUIRED).json({ ...ciError(message), SubscriptionExpired: true });
  return;
}
```

Now the browser receives a real **402** with `SubscriptionExpired: true` and the JS can redirect to the renewal page.

### What `subEnd` holds in the JWT

```
subEnd = graceEndTs = EndDate_unix + (GracePeriodDays × 86400)
```

`subEnd = 0` means no subscription end date (unlimited / enterprise plan). The guard skips the check when `subEnd = 0`.

---

## 13. JWT payment buffer — subscription expiring within session window

### Problem

When a subscription's grace period ends in, say, 2 hours, `signSession` issued a JWT with `expiresIn = 2h` (clamped to `remaining`). The JWT expired **exactly** when the subscription ended, leaving the user with no live session to reach the payment page.

### Fix — `src/auth/services/auth-token.service.ts`

```ts
// Before
expiresIn = remaining > 0 && remaining < maxTtl ? remaining : ...

// After
expiresIn = remaining > 0 && remaining < maxTtl
  ? remaining + this.signupTtlSeconds   // ← adds SIGNUP_EXPIRE_SECS buffer
  : ...
```

`signupTtlSeconds` reads from `SIGNUP_EXPIRE_SECS` env var (default **7200 s = 2 h**).

### Scenarios

| Subscription state | Before fix | After fix |
|---|---|---|
| Grace ends in 6 h | JWT = 6 h → locked out at grace end | JWT = 8 h → 2 h to pay after grace |
| Grace ends in 1 h | JWT = 1 h → locked out immediately | JWT = 3 h → 2 h to pay after grace |
| Already fully expired | JWT = 2 h | JWT = 2 h (unchanged) |
| Active, 1+ year left | JWT = 12 h | JWT = 12 h (unchanged) |

The `subEnd` JWT claim is **not changed** — it still holds `graceEndTs`. Only `exp` is extended. This means the CI3 middleware and NestJS `CiJwtGuard` still know the exact moment the subscription ended.

### Scope

`signSession` is called in two places only:

| Caller | graceEndTs passed | Affected? |
|---|---|---|
| `session.service.ts` (login / refresh) | From Redis subscription data | ✅ Yes — intended |
| `ci-checkout.controller.ts` (reissueJwt) | `0` (no end date after payment) | ❌ No — `remaining = 0`, condition false |

---

## 14. Infinity mode on plan cards

### Rule

In `SectorPlanTbl`, a value of **0** for `MaxUsers`, `MaxBranches`, or `DurationDays` means **unlimited** (Enterprise / custom plans). The signup plan card UI must show ∞ instead of hiding the field.

### How it was broken

`_suRenderPlanCards()` in `signup/view.php` guarded every meta field with `> 0`:

```js
if (plan.MaxUsers && parseInt(plan.MaxUsers) > 0) { ... }  // 0 → skipped → empty card
```

Enterprise plan cards showed no meta at all.

### Fix

```js
/* -1 = field not present (null/undefined) → skip; 0 = unlimited → show ∞ */
var maxUsers    = plan.MaxUsers    != null ? parseInt(plan.MaxUsers)    : -1;
var maxBranches = plan.MaxBranches != null ? parseInt(plan.MaxBranches) : -1;
var durDays     = plan.DurationDays != null ? parseInt(plan.DurationDays) : -1;

if (maxUsers >= 0) {
  metaHtml += maxUsers === 0
    ? '<span><i class="ph ph-infinity"></i> Unlimited users</span>'
    : '<span><i class="ph ph-user"></i> Up to ' + maxUsers + ' user' + (maxUsers === 1 ? '' : 's') + '</span>';
}
// same pattern for maxBranches and durDays (durDays === 0 → "Lifetime")
```

### Display mapping

| DB value | Display |
|---|---|
| `null` / `undefined` | Field hidden (not applicable to this plan) |
| `0` | ∞ Unlimited users / branches; Lifetime (for duration) |
| `> 0` | "Up to N users", "N yr", etc. |

---

## 15. Stale Redis session — subscription expires mid-session

### The problem

When a subscription expires **during** an active user session:

- Redis still holds the **old `Active` status** (written at login, never refreshed mid-session).
- The JWT `subEnd` claim equals `graceEndTs` (EndDate_unix + GracePeriodDays × 86400). It was set at login with a future timestamp — it was not "expired" then.
- Both CI3 `Middleware.php` and NestJS `CiJwtGuard` only see `subEnd` from the JWT, so until the JWT itself expires the user keeps full access even though the subscription has lapsed.

### The fix

**`application/hooks/Middleware/Middleware.php`** — added a cross-check after the normal `$isExpired` computation:

```php
$_jwtSubEnd = (int)($JwtData->subEnd ?? 0);
if (!$isExpired && $_jwtSubEnd > 0 && time() >= $_jwtSubEnd) {
    // Redis session is stale — subscription expired mid-session.
    // Delete only this session key; all other Redis data is untouched.
    $CI->redisservice->deleteCache($JwtData->key);

    if ($CI->input->is_ajax_request()) {
        $CI->output
            ->set_status_header(401)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode([
                'Error'          => true,
                'SessionExpired' => true,
                'Message'        => 'Your session has expired. Please sign in to continue.',
            ]))
            ->_display();
        exit;
    }
    $CI->session->set_flashdata('warning', 'Your subscription has expired. Please sign in to continue.');
    redirect('login', 'refresh');
}
```

### What gets deleted

Only `$JwtData->key` — the per-session Redis key (e.g. `r2k-session-{orgUID}-{userUID}-{token}`).  
No other Redis data (Upstash cache, role-action caches, etc.) is touched.

### Flow after deletion

```
User hits any page mid-session
        ↓
Middleware: !$isExpired (Redis says Active) BUT time() >= $_jwtSubEnd
        ↓
deleteCache($JwtData->key)  ← session key removed
        ↓
AJAX request  → 401 JSON { SessionExpired: true }
Normal request → redirect to /login  (flash: "subscription expired")
        ↓
User logs in again  → auth-token.service.ts creates fresh JWT
        ↓
erp-session.guard.ts sees Status=Expired|EndDate passed → 402
        ↓
Middleware.php sees $isExpired=true → redirect to subscription/renew
```

### Key invariant

`subEnd` in the JWT = `graceEndTs` = `EndDate_unix + (GracePeriodDays × 86400)`.  
When `time() >= subEnd`, grace is exhausted; there is no extra time left. Deleting the session forces a fresh login where the normal expiry path takes over immediately.
