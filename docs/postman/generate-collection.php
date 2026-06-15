<?php
/**
 * Generates docs/postman/ARArtisan.postman_collection.json
 * Run: php docs/postman/generate-collection.php
 */

$bearer = [
    'type' => 'bearer',
    'bearer' => [['key' => 'token', 'value' => '{{access_token}}', 'type' => 'string']],
];

$sessionHeaders = [
    ['key' => 'X-Requested-With', 'value' => 'XMLHttpRequest'],
    ['key' => 'X-CSRF-TOKEN', 'value' => '{{csrf_token}}'],
    ['key' => 'Accept', 'value' => 'application/json'],
];

$getLoginPageScript = [[
    'listen' => 'test',
    'script' => [
        'type' => 'text/javascript',
        'exec' => [
            'pm.test("Login page loaded", function () {',
            '    pm.response.to.have.status(200);',
            '});',
            '',
            'const body = pm.response.text();',
            'const match = body.match(/name="csrf-token" content="([^"]+)"/);',
            '',
            'if (match) {',
            '    pm.environment.set("csrf_token", match[1]);',
            '    pm.collectionVariables.set("csrf_token", match[1]);',
            '    console.log("CSRF token saved:", match[1]);',
            '} else {',
            '    console.error("CSRF token not found in login page HTML");',
            '}',
        ],
    ],
]];

$webLoginScript = [[
    'listen' => 'prerequest',
    'script' => [
        'type' => 'text/javascript',
        'exec' => [
            'if (!pm.environment.get("csrf_token")) {',
            '    console.warn("csrf_token is empty — run Auth → 1. Get Login Page first");',
            '}',
        ],
    ],
], [
    'listen' => 'test',
    'script' => [
        'type' => 'text/javascript',
        'exec' => [
            'pm.test("Login successful (redirect to home)", function () {',
            '    pm.expect(pm.response.code).to.be.oneOf([200, 302]);',
            '});',
            '',
            'if (pm.response.code === 419) {',
            '    console.error("419 CSRF mismatch — run 1. Get Login Page immediately before Web Login");',
            '}',
            '',
            'const jar = pm.cookies.jar();',
            'jar.get(pm.environment.get("base_url") + "/login", function (err, cookies) {',
            '    if (err) { console.error(err); return; }',
            '    const session = cookies.find(c => c.name === "laravel_session");',
            '    if (session) {',
            '        pm.environment.set("session_cookie", "laravel_session=" + session.value);',
            '        console.log("Session cookie saved");',
            '    }',
            '});',
        ],
    ],
]];

