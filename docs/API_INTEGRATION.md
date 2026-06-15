# ARArtisan API Integration Document

**Stack:** Laravel 5.6 · Laravel Spark 5 · Laravel Passport · Vue 2 · Axios  
**API prefix:** `/api` (from `RouteServiceProvider`, line 74)  
**Team terminology:** `ARGroup` / `ARGroups` (from `SparkServiceProvider`)  
**Base URL:** `APP_URL` (e.g. `http://127.0.0.1:8000` per `.env`)

---

## Authentication & Headers

| Type | Used by | Middleware | Headers |
|------|---------|------------|---------|
| **Session + CSRF** | Spark/Vue web UI | `web`, `hasTeam`, `auth` | `X-Requested-With: XMLHttpRequest`, `X-CSRF-TOKEN` (from `Spark.csrfToken`) |
| **Passport Bearer** | Mobile AR app, `/api/*` | `auth:api` | `Authorization: Bearer {token}` |
| **Custom header secret** | `/api/key2` | None | `Authorization: {hardcoded secret}` |
| **Role-based** | Admin, Advertiser | `role:admin`, `role:advertiser` | Session auth |

**Rate limiting:** API group uses `throttle:60,1` (`app/Http/Kernel.php`, line 37).

### Environment Variables (API-related)

| Variable | Purpose |
|----------|---------|
| `APP_URL` | Application base URL |
| `ARCONNEX_MOBILE_PW_GRANT_ID`, `ARCONNEX_MOBILE_PW_GRANT_KEY` | OAuth password grant for mobile identity |
| `ARCONNEX_AES_KEY`, `ARCONNEX_MOBILE_PW_GRANT_IV` | Mobile key exchange encryption |
| `VUFORIA_MOBILE_*`, `MOBILE_MEDIA_PATH`, `MOBILE_PUBLIC_PATH` | Vuforia/mobile config (`/api/key`, `/api/key2`) |
| `PUSHER_BEAMS_INSTANCE_ID`, `PUSHER_BEAMS_SECRET_KEY` | Push notification auth |
| `CLOUD_DISK`, `CLOUD_DISK2`, `AWS_*` | Media storage URLs |
| `PASSPORT_PRIVATE_KEY`, `PASSPORT_PUBLIC_KEY` | OAuth token signing |
| `FILESYSTEM_DRIVER` | Campaign image URL generation |

---

## Primary Integration Table

### A. Mobile / Public REST API (`routes/api.php` → `/api/*`)

