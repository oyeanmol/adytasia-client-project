<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/functions.php';

$authUser = $authUser ?? require_local_auth();
$pageTitle = $pageTitle ?? 'Dashboard - FameGrowHub';
$canonicalUrl = $canonicalUrl ?? SITE_URL . '/';
$activeNav = $activeNav ?? 'dashboard';
$assetPrefix = $assetPrefix ?? '';
$activeCurrency = get_selected_currency();
$currencies = get_supported_currencies();
$formattedBalance = format_currency_amount((float) ($authUser['balance'] ?? 0), $activeCurrency);

$navItems = [
    ['key' => 'dashboard',   'href' => '/',             'icon' => 'fas fa-home',           'label' => 'Dashboard'],
    ['key' => 'new_order',   'href' => '/new-order',    'icon' => 'fas fa-cart-plus',      'label' => 'New Order'],
    ['key' => 'services',    'href' => '/services',     'icon' => 'fas fa-list-alt',       'label' => 'All Services'],
    ['key' => 'addfunds',    'href' => '/addfunds',     'icon' => 'fas fa-wallet',         'label' => 'Add Funds'],
    ['key' => 'orders',      'href' => '/orders',       'icon' => 'fas fa-shopping-bag',   'label' => 'Your Orders'],
    ['key' => 'transactions','href' => '/transactions', 'icon' => 'fas fa-exchange-alt',   'label' => 'Transaction History'],
    ['key' => 'tickets',     'href' => '/tickets',      'icon' => 'fas fa-headset',        'label' => 'Tickets'],
    ['key' => 'api',         'href' => '/api',          'icon' => 'fas fa-code',           'label' => 'API'],
    ['key' => 'affiliates',  'href' => '/affiliates',   'icon' => 'fas fa-percentage',     'label' => 'Earn 5% Commission'],
    ['key' => 'child_panel', 'href' => '/child-panel',  'icon' => 'fas fa-layer-group',    'label' => 'Create Own Panel'],
    ['key' => 'massorder',   'href' => '/massorder',    'icon' => 'fas fa-cubes',          'label' => 'Mass Order'],
    ['key' => 'account',     'href' => '/account',      'icon' => 'fas fa-user-cog',       'label' => 'Account Settings'],
    ['key' => 'logout',      'href' => '/logout',       'icon' => 'fas fa-sign-out-alt',   'label' => 'Logout'],
];
?>
<!DOCTYPE html>
<html id="theme_22" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($pageTitle); ?></title>
  <meta name="format-detection" content="telephone=no">
  <link rel="shortcut icon" type="image/jpeg" href="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" />
  <link rel="icon" type="image/jpeg" href="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" />
  <link rel="apple-touch-icon" href="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" />
  <link rel="canonical" href="<?php echo e($canonicalUrl); ?>" />
  <style>.integration-fixed{position:fixed;z-index:10000000;display:flex;flex-direction:column;justify-content:center;padding:24px;row-gap:12px;}.integration-fixed__bottom-right{bottom:0;right:0;}</style>
  <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/m0naujb08qy393ux.css">
  <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/niu2apj536dtr3s2.css">
  <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/famegrowhub.css?v=<?php echo (int) @filemtime(__DIR__ . '/../assets/css/famegrowhub.css'); ?>">
  <script>window.modules = {};</script>
</head>
<body class="body body-internal">
<div class="fgh-backdrop" id="fgh-backdrop"></div>
<div class="fgh-app">
  <aside class="fgh-sidebar" id="fgh-sidebar">
    <a href="/" class="fgh-sidebar-brand">
      <img src="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" alt="FameGrowHub Logo">
      <div class="fgh-brand-text">
        <div class="fgh-brand-title">FameGrow<span>Hub</span></div>
        <div class="fgh-brand-sub">SMM PANEL</div>
      </div>
    </a>
    <ul class="fgh-nav">
      <?php foreach ($navItems as $item): ?>
        <li class="fgh-nav-item">
          <a href="<?php echo e($item['href']); ?>" class="fgh-nav-link <?php echo $activeNav === $item['key'] ? 'active' : ''; ?>">
            <i class="<?php echo e($item['icon']); ?>"></i>
            <span class="fgh-nav-label"><?php echo e($item['label']); ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="fgh-sidebar-promo">
      <i class="fas fa-crown" style="color: var(--fgh-gold); font-size: 20px;"></i>
      <h6>Grow Your Social Media Faster</h6>
      <p>Fast, reliable &amp; automated SMM services.</p>
      <a href="/new-order" class="fgh-btn-sm-purple">New Order &rarr;</a>
    </div>
  </aside>

  <div class="fgh-main">
    <header class="fgh-topbar">
      <div class="fgh-topbar-left">
        <button type="button" class="fgh-toggle-btn" id="fgh-sidebar-toggle" aria-label="Toggle navigation">
          <i class="fas fa-bars"></i>
        </button>
        <div class="fgh-welcome-pill">
          Welcome Back, <strong><?php echo e($authUser['username']); ?></strong>
        </div>
      </div>
      <div class="fgh-topbar-right">
        <div class="dropdown">
          <button class="fgh-dropdown-btn dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-globe mr-1" style="color: var(--fgh-violet);"></i>
            <?php echo e(strtoupper($authUser['language'] ?? 'en')); ?> / <?php echo e($activeCurrency); ?>
          </button>
          <div class="dropdown-menu dropdown-menu-right" style="background: #111027; border: 1px solid #5420A0;">
            <?php foreach ($currencies as $code => $cfg): ?>
              <a class="dropdown-item text-white <?php echo $activeCurrency === $code ? 'font-weight-bold' : ''; ?>" href="#" data-rate-key="<?php echo e($code); ?>">
                <?php echo e($code); ?> <?php echo e($cfg['symbol']); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="fgh-wallet-pill">
          <i class="fas fa-wallet"></i>
          <span><?php echo e($formattedBalance); ?></span>
        </div>
        <a href="/addfunds" class="fgh-btn-primary">
          <i class="fas fa-plus mr-1"></i> Add Funds
        </a>
        <div class="dropdown">
          <button class="fgh-dropdown-btn dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user-circle mr-1" style="color: var(--fgh-gold);"></i>
            <?php echo e($authUser['username']); ?>
          </button>
          <div class="dropdown-menu dropdown-menu-right" style="background: #111027; border: 1px solid #5420A0;">
            <a class="dropdown-item text-white" href="/account"><i class="fas fa-user-cog mr-2"></i> Account Settings</a>
            <a class="dropdown-item text-white" href="/transactions"><i class="fas fa-exchange-alt mr-2"></i> Transactions</a>
            <div class="dropdown-divider" style="border-color: rgba(84,32,160,0.4);"></div>
            <a class="dropdown-item text-danger" href="/logout"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
          </div>
        </div>
      </div>
    </header>
    <main class="fgh-content">
      <div class="wrapper-content__body">
