# ARArtisan Postman Collection

Import these files into Postman to test the ARArtisan API.

## Files

| File | Description |
|------|-------------|
| `ARArtisan.postman_collection.json` | Main request collection (~80 requests) |
| `ARArtisan.postman_environment.example.json` | Environment template (safe to commit) |
| `ARArtisan.postman_environment.json` | Your local env with secrets — **not in git**; copy from example |
| `generate-collection.php` | Regenerates the collection after route changes |

## Quick Start

### 1. Import into Postman

1. Open Postman → **Import**
2. Import `ARArtisan.postman_collection.json` and `ARArtisan.postman_environment.example.json`
3. Duplicate the example environment as **ARArtisan - Local**, fill in `oauth_client_secret` and `user_password`
4. Choose that environment (top-right dropdown)

**If you see "Request not found" in Postman Web:** delete the old **ARArtisan API** collection from your workspace, then import the JSON file again as a **new** collection. The browser URL may still point to a request ID from a previous import.

**Tip:** Postman Desktop app is more reliable than Postman Web for local API testing.

### Postman Web + localhost (`127.0.0.1:8000`)

If you see **"Cloud agent error: cannot send request"** or **"localhost request not supported"**, you are using **Postman in the browser**. The cloud agent cannot reach your PC's local server.

**Fix (pick one):**

| Option | What to do |
|--------|------------|
| **A. Postman Desktop Agent** (keep using web UI) | Install [Postman Desktop Agent](https://www.postman.com/downloads/postman-agent/), run it, then in Postman Web click **Desktop Agent** (bottom-right) instead of **Cloud Agent** |
| **B. Postman Desktop app** (recommended) | Install [Postman Desktop](https://www.postman.com/downloads/), import the collection there — no agent needed |
| **C. curl** (quick test) | Run from terminal: `curl -c cookies.txt -b cookies.txt http://127.0.0.1:8000/login` |

Until you switch to Desktop Agent or Desktop app, **no local request will work** in Postman Web.

### 2. Configure environment variables

| Variable | Description |
|----------|-------------|
| `base_url` | App URL, e.g. `http://127.0.0.1:8000` |
| `oauth_client_id` | Passport client ID — use **`1`** locally (not `7` from production `.env`) |
| `oauth_client_secret` | From `oauth_clients` table for client `1` — run `php docs/postman/list-oauth-clients.php` |
| `user_email` | Login email (default: `advertiser@arartisan.com`) |
| `user_password` | Login password (default local test: `password`) |
| `team_id`, `campaign_id`, `ad_id` | IDs for path parameters |
| `augmentation_name` | AR experience slug |
| `key2_auth_secret` | Authorization header for `/api/key2` |

### 3. Get an API token (mobile `/api/*` routes)

**Option A – Password grant (recommended for testing)**

1. Set Postman environment:
   - `oauth_client_id` = **`1`** (local DB client; production uses `7` in `.env`)
   - `oauth_client_secret` = secret from `oauth_clients` where `id = 1`
   - `user_email` / `user_password` = your test user
2. Open **Auth → OAuth Token (Password Grant)** and send
3. `access_token` is saved automatically

> **If you get HTTP 500 `Error.`** — restart `php artisan serve` after pulling latest code (JWT deprecation fix in `AppServiceProvider`).
>
> **If you get HTTP 401 `invalid_client`** — wrong `oauth_client_id` or `oauth_client_secret`. Local DB has client **id 1**, not `ARCONNEX_MOBILE_PW_GRANT_ID=7` from production `.env`.

**Option B – Guest identity**

1. Open **Auth → Guest Identity**
2. Send with a unique guest email
3. Token is saved automatically

### 4. Web login (Campaigns, Advertiser, Spark routes)

Laravel requires a **CSRF token** and session cookie. Run these **in order**:

1. **Auth → 1. Get Login Page (CSRF + Session)** — saves `csrf_token`, starts session
2. **Auth → 2. Web Login** — logs in with `advertiser@arartisan.com` / `password`
3. **Auth → 3. Verify Session (Current User)** — should return your user JSON

| Response | Meaning |
|----------|---------|
| **302** → `/home` | Login succeeded |
| **419** | CSRF missing — run step 1 again, then step 2 immediately |
| **422** | Wrong email/password, or account not verified (`verified = 1` required) |

Postman stores cookies in its **cookie jar** automatically — you do not need to copy cookies manually after this flow.

### 5. Test mobile APIs

Open any request under **Mobile API (Authenticated)** and send. Bearer auth uses `{{access_token}}`.

## Collection folders

| Folder | Auth | Description |
|--------|------|-------------|
| **Auth** | None / credentials | OAuth, guest login, web login |
| **Mobile API (Authenticated)** | Bearer token | `/api/*` mobile endpoints |
| **Mobile API (Public)** | None / custom header | Public mobile endpoints |
| **Campaigns & Ads** | Session (mostly) | Campaign CRUD and uploads |
| **Admin** | Session + admin role | User/role management |
| **Advertiser** | Session + advertiser role | Advertiser ad CRUD |
| **Augmentations** | Session | AR experience creation |
| **Spark - Core** | Session | Bootstrap, notifications, billing |
| **Spark - Settings** | Session | Profile, tokens, invitations |
| **Passport OAuth Management** | Session | OAuth client/token UI |
| **Misc** | Varies | Leaderboard, geocode, coupons |

## Regenerating the collection

After adding or changing routes:

```bash
php docs/postman/generate-collection.php
```

Then re-import or replace the collection in Postman.

## Related documentation

See [../API_INTEGRATION.md](../API_INTEGRATION.md) for full endpoint details, validation rules, and known gaps.
