<?php
// ============================================================
//  CHIPIN — Route Definitions
//  Format: $router->METHOD('/path', 'Controller@method', 'middleware');
//  Middleware: 'auth' = harus login | '' = publik
// ============================================================

// ── Landing ─────────────────────────────────────────────────
$router->get('/',               'LandingController@index');

// ── Auth ─────────────────────────────────────────────────────
$router->get( '/login',         'AuthController@showLogin');
$router->post('/login',         'AuthController@login');
$router->get( '/register',      'AuthController@showRegister');
$router->post('/register',      'AuthController@register');
$router->get( '/forgot-password','AuthController@showForgot');
$router->post('/forgot-password','AuthController@forgot');
$router->get( '/logout',        'AuthController@logout',        'auth');

// ── Dashboard ────────────────────────────────────────────────
$router->get('/dashboard',      'DashboardController@index',    'auth');

// ── Wallet ───────────────────────────────────────────────────
$router->get( '/wallet',        'WalletController@index',       'auth');
$router->post('/wallet/withdraw','WalletController@withdraw',   'auth');

// ── Overlay Settings ─────────────────────────────────────────
$router->get( '/overlay',       'OverlayController@index',      'auth');
$router->post('/overlay/update','OverlayController@update',     'auth');
$router->post('/overlay/test',  'OverlayController@testAlert',  'auth');

// ── Tips History ─────────────────────────────────────────────
$router->get('/tips',           'TipsHistoryController@index',  'auth');

// ── Profile / Account Settings ───────────────────────────────
$router->get( '/profile',       'ProfileController@index',      'auth');
$router->post('/profile/update','ProfileController@update',     'auth');
$router->post('/profile/password','ProfileController@changePassword','auth');
$router->post('/profile/photo', 'ProfileController@uploadPhoto','auth');

// ── Halaman Publik Donasi ────────────────────────────────────
$router->get( '/donate/{username}', 'TipController@page');
$router->post('/donate/{username}', 'TipController@send');