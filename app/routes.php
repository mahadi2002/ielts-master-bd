<?php
declare(strict_types=1);

/**
 * The route table. Format: [method, path, 'Controller@action', [middleware]].
 *
 * Middleware keys: csrf | guest | auth | admin | rl:<bucket>
 * SecurityHeaders is applied globally in public/index.php, not per route.
 *
 * Order matters: literal paths must precede {slug} patterns that would also
 * match (e.g. /app/words/finder-style statics before /app/words/{slug}).
 */
return [
    // ── Public ──────────────────────────────────────────────────────────
    ['GET',  '/',                    'HomeController@index',          []],
    ['GET',  '/privacy',             'HomeController@privacy',        []],
    ['GET',  '/terms',               'HomeController@terms',          []],
    ['GET',  '/about',               'HomeController@about',          []],
    ['GET',  '/contact',             'HomeController@contact',        []],
    ['POST', '/contact',             'HomeController@submitContact',  ['csrf', 'rl:contact']],
    ['GET',  '/sitemap.xml',         'HomeController@sitemap',        []],

    ['GET',  '/dictionary',          'DictionaryController@index',    ['rl:dict_search']],
    ['GET',  '/dictionary/{slug}',   'DictionaryController@show',     ['rl:dict_search']],

    ['GET',  '/guides',              'GuideController@index',         []],
    ['GET',  '/guides/{slug}',       'GuideController@show',          []],

    // ── Auth (email + password) ────────────────────────────────────────
    ['GET',  '/register',            'AuthController@registerForm',       ['guest']],
    ['POST', '/register',            'AuthController@register',           ['guest', 'csrf', 'rl:register']],
    ['GET',  '/login',               'AuthController@loginForm',          ['guest']],
    ['POST', '/login',               'AuthController@login',              ['guest', 'csrf', 'rl:login']],
    ['POST', '/logout',              'AuthController@logout',             ['auth', 'csrf']],
    ['GET',  '/forgot-password',     'AuthController@forgotPasswordForm', ['guest']],
    ['POST', '/forgot-password',     'AuthController@forgotPassword',     ['guest', 'csrf', 'rl:password_reset']],
    ['GET',  '/reset-password/{slug}', 'AuthController@resetPasswordForm', ['guest']],
    ['POST', '/reset-password/{slug}', 'AuthController@resetPassword',     ['guest', 'csrf', 'rl:password_reset']],

    // ── Admin second factor (TOTP) — reached only mid-login, after the
    //    password check but before a session is granted, for role='admin'
    //    accounts specifically. 'guest' applies here the same way it does
    //    above: these are only reachable while Session::userId() is still
    //    null. ─────────────────────────────────────────────────────────
    ['GET',  '/admin/totp/enroll',   'AuthController@totpEnrollForm',    ['guest']],
    ['POST', '/admin/totp/enroll',   'AuthController@totpEnrollConfirm', ['guest', 'csrf', 'rl:admin_totp']],
    ['GET',  '/admin/totp/verify',   'AuthController@totpVerifyForm',    ['guest']],
    ['POST', '/admin/totp/verify',   'AuthController@totpVerify',        ['guest', 'csrf', 'rl:admin_totp']],

    // ── Gated app (login required, nothing more — no subscription) ───────
    ['GET',  '/app',                       'DashboardController@index',   ['auth']],

    // Blended learn+review session — one interleaved card stack replacing
    // the old separate /app/learn and /app/review pages. Those two paths
    // now just redirect here; the POST endpoints they used are unchanged
    // and still power the session's card actions.
    ['GET',  '/app/session',               'SessionController@start',     ['auth']],
    ['GET',  '/app/session/summary',       'SessionController@summary',   ['auth']],
    ['GET',  '/app/learn',                 'SessionController@legacy',    ['auth']],
    ['GET',  '/app/review',                'SessionController@legacy',    ['auth']],
    ['POST', '/app/learn/mark',            'WordController@markLearned',  ['auth', 'csrf']],
    ['POST', '/app/review/answer',         'ReviewController@answer',     ['auth', 'csrf']],
    ['GET',  '/app/words',                 'WordController@index',        ['auth']],
    ['GET',  '/app/words/{slug}',          'WordController@show',         ['auth']],

    ['GET',  '/app/quiz',                  'QuizController@index',        ['auth']],
    ['POST', '/app/quiz/submit',           'QuizController@submit',       ['auth', 'csrf']],

    ['GET',  '/app/collection',            'CollectionController@index',  ['auth']],

    ['GET',  '/app/guides',                'GuideController@appIndex',    ['auth']],
    ['GET',  '/app/guides/{slug}',         'GuideController@appShow',     ['auth']],

    ['GET',  '/app/calendar',              'CalendarController@index',    ['auth']],

    ['GET',  '/app/qa',                    'QaController@index',          ['auth']],
    ['GET',  '/app/qa/ask',                'QaController@askForm',        ['auth']],
    ['POST', '/app/qa',                    'QaController@store',          ['auth', 'csrf', 'rl:qa_post']],
    ['GET',  '/app/qa/{id}',               'QaController@show',           ['auth']],

    // ── Account ────────────────────────────────────────────────────────
    ['GET',  '/account',             'AccountController@index',           ['auth']],
    ['POST', '/account/delete',      'AccountController@destroy',         ['auth', 'csrf']],

    // ── Admin (no separate login — a users.role='admin' account signs in
    //    through the same email+password flow as everyone else, plus TOTP) ──
    ['GET',  '/admin',               'Admin/AdminDashboardController@index', ['admin']],
    ['GET',  '/admin/logs',          'Admin/AdminDashboardController@logs',  ['admin']],

    ['GET',  '/admin/words',             'Admin/AdminWordController@index',   ['admin']],
    ['GET',  '/admin/words/new',         'Admin/AdminWordController@form',    ['admin']],
    ['POST', '/admin/words',             'Admin/AdminWordController@store',   ['admin', 'csrf']],
    ['GET',  '/admin/words/{id}',        'Admin/AdminWordController@form',    ['admin']],
    ['POST', '/admin/words/{id}',        'Admin/AdminWordController@update',  ['admin', 'csrf']],
    ['POST', '/admin/words/{id}/delete', 'Admin/AdminWordController@destroy', ['admin', 'csrf']],

    ['GET',  '/admin/guides',             'Admin/AdminGuideController@index',   ['admin']],
    ['GET',  '/admin/guides/new',         'Admin/AdminGuideController@form',    ['admin']],
    ['POST', '/admin/guides',             'Admin/AdminGuideController@store',   ['admin', 'csrf']],
    ['GET',  '/admin/guides/{id}',        'Admin/AdminGuideController@form',    ['admin']],
    ['POST', '/admin/guides/{id}',        'Admin/AdminGuideController@update',  ['admin', 'csrf']],
    ['POST', '/admin/guides/{id}/delete', 'Admin/AdminGuideController@destroy', ['admin', 'csrf']],

    ['GET',  '/admin/qa',                'Admin/AdminQaController@index',      ['admin']],
    ['GET',  '/admin/qa/{id}',           'Admin/AdminQaController@show',       ['admin']],
    ['POST', '/admin/qa/{id}',           'Admin/AdminQaController@update',     ['admin', 'csrf']],

    ['GET',  '/admin/users',             'Admin/AdminUserController@index',    ['admin']],
    ['GET',  '/admin/users/{id}',        'Admin/AdminUserController@show',     ['admin']],
    ['POST', '/admin/users/{id}',        'Admin/AdminUserController@update',   ['admin', 'csrf']],

    ['GET',  '/admin/contact',              'Admin/AdminContactController@index',   ['admin']],
    ['GET',  '/admin/contact/{id}',         'Admin/AdminContactController@show',    ['admin']],
    ['POST', '/admin/contact/{id}/resolve', 'Admin/AdminContactController@resolve', ['admin', 'csrf']],

    // ── Ops ─────────────────────────────────────────────────────────────
    ['GET',  '/health', 'HealthController@check', []],
];