| Feature/Page | Endpoint | Method | Authentication | Request | Response | Status Codes | Backend File |
|--------------|----------|--------|----------------|---------|----------|--------------|--------------|
| Mobile AR App – Experience view tracking | `/api/experience/{augmentation_name}` | GET | `auth:api` | Query/body: viewer fields passed via `$request->all()` | `{"message":"Success","HitData":{...}}` | 200, 404 | `Api\ARViewController@ExperienceView` · `routes/api.php:22` |
| Mobile AR App – Search | `/api/search` | GET | `auth:api` | None | Paginated `SearchResource`: `{id,name,metafilepath,discription,armode,live_target_display,category_name}` | 200 | `Api\SearchController@index` · `routes/api.php:23` |
| Mobile AR App – Showcase search | `/api/search/showcaseindex` | GET | `auth:api` | None | Paginated `SearchResource` (**broken – undefined `$augmentations`**) | 500 | `Api\SearchController@ShowcaseIndex` · `routes/api.php:25` |
| Mobile AR App – User profile | `/api/profile` | GET | `auth:api` | None | `{"userId","email","photo_url"}` | 200 | `Api\ProfileController@Profile` · `routes/api.php:26` |
| Mobile AR App – Logout | `/api/logout` | GET | `auth:api` | None | `{"success":true,"code":200,"message":"You are Logged out."}` | 200 | `Api\ApiController@logout` · `routes/api.php:27` |
| Mobile AR App – Update user | `/api/update` | POST | `auth:api` | Unknown | **No controller method exists** | — | `Api\ApiController@update` (**missing**) · `routes/api.php:28` |
| Mobile AR App – Pushed experiences | `/api/mypushedexperience/{myteam}` | GET | `auth:api` | Path: `myteam` (team id) | `PullExpResource` or `{"message":"Pushed Experience Not Found!"}` | 200, 404 | `Api\ArCommunicatorController@PullPushedExperience` · `routes/api.php:29` |
| Mobile AR App – Deep link experience | `/api/getdeepexperience/{deepid}` | GET | `auth:api` | Path: `deepid` | `PullExpResource` or 404 message | 200, 404 | `Api\DeepLinkController@GetDeepExperience` · `routes/api.php:30` |
| Mobile AR App – Deep link param | `/api/pulldeeplink/{augmentation_name}` | GET | `auth:api` | Path: `augmentation_name` | `{"success":"DeepLinkFound","DeepLinkparam":<id>}` | 200, 404 | `Api\DeepLinkController@PullDeepLink` · `routes/api.php:31` |
| Mobile AR App – Current user | `/api/user` | GET | `auth:api` | None | User model JSON | 200 | Closure · `routes/api.php:32-34` |
| Mobile AR App – Ad serving | `/api/ad/serve` | GET | `auth:api` | None | `{ad, campaign, advertiser}` (nullable) | 200 | `Api\AdsController@serve` · `routes/api.php:35` |
| Mobile AR App – Ads CRUD | `/api/ads` | GET | `auth:api` | — | `CampaignAd` collection | 200 | `Api\AdsController@index` · `routes/api.php:36` |
| Mobile AR App – Ads CRUD | `/api/ads` | POST | `auth:api` | `name`, `type` (1\|2), `video_url`, `call_to_action_url` | Created `CampaignAd` | 201, 422 | `Api\AdsController@store` · `CampaignAdRequest` |
| Mobile AR App – Ads CRUD | `/api/ads/{ad}` | GET | `auth:api` | Path: `ad` | Single ad + policy check | 200, 403 | `Api\AdsController@show` |
| Mobile AR App – Ads CRUD | `/api/ads/{ad}` | PUT/PATCH | `auth:api` | Same as store | Updated ad | 200, 422 | `Api\AdsController@update` |
| Mobile AR App – Ads CRUD | `/api/ads/{ad}` | DELETE | `auth:api` | Path: `ad` | `{"success":true}` | 200 | `Api\AdsController@destroy` |
| Mobile AR App – AR clouds list | `/api/myarclouds` | GET | `auth:api` | None | `MyTeamsResource` collection | 200 | `Api\ArCommunicatorController@PullCloudList` · `routes/api.php:46-48` |
| Mobile AR App – Team experiences | `/api/exp/{team}` | GET | None | Path: `team` | **Method `TeamViewContoller` missing** | 500 | `Api\ARViewController` · `routes/api.php:52` |
| Campaigns – CTA upload | `/api/campaigns/cta-button-upload` | POST | **None** | Multipart: `cta_btn` | `{"imagePath","imageUrl"}` | 200 | `Api\CampaignsController@uploadCtaButton` · `routes/api.php:53` |
| Campaigns – Brand logo upload | `/api/campaigns/brand-logo/upload` | POST | **None** | Multipart: `brand_logo` | `{"imagePath","imageUrl"}` | 200 | `Api\CampaignsController@uploadBrandLogo` · `routes/api.php:54` |
| Campaigns – Assign ad | `/api/campaigns/{campaign}/ads/{ad}` | POST | **None** | Path params only | Pivot attach result | 200 | `Api\CampaignsController@assignAd` · `routes/api.php:55` |
| Campaigns – Remove ad | `/api/campaigns/{campaign}/ads/{ad}` | DELETE | **None** | Path params only | Pivot detach result | 200 | `Api\CampaignsController@removeAd` · `routes/api.php:56` |
| Campaigns – Video upload | `/api/ads/video-upload` | POST | **None** | Multipart: `video` | `{"videoPath","videoUrl"}` | 200 | `Api\AdsController@videoUpload` · `routes/api.php:58` |
| Mobile AR App – Guest login | `/api/guest-identity` | POST | None | `name`, `email` | OAuth token JSON from `/oauth/token` | 200, 403, 422 | `Api\UserController@guestIdentity` · `routes/api.php:60` |
| Mobile AR App – Social login | `/api/federated-identity` | POST | None | `provider` (facebook\|linkedin), `token`, `deviceid` | OAuth token JSON | 200, 403 | `Api\UserController@federatedIdentity` · `routes/api.php:62` |
| Mobile AR App – Users REST | `/api/users` | GET/POST/GET/PUT/DELETE | `auth:api` | Varies | **Most methods are empty stubs** | — | `Api\UserController` · `routes/api.php:63` |
| Mobile AR App – Push auth | `/api/pusher/beams-auth` | GET | `auth:api` | Query: `user_id` | Pusher Beams token | 200, 401 | `Api\PusherBeams@auth` · `routes/api.php:65` |
| Notifications (API variant) | `/api/notifications/read` | PUT | `auth:api` | `{"notifications":[ids]}` | Empty body | 200 | `NotificationController@markAsRead` · `routes/api.php:66` |
| Mobile AR App – Vuforia keys | `/api/key` | GET | `auth:api` | None | `{"vl","vlv","vli","vra","vri","vrs","vsi","e","b","b2"}` | 200 | `Api\MobileController@index` · `routes/api.php:68` |
| Mobile AR App – Key exchange | `/api/key2` | GET | Custom `Authorization` header | Header must match secret | `{"gid","k","i"}` or `{"message":"Connection Aborted"}` | 200, 400 | `Api\MobileController@keyExchange` · `routes/api.php:69` |