function uuid(): string
{
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function buildUrl(string $path): array
{
    $query = [];
    $queryString = '';

    if (strpos($path, '?') !== false) {
        [$path, $queryString] = explode('?', $path, 2);
        parse_str($queryString, $params);
        foreach ($params as $key => $value) {
            $query[] = ['key' => $key, 'value' => (string) $value];
        }
    }

    $trimmed = ltrim($path, '/');
    $segments = $trimmed === '' ? [] : explode('/', $trimmed);
    $raw = '{{base_url}}' . ($trimmed === '' ? '' : '/' . $trimmed);
    if ($queryString !== '') {
        $raw .= '?' . $queryString;
    }

    $url = [
        'raw' => $raw,
        'host' => ['{{base_url}}'],
        'path' => $segments,
    ];

    if ($query !== []) {
        $url['query'] = $query;
    }

    return $url;
}

function req(string $name, string $method, string $path, array $opts = []): array
{
    $item = [
        'id' => uuid(),
        'name' => $name,
        'request' => array_merge([
            'method' => $method,
            'header' => $opts['headers'] ?? [],
            'url' => buildUrl($path),
            'description' => $opts['description'] ?? '',
        ], array_filter([
            'auth' => $opts['auth'] ?? null,
            'body' => $opts['body'] ?? null,
        ])),
    ];

    if (!empty($opts['event'])) {
        $item['event'] = $opts['event'];
    }

    return $item;
}

function folder(string $name, array $items, ?array $auth = null, ?string $description = null): array
{
    $folder = [
        'id' => uuid(),
        'name' => $name,
        'item' => $items,
    ];
    if ($auth) {
        $folder['auth'] = $auth;
    }
    if ($description) {
        $folder['description'] = $description;
    }
    return $folder;
}

function jsonBody(array $data): array
{
    return [
        'mode' => 'raw',
        'raw' => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
        'options' => ['raw' => ['language' => 'json']],
    ];
}

function formBody(array $fields): array
{
    $formdata = [];
    foreach ($fields as $field) {
        $formdata[] = $field;
    }
    return ['mode' => 'formdata', 'formdata' => $formdata];
}

$saveTokenScript = [[
    'listen' => 'test',
    'script' => [
        'type' => 'text/javascript',
        'exec' => [
            'if (pm.response.code === 200) {',
            '    const json = pm.response.json();',
            '    if (json.access_token) {',
            '        pm.environment.set("access_token", json.access_token);',
            '        pm.collectionVariables.set("access_token", json.access_token);',
            '    }',
            '    if (json.refresh_token) {',
            '        pm.environment.set("refresh_token", json.refresh_token);',
            '    }',
            '}',
        ],
    ],
]];

$collection = [
    'info' => [
        '_postman_id' => uuid(),
        'name' => 'ARArtisan API',
        'description' => "Postman collection for the ARArtisan Laravel application.\n\n## Web login (required for Campaigns, Spark, Admin)\n1. Run **Auth → 1. Get Login Page (CSRF + Session)**\n2. Run **Auth → 2. Web Login**\n3. Postman stores session cookies automatically for later requests\n\nWithout step 1, login returns **419 Page Expired** (missing CSRF token).\n\n## Mobile API\nRun **OAuth Token** or **Guest Identity** to set `access_token` for `/api/*` routes.\n\nSee `docs/postman/README.md` and `docs/API_INTEGRATION.md`.",
        'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
    ],
    'variable' => [
        ['key' => 'base_url', 'value' => 'http://127.0.0.1:8000'],
        ['key' => 'access_token', 'value' => ''],
    ],
    'item' => [
        folder('Auth', [
            req('OAuth Token (Password Grant)', 'POST', '/oauth/token', [
                'description' => 'Obtain Passport access token. Saves token to environment automatically.',
                'headers' => [['key' => 'Accept', 'value' => 'application/json']],
                'body' => [
                    'mode' => 'urlencoded',
                    'urlencoded' => [
                        ['key' => 'grant_type', 'value' => 'password'],
                        ['key' => 'client_id', 'value' => '{{oauth_client_id}}'],
                        ['key' => 'client_secret', 'value' => '{{oauth_client_secret}}'],
                        ['key' => 'username', 'value' => '{{user_email}}'],
                        ['key' => 'password', 'value' => '{{user_password}}'],
                        ['key' => 'scope', 'value' => ''],
                    ],
                ],
                'event' => $saveTokenScript,
            ]),
            req('OAuth Token (Refresh)', 'POST', '/oauth/token', [
                'description' => 'Refresh an expired access token.',
                'headers' => [['key' => 'Accept', 'value' => 'application/json']],
                'body' => [
                    'mode' => 'urlencoded',
                    'urlencoded' => [
                        ['key' => 'grant_type', 'value' => 'refresh_token'],
                        ['key' => 'refresh_token', 'value' => '{{refresh_token}}'],
                        ['key' => 'client_id', 'value' => '{{oauth_client_id}}'],
                        ['key' => 'client_secret', 'value' => '{{oauth_client_secret}}'],
                        ['key' => 'scope', 'value' => ''],
                    ],
                ],
                'event' => $saveTokenScript,
            ]),
            req('Guest Identity', 'POST', '/api/guest-identity', [
                'description' => 'Mobile guest login. Returns OAuth token JSON.',
                'headers' => [['key' => 'Accept', 'value' => 'application/json'], ['key' => 'Content-Type', 'value' => 'application/json']],
                'body' => jsonBody(['name' => 'Guest User', 'email' => 'guest@example.com']),
                'event' => $saveTokenScript,
            ]),
            req('Federated Identity', 'POST', '/api/federated-identity', [
                'description' => 'Mobile social login (facebook|linkedin).',
                'headers' => [['key' => 'Accept', 'value' => 'application/json'], ['key' => 'Content-Type', 'value' => 'application/json']],
                'body' => jsonBody([
                    'provider' => 'facebook',
                    'token' => 'YOUR_SOCIAL_ACCESS_TOKEN_MIN_20_CHARS',
                    'deviceid' => 'abc123deviceid456789012',
                ]),
                'event' => $saveTokenScript,
            ]),
            req('1. Get Login Page (CSRF + Session)', 'GET', '/login', [
                'description' => '**Run this first.** Fetches the login page, starts a session, and saves `csrf_token` from the page HTML. Postman also stores session cookies in its cookie jar.',
                'headers' => [['key' => 'Accept', 'value' => 'text/html']],
                'event' => $getLoginPageScript,
            ]),
            req('2. Web Login', 'POST', '/login', [
                'description' => "Session login for web/Spark routes.\n\n**Must run step 1 immediately before this request.**\n\nSuccess = HTTP 302 redirect to `/home`.\nFailure = HTTP 419 (missing/expired CSRF) or 422 (bad credentials).",
                'headers' => [
                    ['key' => 'Accept', 'value' => 'application/json'],
                    ['key' => 'X-Requested-With', 'value' => 'XMLHttpRequest'],
                    ['key' => 'X-CSRF-TOKEN', 'value' => '{{csrf_token}}'],
                    ['key' => 'Referer', 'value' => '{{base_url}}/login'],
                ],
                'body' => [
                    'mode' => 'urlencoded',
                    'urlencoded' => [
                        ['key' => '_token', 'value' => '{{csrf_token}}'],
                        ['key' => 'email', 'value' => '{{user_email}}'],
                        ['key' => 'password', 'value' => '{{user_password}}'],
                    ],
                ],
                'event' => $webLoginScript,
            ]),
            req('3. Verify Session (Current User)', 'GET', '/user/current', [
                'description' => 'After Web Login, confirms session is active. Should return user JSON.',
                'headers' => $sessionHeaders,
            ]),
        ], null, 'Authentication endpoints. For web login: run requests 1 → 2 → 3 in order.'),

        folder('Mobile API (Authenticated)', [
            req('Get Current User', 'GET', '/api/user', ['description' => 'Returns authenticated user JSON.']),
            req('Get Profile', 'GET', '/api/profile', ['description' => 'ProfileResource: userId, email, photo_url.']),
            req('Logout', 'GET', '/api/logout', ['description' => 'Revoke current API token.']),
            req('Search Experiences', 'GET', '/api/search', ['description' => 'Paginated public AR experiences (40 per page).']),
            req('Showcase Index', 'GET', '/api/search/showcaseindex', ['description' => 'Showcase experiences (known bug: may 500).']),
            req('Experience View', 'GET', '/api/experience/{{augmentation_name}}', [
                'description' => 'Log AR experience view. May accept additional query/body params.',
            ]),
            req('My AR Clouds', 'GET', '/api/myarclouds', ['description' => 'List user teams/clouds.']),
            req('Pushed Experience', 'GET', '/api/mypushedexperience/{{team_id}}', ['description' => 'Get pushed experience for team.']),
            req('Deep Experience', 'GET', '/api/getdeepexperience/{{deep_id}}', ['description' => 'Get experience by deep link target id.']),
            req('Pull Deep Link', 'GET', '/api/pulldeeplink/{{augmentation_name}}', ['description' => 'Resolve deep link parameter.']),
            req('Serve Ad', 'GET', '/api/ad/serve', ['description' => 'Get ad/campaign/advertiser for serving.']),
            req('List Ads', 'GET', '/api/ads', ['description' => 'List campaign ads for current user.']),
            req('Get Ad', 'GET', '/api/ads/{{ad_id}}', ['description' => 'Get single ad.']),
            req('Create Ad', 'POST', '/api/ads', [
                'description' => 'Create campaign ad.',
                'headers' => [['key' => 'Content-Type', 'value' => 'application/json'], ['key' => 'Accept', 'value' => 'application/json']],
                'body' => jsonBody([
                    'name' => 'Sample Ad',
                    'type' => 1,
                    'video_url' => 'campaigns/videos/sample.mp4',
                    'call_to_action_url' => 'https://example.com',
                ]),
            ]),
            req('Update Ad', 'PUT', '/api/ads/{{ad_id}}', [
                'headers' => [['key' => 'Content-Type', 'value' => 'application/json'], ['key' => 'Accept', 'value' => 'application/json']],
                'body' => jsonBody([
                    'name' => 'Updated Ad',
                    'type' => 1,
                    'video_url' => 'campaigns/videos/sample.mp4',
                    'call_to_action_url' => 'https://example.com',
                ]),
            ]),
            req('Delete Ad', 'DELETE', '/api/ads/{{ad_id}}', []),
            req('Update User', 'POST', '/api/update', [
                'description' => 'NOTE: Controller method may be missing.',
                'headers' => [['key' => 'Content-Type', 'value' => 'application/json']],
                'body' => jsonBody([]),
            ]),
            req('Pusher Beams Auth', 'GET', '/api/pusher/beams-auth?user_id={{user_id}}', [
                'description' => 'user_id query must match authenticated user.',
            ]),
            req('Mark Notifications Read', 'PUT', '/api/notifications/read', [
                'headers' => [['key' => 'Content-Type', 'value' => 'application/json']],
                'body' => jsonBody(['notifications' => [1, 2, 3]]),
            ]),
            req('Mobile Vuforia Keys', 'GET', '/api/key', ['description' => 'Vuforia/mobile configuration keys.']),
            req('List Users (stub)', 'GET', '/api/users', ['description' => 'Stub – may return empty.']),
            req('Get User (stub)', 'GET', '/api/users/{{user_id}}', []),
        ], $bearer, 'Requires Bearer {{access_token}} from Auth folder.'),

        folder('Mobile API (Public)', [
            req('Team Experiences', 'GET', '/api/exp/{{team_id}}', [
                'description' => 'NOTE: Controller method TeamViewContoller may be missing.',
            ]),
            req('Key Exchange', 'GET', '/api/key2', [
                'description' => 'Requires custom Authorization header secret.',
                'headers' => [['key' => 'Authorization', 'value' => '{{key2_auth_secret}}']],
            ]),
        ], null, 'No Bearer token required.'),

        folder('Campaigns & Ads', [
            req('List Campaigns', 'GET', '/api/campaigns', [
                'description' => 'Requires web session auth.',
                'headers' => $sessionHeaders,
            ]),
            req('Get Campaign', 'GET', '/api/campaigns/{{campaign_id}}', ['headers' => $sessionHeaders]),
            req('Create Campaign', 'POST', '/campaigns', [
                'description' => 'Web route – session auth. Create uses /campaigns not /api/campaigns.',
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody([
                    'name' => 'Summer Campaign',
                    'start_date' => '2026-06-01',
                    'end_date' => '2026-08-31',
                    'campaign_type' => 1,
                    'daily_budget' => 50,
                    'licensed_discount' => 10,
                    'total_amount' => 1500,
                ]),
            ]),
            req('Update Campaign', 'PUT', '/api/campaigns/{{campaign_id}}', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody([
                    'name' => 'Summer Campaign Updated',
                    'start_date' => '2026-06-01',
                    'end_date' => '2026-08-31',
                    'campaign_type' => 1,
                    'licensed_discount' => 10,
                    'total_amount' => 1500,
                    'landing_page_url' => 'https://example.com',
                ]),
            ]),
            req('Delete Campaign', 'DELETE', '/api/campaigns/{{campaign_id}}', ['headers' => $sessionHeaders]),
            req('Upload CTA Button', 'POST', '/api/campaigns/cta-button-upload', [
                'description' => 'No auth middleware. Multipart field: cta_btn',
                'body' => formBody([
                    ['key' => 'cta_btn', 'type' => 'file', 'src' => ''],
                ]),
            ]),
            req('Upload Brand Logo', 'POST', '/api/campaigns/brand-logo/upload', [
                'body' => formBody([
                    ['key' => 'brand_logo', 'type' => 'file', 'src' => ''],
                ]),
            ]),
            req('Assign Ad to Campaign', 'POST', '/api/campaigns/{{campaign_id}}/ads/{{ad_id}}', []),
            req('Remove Ad from Campaign', 'DELETE', '/api/campaigns/{{campaign_id}}/ads/{{ad_id}}', []),
            req('Upload Ad Video', 'POST', '/api/ads/video-upload', [
                'body' => formBody([
                    ['key' => 'video', 'type' => 'file', 'src' => ''],
                ]),
            ]),
        ], null, 'Campaign routes mix session auth and unauthenticated uploads.'),

        folder('Admin', [
            req('List Users', 'GET', '/admin/users', ['headers' => $sessionHeaders, 'description' => 'Requires admin role + session.']),
            req('Search Users', 'GET', '/admin/users/search/{{user_email}}', ['headers' => $sessionHeaders]),
            req('Get User', 'GET', '/admin/users/{{user_id}}', ['headers' => $sessionHeaders]),
            req('Add Role', 'POST', '/admin/users/add-role', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['id' => '{{user_id}}', 'roleEnterprise' => 'admin']),
            ]),
            req('Remove Role', 'POST', '/admin/users/remove-role', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['id' => '{{user_id}}']),
            ]),
        ], null, 'Admin panel APIs. Session cookie + admin role required.'),

        folder('Advertiser', [
            req('List Ads', 'GET', '/advertisers/ads', ['headers' => $sessionHeaders]),
            req('Get Ad', 'GET', '/advertisers/ads/{{ad_id}}', ['headers' => $sessionHeaders]),
            req('Create Ad', 'POST', '/advertisers/ads', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody([
                    'name' => 'Advertiser Ad',
                    'type' => 1,
                    'video_url' => 'campaigns/videos/sample.mp4',
                    'call_to_action_url' => 'https://example.com',
                ]),
            ]),
            req('Update Ad', 'PUT', '/advertisers/ads/{{ad_id}}', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody([
                    'name' => 'Updated Advertiser Ad',
                    'type' => 1,
                    'video_url' => 'campaigns/videos/sample.mp4',
                    'call_to_action_url' => 'https://example.com',
                ]),
            ]),
            req('Delete Ad', 'DELETE', '/advertisers/ads/{{ad_id}}', ['headers' => $sessionHeaders]),
        ], null, 'Advertiser role + session required.'),

        folder('Augmentations', [
            req('Create Experience', 'POST', '/augmentations', [
                'description' => 'Multipart create. Returns redirect, not JSON.',
                'headers' => $sessionHeaders,
                'body' => formBody([
                    ['key' => 'ad', 'value' => 'free', 'type' => 'text'],
                    ['key' => 'name', 'value' => 'My Experience', 'type' => 'text'],
                    ['key' => 'armode', 'value' => 'video', 'type' => 'text'],
                    ['key' => 'target_image_url', 'type' => 'file', 'src' => ''],
                ]),
            ]),
            req('Upload Target Preview', 'POST', '/augmentations/create/target', [
                'body' => formBody([['key' => 'file', 'type' => 'file', 'src' => '']]),
            ]),
            req('Upload AR Logo Preview', 'POST', '/augmentations/create/arlogo', [
                'body' => formBody([['key' => 'file', 'type' => 'file', 'src' => '']]),
            ]),
            req('Upload CTA Button Preview', 'POST', '/augmentations/create/ctaBtn', [
                'body' => formBody([['key' => 'file', 'type' => 'file', 'src' => '']]),
            ]),
            req('Edit Target Preview', 'POST', '/augmentations/1/edit/target', [
                'body' => formBody([['key' => 'file', 'type' => 'file', 'src' => '']]),
            ]),
        ], null, 'AR experience creation and image preview uploads.'),

        folder('Spark - Core', [
            req('Refresh CSRF Token', 'PUT', '/spark/token', ['headers' => $sessionHeaders]),
            req('Current User', 'GET', '/user/current', ['headers' => $sessionHeaders]),
            req('List ARGroups', 'GET', '/ARGroups', ['headers' => $sessionHeaders]),
            req('Current ARGroup', 'GET', '/ARGroups/current', ['headers' => $sessionHeaders]),
            req('Get ARGroup', 'GET', '/ARGroups/{{team_id}}', ['headers' => $sessionHeaders]),
            req('Recent Notifications', 'GET', '/notifications/recent', ['headers' => $sessionHeaders]),
            req('Mark Notifications Read (Web)', 'PUT', '/notifications/read', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['notifications' => ['notification-id-here']]),
            ]),
            req('List Plans', 'GET', '/spark/plans', ['headers' => $sessionHeaders]),
            req('Support Email', 'POST', '/support/email', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['from' => '{{user_email}}', 'subject' => 'Support', 'message' => 'Help needed']),
            ]),
            req('Buy View Packs', 'POST', '/settings/ARGroups/buy/viewpacks', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['teamId' => '{{team_id}}', 'quantity' => 1]),
            ]),
            req('Create Manual Subscription', 'POST', '/settings/ARGroups/create/manual/subscription/{{team_id}}', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['plan' => 'plan_stripe_id_here']),
            ]),
            req('Bulk Invitations', 'POST', '/settings/ARGroups/{{team_id}}/bulk-invitations', [
                'headers' => $sessionHeaders,
                'body' => formBody([['key' => 'file', 'type' => 'file', 'src' => '']]),
            ]),
        ], null, 'Laravel Spark web APIs. Requires session cookie + CSRF.'),

        folder('Spark - Settings', [
            req('Update Contact', 'PUT', '/settings/contact', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['name' => 'John Doe', 'email' => '{{user_email}}']),
            ]),
            req('Update Password', 'PUT', '/settings/password', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['current_password' => '', 'password' => '', 'password_confirmation' => '']),
            ]),
            req('List API Tokens', 'GET', '/settings/api/tokens', ['headers' => $sessionHeaders]),
            req('Create API Token', 'POST', '/settings/api/token', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['name' => 'Postman Token', 'abilities' => []]),
            ]),
            req('Team Invitations', 'GET', '/settings/ARGroups/{{team_id}}/invitations', ['headers' => $sessionHeaders]),
            req('Send Invitation', 'POST', '/settings/ARGroups/{{team_id}}/invitations', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['email' => 'invite@example.com', 'role' => 'member']),
            ]),
            req('Team Roles', 'GET', '/settings/ARGroups/roles', ['headers' => $sessionHeaders]),
            req('Team Invoices', 'GET', '/settings/ARGroups/{{team_id}}/invoices', ['headers' => $sessionHeaders]),
        ], null, 'User and team settings. Session required.'),

        folder('Passport OAuth Management', [
            req('List Authorized Tokens', 'GET', '/oauth/tokens', ['headers' => $sessionHeaders]),
            req('Revoke Authorized Token', 'DELETE', '/oauth/tokens/1', ['headers' => $sessionHeaders]),
            req('List OAuth Clients', 'GET', '/oauth/clients', ['headers' => $sessionHeaders]),
            req('List Personal Access Tokens', 'GET', '/oauth/personal-access-tokens', ['headers' => $sessionHeaders]),
            req('Create Personal Access Token', 'POST', '/oauth/personal-access-tokens', [
                'headers' => array_merge($sessionHeaders, [['key' => 'Content-Type', 'value' => 'application/json']]),
                'body' => jsonBody(['name' => 'Postman PAT', 'scopes' => []]),
            ]),
            req('List OAuth Scopes', 'GET', '/oauth/scopes', ['headers' => $sessionHeaders]),
        ], null, 'Passport management UI APIs. Session required.'),

        folder('Misc', [
            req('Hunt Leaderboard', 'GET', '/hunt/leaderboard', ['description' => 'Returns HTML page.']),
            req('Geocode Countries', 'GET', '/geocode/country', []),
            req('Validate Coupon', 'GET', '/coupon/COUPON_CODE', []),
            req('Calculate Tax Rate', 'POST', '/tax-rate', [
                'headers' => [['key' => 'Content-Type', 'value' => 'application/json']],
                'body' => jsonBody(['address' => '', 'city' => '', 'state' => '', 'zip' => '', 'country' => 'US']),
            ]),
        ]),
    ],
];

$output = json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$path = __DIR__ . '/ARArtisan.postman_collection.json';
file_put_contents($path, $output . PHP_EOL);
echo "Written: {$path}\n";
echo 'Requests: ' . countRequests($collection['item']) . PHP_EOL;

function countRequests(array $items): int
{
    $count = 0;
    foreach ($items as $item) {
        if (isset($item['item'])) {
            $count += countRequests($item['item']);
        } else {
            $count++;
        }
    }
    return $count;
}