---

### B. Application Web AJAX (Vue components → `routes/web.php`)

| Feature/Page | Endpoint | Method | Authentication | Request | Response | Status Codes | Backend File |
|--------------|----------|--------|----------------|---------|----------|--------------|--------------|
| Campaigns list/create/edit | `/api/campaigns` | GET | `auth` (session) | — | `Campaign` resource collection `{data:[...]}` | 200 | `Api\CampaignsController@index` · `web.php:244` |
| Campaign detail | `/api/campaigns/{id}` | GET | `auth` | Path: campaign id | `Campaign` resource with `ads` | 200 | `Api\CampaignsController@show` |
| Campaign create | `/campaigns` | POST | `auth` | `name`, `start_date`, `end_date`, `campaign_type`, `daily_budget`, `licensed_discount`, `total_amount` | `Campaign` JSON resource | 201, 422 | `CampaignsController@store` · `web.php:242` |
| Campaign update | `/api/campaigns/{id}` | PUT | `auth` | Campaign fields + optional `cta_btn`, `brand_logo`, `landing_page_url` | Updated campaign | 200, 422 | `Api\CampaignsController@update` |
| Campaign delete | `/api/campaigns/{id}` | DELETE | `auth` | Path: id | `{"success":true}` | 200 | `Api\CampaignsController@destroy` |
| Campaign form – CTA upload | `/api/campaigns/cta-button-upload` | POST | Session (no explicit middleware) | `FormData` with `cta_btn` | `{"imagePath","imageUrl"}` | 200 | `campaigns/form.vue` → `Api\CampaignsController@uploadCtaButton` |
| Campaign form – Logo upload | `/api/campaigns/brand-logo/upload` | POST | Session | `FormData` with `brand_logo` | `{"imagePath","imageUrl"}` | 200 | `campaigns/form.vue` |
| Campaign ads manager | `/api/campaigns/{campaignId}/ads/{adId}` | POST/DELETE | Session | Path params | Pivot result | 200 | `campaigns/ads.vue` |
| Ad video upload | `/api/ads/video-upload` | POST | Session | `FormData` with `video` | `{"videoPath","videoUrl"}` | 200 | `campaigns/ads/form.vue` |
| Advertiser ads CRUD | `/advertisers/ads` | GET/POST | `role:advertiser` | Ad fields per `CampaignAdRequest` | `CampaignAd` collection/model | 200, 422 | `Advertisers\AdsController` · `web.php:249` |
| Advertiser ads CRUD | `/advertisers/ads/{id}` | GET/PUT/DELETE | `role:advertiser` | Ad fields | Ad resource / `{"success":true}` | 200, 403, 422 | `store/ads/index.js` |
| Admin user management | `/admin/users` | GET | `role:admin` | — | Paginated users (9/page) | 200 | `admin.vue` → `Api\Admin\UserController@index` · `web.php:264` |
| Admin user search | `/admin/users/search/{term}` | GET | `role:admin` | Path: search term | Paginated users | 200 | `admin.vue` |
| Admin user detail | `/admin/users/{id}` | GET | `role:admin` | Path: user id | `{"user":{...}}` | 200 | `admin.vue` |
| Admin add role | `/admin/users/add-role` | POST | `role:admin` | `id`, `roleEnterprise` | User object or error string | 200 | `admin.vue` |
| Admin remove role | `/admin/users/remove-role` | POST | `role:admin` | `id` | **No return body** | 200 | `admin.vue` |
| AR experience create | `/augmentations` | POST | `auth`, `teamSubscribed` | Multipart per `AugmentationsFormRequest` | Redirect (HTML), not JSON | 302 | `ar-create-form.js` → `AugmentationsController@store` · `web.php:79` |
| AR target preview upload | `/augmentations/create/target` | POST | Session (implicit) | Multipart: `file` | HTML `<img>` tag | 200 | `AjaxUpController@imageview` · `web.php:45` |
| AR logo preview upload | `/augmentations/create/arlogo` | POST | Session | Multipart: `file` | HTML `<img>` | 200 | `AjaxUpController@ArImageview` · `web.php:46` |
| CTA button preview upload | `/augmentations/create/ctaBtn` | POST | Session | Multipart: `file` | HTML `<img>` | 200 | `AjaxUpController@BtnImageview` · `web.php:47` |
| Edit target/logo/CTA | `/augmentations/{id}/edit/{target\|arlogo\|ctaBtn}` | POST | Session | Multipart: `file` | HTML `<img>` | 200 | `AjaxUpController` · `web.php:49-51` |
| Bulk team invitations | `/settings/ARGroups/{team}/bulk-invitations` | POST | `auth`, `role:licensed` | Multipart CSV: `file` | Spark invitation response | 200, 422 | `bulk-send-invitation.js` · `web.php:275` |
| View pack purchase | `/settings/ARGroups/buy/viewpacks` | POST | `auth` | `teamId`, `quantity` | Event result (often `null`) or `{"status":false,"message"}` | 200, 422 | `TeamController@buyViewPacks` · `web.php:279` |
| Manual subscription | `/settings/ARGroups/create/manual/subscription/{team_id}` | POST | `auth` | `plan` | `{"status":true\|false}` | 200, 400 | `TeamController@createSubscription` · `web.php:281` |
| Enterprise cloud create | `/settings/ARGroups/create/enterprise/cloud` | POST | `auth` | `name` | No JSON response | 200 | `create-team.js` · `web.php:283` |
| Hunt leaderboard | `/hunt/leaderboard` | GET | None | — | Blade HTML view | 200 | `HuntController@GetLeaderboardNY_A` · `web.php:168` |
| Auth – Register | `/register` | POST | Guest | Spark registration fields | Redirect / validation errors | 302, 422 | `register-stripe.js` · `web.php:26` |
| Auth – Login | `/login` | POST | Guest | `email`, `password` | Redirect / session | 302, 422 | Spark auth |
| Auth – Password reset email | `/password/email` | POST | Guest | `email` | JSON/redirect | 200 | `web.php:30` |
| Social OAuth redirect | `/login/{provider}` | GET | Guest | Path: provider | OAuth redirect | 302 | `SocialController` · `web.php:38-39` |

---

### C. Laravel Spark Web API (`vendor/laravel/spark/src/Http/routes.php`)

All routes use `web` + `hasTeam` middleware. Consumed by Spark Vue components under `resources/assets/js/spark/`.

| Feature/Page | Endpoint | Method | Authentication | Request | Response | Status Codes | Backend File |
|--------------|----------|--------|----------------|---------|----------|--------------|--------------|
| App bootstrap | `/spark/token` | PUT | Session | — | Refreshed CSRF token | 200 | `spark.js` · Spark `TokenController@refresh` |
| App bootstrap | `/user/current` | GET | Session | — | Current user object | 200 | `spark.js` |
| App bootstrap | `/ARGroups` | GET | Session | — | User's teams | 200 | `spark.js` |
| App bootstrap | `/ARGroups/current` | GET | Session | — | Current team | 200 | `spark.js` |
| Notifications | `/notifications/recent` | GET | Session | — | `{announcements, notifications}` | 200 | `spark.js` · `NotificationController@recent` |
| Notifications | `/notifications/read` | PUT | Session | `{notifications:[ids]}` | Empty | 200 | `spark.js` |
| Support modal | `/support/email` | POST | Session | `from`, `subject`, `message` | Success message | 200 | `spark.js` |
| Settings – Contact | `/settings/contact` | PUT | Session | `name`, `email` | Updated user | 200, 422 | `update-contact-information.js` |
| Settings – Photo | `/settings/photo` | POST | Session | Multipart `photo` | Photo URL | 200, 422 | `update-profile-photo.js` |
| Settings – Password | `/settings/password` | PUT | Session | `current_password`, `password`, `password_confirmation` | Success | 200, 422 | `update-password.js` |
| Settings – 2FA | `/settings/two-factor-auth` | POST/DELETE | Session | `country_code`, `phone` | Success | 200, 422 | `enable/disable-two-factor-auth.js` |
| Settings – API tokens | `/settings/api/tokens` | GET | Session | — | Token list | 200 | `settings/api.js` |
| Settings – API tokens | `/settings/api/token` | POST | Session | `name`, `abilities[]` | New token | 201, 422 | `create-token.js` |
| Settings – API tokens | `/settings/api/token/{id}` | PUT/DELETE | Session | `name`, `abilities` | Updated/deleted | 200 | `tokens.js` |
| Settings – API abilities | `/settings/api/token/abilities` | GET | Session | — | Ability list | 200 | `settings/api.js` |
| Settings – Plans | `/spark/plans` | GET | Session | — | Plan list | 200 | Multiple components |
| Settings – Subscription | `/settings/ARGroups/{team}/subscription` | POST/PUT/DELETE | Session | `plan`, payment fields | Subscription state | 200, 402, 422 | Spark subscription components |
| Settings – Payment method | `/settings/ARGroups/{team}/payment-method` | PUT | Session | Card/Braintree data | Updated | 200, 422 | Payment method components |
| Settings – VAT | `/settings/ARGroups/{team}/payment-method/vat-id` | PUT | Session | `vat_id` | Updated | 200, 422 | `update-vat-id.js` |
| Settings – Coupon | `/settings/ARGroups/{team}/payment-method/coupon` | POST | Session | `coupon` | Redemption result | 200, 422 | `redeem-coupon.js` |
| Settings – Invoices | `/settings/ARGroups/{team}/invoices` | GET | Session | — | Invoice list | 200 | `invoices.js` |
| Settings – Team roles | `/settings/ARGroups/roles` | GET | Session | — | Role definitions | 200 | `team-members.js` |
| Settings – Team detail | `/settings/ARGroups/{team}` | GET | Session | — | Team settings | 200 | `team-settings.js` |
| Settings – Team create | `/settings/ARGroups` | POST | Session | `name`, `slug` | New team | 201, 422 | `create-team.js` |
| Settings – Team name | `/settings/ARGroups/{team}/name` | PUT | Session | `name` | Updated | 200, 422 | `update-team-name.js` |
| Settings – Team photo | `/settings/ARGroups/{team}/photo` | POST | Session | Multipart `photo` | Photo URL | 200 | `update-team-photo.js` |
| Settings – Invitations | `/settings/ARGroups/{team}/invitations` | GET/POST | Session | `email`, `role` | Invitation list/created | 200, 422 | `send-invitation.js` |
| Settings – Pending invites | `/settings/invitations/pending` | GET | Session | — | Pending list | 200 | `pending-invitations.js` |
| Settings – Accept/reject invite | `/settings/invitations/{id}/accept\|reject` | POST | Session | — | Updated membership | 200 | `pending-invitations.js` |
| Settings – Delete invite | `/settings/invitations/{id}` | DELETE | Session | — | Deleted | 200 | `mailed-invitations.js` |
| Settings – Team members | `/settings/ARGroups/{team}/members/{member}` | PUT/DELETE | Session | `role` | Updated/removed | 200, 422 | `team-members.js` |
| Settings – Leave/delete team | `/settings/ARGroups/{team}` | DELETE | Session | — | Team removed | 200 | `current-teams.js` |
| Registration | `/register` | POST | Guest | Spark registration payload | User + team created | 302, 422 | `register-stripe.js` |
| Registration – Coupon | `/coupon/{code}` | GET | Guest | Path: coupon code | Coupon details | 200, 404 | `register-stripe.js` |
| Registration – Geocode | `/geocode/country` | GET | Guest | — | Country list | 200 | `register-stripe.js` |
| Registration – Invitation | `/invitations/{token}` | GET | Guest | Path: invitation token | Invitation details | 200 | `register.js` mixin |
| Tax calculation | `/tax-rate` | POST | Session | Address fields | Tax rate | 200 | `vat.js` mixin |
| Kiosk – Users search | `/spark/kiosk/users/search` | POST | `dev` | Search form fields | User list | 200 | `kiosk/users.js` |
| Kiosk – Announcements | `/spark/kiosk/announcements` | GET/POST/PUT/DELETE | `dev` | `body`, `action_text`, `action_url` | CRUD results | 200, 422 | `kiosk/announcements.js` |
| Kiosk – Metrics | `/spark/kiosk/performance-indicators/*` | GET | `dev` | — | Chart data | 200 | `kiosk/metrics.js` |
| Kiosk – User profile | `/spark/kiosk/users/{id}/profile` | GET | `dev` | — | User profile | 200 | `kiosk/profile.js` |
| Kiosk – Discount | `/spark/kiosk/users/discount/{id}` | POST | `dev` | Discount form | Applied discount | 200, 422 | `kiosk/add-discount.js` |
| Announcements read | `/user/last-read-announcements-at` | PUT | Session | — | Timestamp updated | 200 | `notifications.js` |
| Webhooks | `/webhook/stripe`, `/webhook/braintree` | POST | Stripe/Braintree signature | Provider payload | Acknowledgement | 200 | External services |

---

### D. Laravel Passport OAuth (`AuthServiceProvider` → `Passport::routes()`)

Registered in `app/Providers/AuthServiceProvider.php:38`. Used by Passport Vue components in `resources/assets/js/components/passport/`.

| Feature/Page | Endpoint | Method | Authentication | Request | Response | Status Codes | Backend File |
|--------------|----------|--------|----------------|---------|----------|--------------|--------------|
| OAuth – Token issuance | `/oauth/token` | POST | Client credentials | `grant_type`, `client_id`, `client_secret`, `username`, `password` | `access_token`, `refresh_token`, `expires_in` | 200, 401 | Passport (used internally by `UserController`) |
| Authorized clients | `/oauth/tokens` | GET | Session | — | Token list | 200 | `AuthorizedClients.vue` |
| Authorized clients | `/oauth/tokens/{id}` | DELETE | Session | — | Revoked | 204 | `AuthorizedClients.vue` |
| OAuth clients | `/oauth/clients` | GET/POST/PUT | Session | Client config | Client list/CRUD | 200 | `Clients.vue` |
| Personal access tokens | `/oauth/personal-access-tokens` | GET/POST | Session | `name`, `scopes[]` | Token list / new token | 200, 201 | `PersonalAccessTokens.vue` |
| Personal access tokens | `/oauth/personal-access-tokens/{id}` | DELETE | Session | — | Revoked | 204 | `PersonalAccessTokens.vue` |
| OAuth scopes | `/oauth/scopes` | GET | Session | — | Scope list | 200 | `PersonalAccessTokens.vue` |

---

## Detailed Endpoint Reference (Custom `/api` Routes)

### `POST /api/federated-identity` — Mobile social login

**Controller:** `Api\UserController@federatedIdentity` (`routes/api.php:62`)

**Validation:**

```php
provider: required|in:facebook,linkedin
token: required|string|min:20|max:400
deviceid: required|string|min:20|max:400
```

**Request example:**

```json
{
  "provider": "facebook",
  "token": "EAABwzLixnjYBO...",
  "deviceid": "abc123deviceid456789012"
}
```

**Response example (success):**

```json
{
  "token_type": "Bearer",
  "expires_in": 12960000,
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "refresh_token": "def502..."
}
```

**Errors:** `403 {"error":"No valid token."}` on validation failure.

---

### `POST /api/guest-identity` — Mobile guest login

**Validation:** `name` required string max:255; `email` required email max:355

**Request example:**

```json
{"name": "Guest User", "email": "guest@example.com"}
```

**Response:** Same OAuth token structure as federated identity.

---

### `GET /api/search` — Mobile AR search

**Response example:**

```json
{
  "data": [
    {
      "id": 42,
      "name": "my-experience",
      "metafilepath": "path/to/meta",
      "discription": "Description text",
      "armode": "video",
      "live_target_display": "https://...",
      "category_name": "Generic"
    }
  ],
  "links": {"first": "...", "last": "...", "prev": null, "next": "..."},
  "meta": {"current_page": 1, "per_page": 40, "total": 120}
}
```

---

### `POST /campaigns` vs `GET/PUT/DELETE /api/campaigns` — Campaign split

**Create** uses web route `CampaignsController@store` at `POST /campaigns`.  
**Read/update/delete** use `Api\CampaignsController` at `/api/campaigns/*`.

**Create request example:**

```json
{
  "name": "Summer Campaign",
  "start_date": "2026-06-01",
  "end_date": "2026-08-31",
  "campaign_type": 1,
  "daily_budget": 50,
  "licensed_discount": 10,
  "total_amount": 1500
}
```

**Validation (`CampaignRequest`):** All fields above are `required`.

**Create response example:**

```json
{
  "data": {
    "id": 5,
    "name": "Summer Campaign",
    "start_date": "2026-06-01",
    "end_date": "2026-08-31",
    "campaign_type": 1,
    "daily_budget": 50,
    "active": true,
    "licensed_discount": 10,
    "total_amount": 1500,
    "cta_btn": null,
    "landing_page_url": null,
    "brand_logo": null,
    "hasAds": false,
    "ads": [],
    "status": "active"
  }
}
```

---

### `POST /api/ads/video-upload` — Ad video upload

**Request:** `multipart/form-data` with field `video`

**Response example:**

```json
{
  "videoPath": "campaigns/videos/abc123.mp4",
  "videoUrl": "https://s3.amazonaws.com/arartisan-media1/campaigns/videos/abc123.mp4"
}
```

**Note:** No authentication middleware on this route.

---

## Summary & Gap Analysis

### APIs defined but not used by the frontend (Vue/Spark)

These are intended for the **mobile AR client**, not the web UI:

| Endpoint | Purpose |
|----------|---------|
| `GET /api/experience/{name}` | AR view tracking |
| `GET /api/search`, `/api/search/showcaseindex` | Mobile search |
| `GET /api/profile`, `/api/user`, `/api/logout` | Mobile user session |
| `POST /api/update` | User update (broken – no method) |
| `GET /api/mypushedexperience/{team}` | Pushed experiences |
| `GET /api/getdeepexperience/{id}`, `/api/pulldeeplink/{name}` | Deep linking |
| `GET /api/myarclouds` | AR cloud list |
| `GET /api/exp/{team}` | Team experiences (broken – no method) |
| `GET /api/ad/serve` | Ad serving |
| Full `/api/ads` REST (mobile) | Mobile ad management |
| `POST /api/guest-identity`, `/api/federated-identity` | Mobile auth |
| `apiResource /api/users` | Stub CRUD |
| `GET /api/pusher/beams-auth` | Push notifications |
| `PUT /api/notifications/read` | API-variant notification read |
| `GET /api/key`, `/api/key2` | Vuforia/mobile keys |
| `GET /hunt/leaderboard` | Server-rendered leaderboard (no AJAX) |
| Dev routes: `/thumbs`, `/list2`, `/hunt`, `/showcase-select` | Dev-only Blade pages |
| Commented routes: `/api/register`, `/api/view`, `Route::resource campaigns` | Deprecated/unused |

---

### Frontend API calls without a matching (or correct) backend endpoint

| Frontend call | Issue |
|---------------|-------|
| `axios.post('buy/viewpacks/${teamId}')` in `subscribe-stripe.js` | Relative URL; backend expects `POST /settings/ARGroups/buy/viewpacks` with body `{teamId, quantity}` — **URL and payload shape mismatch** |
| `axios.post('buy/viewpacks')` in `update-subscription.js`, `resume-subscription.js` | Same relative-URL problem |
| `axios.post('create/manual/subscription/${teamId}')` | Backend is `POST /settings/ARGroups/create/manual/subscription/{team_id}` — **missing `/settings/ARGroups/` prefix** |
| `Spark.post('buy/viewpacks/${teamId}')` in `subscribe-stripe.js` | Same viewpack URL issue |
| `PUT /api/notifications/read` in `routes/api.php` | Web UI calls `PUT /notifications/read` (Spark route). API duplicate exists but is **not used by frontend** |
| `POST /api/campaigns` (implied by REST pattern) | Frontend creates via `POST /campaigns` instead — **intentional split but inconsistent** |
| `Route::resource('campaigns')` web controller | No `update`/`destroy` implemented despite resource registration |
| `Route::resource('advertisers/campaigns')` | No `store`/`update`/`destroy` — only Blade views |

---

### Duplicate or deprecated APIs

| Item | Detail |
|------|--------|
| **Dual notification read routes** | `PUT /notifications/read` (Spark/web) and `PUT /api/notifications/read` (Passport) — same controller method, different auth |
| **Dual `/notifications/recent`** | Defined in Spark routes and overridden in `web.php:256` |
| **Dual login/register** | `web.php` overrides Spark's `/login` and `/register` for email verification |
| **Dual ads endpoints** | `/api/ads` (mobile, `auth:api`) vs `/advertisers/ads` (web, `role:advertiser`) vs web `Route::resource('ads')` (views only) |
| **Commented API routes** | `POST /api/register`, `POST /api/view`, `Route::resource('campaigns')` in `api.php` — legacy |
| **SearchController stubs** | `showMyAR`, `showTeamAR`, `showVideoAR`, etc. — defined in controller, never routed |
| **`ApiController@register`** | Method exists; route commented out |

---

### Missing validation or error handling

| Endpoint | Issue |
|----------|-------|
| `POST /api/campaigns/cta-button-upload` | No auth, no file validation |
| `POST /api/campaigns/brand-logo/upload` | No auth, no file validation |
| `POST /api/ads/video-upload` | No auth, no file type/size validation |
| `POST /api/campaigns/{c}/ads/{ad}` | No auth, no ownership check |
| `DELETE /api/campaigns/{c}/ads/{ad}` | No auth |
| `GET /api/exp/{team}` | Route registered; controller method missing → runtime error |
| `POST /api/update` | Route registered; controller method missing |
| `GET /api/search/showcaseindex` | Undefined `$augmentations` variable → 500 error |
| `Api\UserController` index/show/update/destroy | Empty stubs — routes exist but do nothing useful |
| `POST /admin/users/remove-role` | No validation; no response body |
| `AjaxUpController` uploads | No file validation, no explicit auth middleware |
| `TeamController@buyViewPacks` | Returns raw `event()` result instead of structured JSON |
| `TeamController@createEnterpriseCloud` | No validation on `name`; no JSON response |
| `federatedIdentity` | Returns 403 for all validation failures (should be 422) |

---

### Request/response format inconsistencies

| Area | Inconsistency |
|------|---------------|
| **Campaign CRUD** | Create: `POST /campaigns` (web). Read/update/delete: `/api/campaigns/*` (JSON API controller) |
| **Campaign response wrapper** | Vue store expects `{data: ...}` from API; web `store` returns `Campaign` resource directly |
| **Notification mark-read** | Web: `PUT /notifications/read` with session. API duplicate uses `auth:api` — frontend only uses web route |
| **Ads management** | Advertiser portal uses `/advertisers/ads`; campaign UI uses `/api/campaigns/{id}/ads/{ad}` and `/api/ads/video-upload` |
| **Upload auth** | Campaign/ad uploads have no middleware; other campaign operations require `auth` |
| **Error format** | Spark forms expect `{errors: {field: [messages]}}`; mobile APIs return `{error: "..."}` or `{message: "..."}` |
| **Viewpack purchase** | Backend expects `{teamId, quantity}`; frontend sends `this.form` (plan/subscription fields) to wrong URL |
| **Augmentation create** | `ar-create-form.js` uses `Spark.post` expecting JSON; controller returns **redirect**, not JSON |
| **Team naming** | Routes use `ARGroups` but some frontend paths are relative and omit the `/settings/ARGroups/` prefix |

---

## Architecture Overview

```mermaid
flowchart TB
    subgraph clients [Clients]
        WebUI[Vue 2 / Spark Web UI]
        Mobile[Mobile AR App]
        PassportUI[Passport OAuth UI]
    end

    subgraph web [Web Routes - Session + CSRF]
        SparkRoutes[Spark routes.php]
        AppWeb[routes/web.php]
    end

    subgraph api [API Routes - Passport Bearer]
        ApiRoutes[routes/api.php prefix /api]
    end

    WebUI -->|axios / Spark.post| SparkRoutes
    WebUI -->|axios| AppWeb
    PassportUI -->|axios| OAuth[Passport /oauth/*]
    Mobile -->|Bearer token| ApiRoutes
    ApiRoutes -->|internal| OAuth
```

---

## Key Source Files

| File | Role |
|------|------|
| `routes/api.php` | Mobile + public JSON API |
| `routes/web.php` | Web pages, AJAX, admin, campaigns, augmentations |
| `vendor/laravel/spark/src/Http/routes.php` | Spark settings, billing, kiosk |
| `app/Providers/RouteServiceProvider.php` | `/api` prefix, middleware groups |
| `app/Providers/AuthServiceProvider.php` | Passport OAuth routes |
| `resources/assets/js/spark/spark.js` | Core frontend API bootstrap |
| `resources/assets/js/store/campaign/index.js` | Campaign Vuex API calls |
| `resources/assets/js/components/admin.vue` | Admin panel API calls |

---

*Generated from static analysis of routes, controllers, and frontend API calls. Last updated: June 2026.*
