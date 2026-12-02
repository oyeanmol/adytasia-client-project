<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/functions.php';

$authUser = $authUser ?? require_local_auth();
$pageTitle = $pageTitle ?? 'New order';
$canonicalUrl = $canonicalUrl ?? SITE_URL . '/';
$activeNav = $activeNav ?? 'new_order';
$assetPrefix = $assetPrefix ?? '';
$activeCurrency = get_selected_currency();
?>
<!DOCTYPE html>
<html id="theme_22" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($pageTitle); ?></title>
  <meta name="format-detection" content="telephone=no">
  <link rel="shortcut icon" type="image/ico" href="<?php echo e($assetPrefix); ?>assets/images/473x6xf9n7dycuan.ico" />
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e($assetPrefix); ?>assets/images/473x6xf9n7dycuan.ico" />
  <link rel="apple-touch-icon" href="<?php echo e($assetPrefix); ?>assets/images/473x6xf9n7dycuan.ico" />
  <link rel="canonical" href="<?php echo e($canonicalUrl); ?>" />
  <style>.integration-fixed{position:fixed;z-index:10000000;display:flex;flex-direction:column;justify-content:center;padding:24px;row-gap:12px;}.integration-fixed__bottom-right{bottom:0;right:0;}</style>
  <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/m0naujb08qy393ux.css">
  <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/niu2apj536dtr3s2.css">
  <script>window.modules = {};</script>
</head>
<body class="body  body-internal">
<div class="wrapper  wrapper-sidebar-navbar ">
<div id="block_51" class="component_private_navbar">
    <span class="component_private_navbar ">
      <div class="component-navbar-private__wrapper component_private_sidebar ">
         <div class="sidebar-block__top component-navbar component-navbar__navbar-private editor__component-wrapper ">
            <div>
               <nav class="navbar navbar-expand-lg navbar-light">
                  <div class="navbar-private__header">
                    <div class="sidebar-block__top-brand">
                                                                  <div class="component-navbar-logo">
                              <a href="/">
                                <img src="<?php echo e($assetPrefix); ?>assets/images/z861dlyhpj8p4bzp.png" class="sidebar-block__top-logo" style="aspect-ratio: auto 2400 / 522" alt="" title="">
                             </a>
                        </div>
                                        </div>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-collapse-51" aria-controls="navbar-collapse-51" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-burger">
                        <span class="navbar-burger-line"></span>
                    </span>
                  </button>
                  </div>
                 <div class="collapse navbar-collapse" id="navbar-collapse-51">
                     <div class="component-navbar-collapse-divider"></div>
                     <div class="d-flex component-navbar-collapse navbar-menu-ready">
                        <ul class="navbar-nav navbar-nav-sidebar-menu">
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private <?php echo auth_nav_active($activeNav, 'new_order'); ?>" href="/">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fas fa-bags-shopping"></span>
                                           </span>
                                                                             NEW ORDER
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private " href="https://chat.whatsapp.com/DuI1TiM8VryBQJt3MLA4JB" target="_blank">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fab fa-whatsapp"></span>
                                           </span>
                                                                             Join WHATSAPP Community
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'updates'); ?>" href="/updates">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fas fa-cart-plus"></span>
                                           </span>
                                                                             SERVICES &amp; UPDATES
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'services'); ?>" href="/services">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fad fa-concierge-bell"></span>
                                           </span>
                                                                             ALL SERVICES
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'orders'); ?>" href="/orders">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fas fa-briefcase"></span>
                                           </span>
                                                                             YOUR ORDERS
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'addfunds'); ?>" href="/addfunds">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fas fa-money-bill-wave"></span>
                                           </span>
                                                                             ADD FUNDS
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'api'); ?>" href="/api">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fad fa-smile-plus"></span>
                                           </span>
                                                                             API
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'affiliates'); ?>" href="/affiliates">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fas fa-handshake"></span>
                                           </span>
                                                                             EARN 5% COMMISSION
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'child_panel'); ?>" href="/child-panel">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fad fa-baby"></span>
                                           </span>
                                                                             CREATE OWN PANEL
                                                                      </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'tickets'); ?>" href="/tickets">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fas fa-user-headset"></span>
                                           </span>
                                                                             TICKETS
                                                                                                                                                </a>
                               </li>
                                                          <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                  <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private  <?php echo auth_nav_active($activeNav, 'massorder'); ?>" href="/massorder">
                                                                                    <span class="component-navbar-nav-link-icon">
                                             <span class="fad fa-album-collection"></span>
                                           </span>
                                                                             MASS ORDER
                                                                      </a>
                               </li>
                                                    </ul>
                        <ul class="navbar-nav navbar-nav-currencies">
                                                        <div class="balance-dropdown-container component_default_dropdown_balance">
                                <div class="default-dropdown " data-trigger="hover">
                                    <button class="default-dropdown__name default-dropdown__toggle"><?php echo e(format_currency_amount((float) ($authUser["balance"] ?? 0), $activeCurrency)); ?></button>
                                    <ul class="dropdown-menu default-dropdown__container" id="currencies-list">
                                                                              <li class="default-dropdown__item">
                                            <a href="# " class="default-dropdown__link <?php echo $activeCurrency === 'USD' ? 'default-dropdown__link--active' : ''; ?>" id="currencies-item" data-rate-key="USD" data-rate-symbol="$">USD $</a>
                                        </li>
                                                                              <li class="default-dropdown__item">
                                            <a href="# " class="default-dropdown__link <?php echo $activeCurrency === 'BDT' ? 'default-dropdown__link--active' : ''; ?>" id="currencies-item" data-rate-key="BDT" data-rate-symbol="৳">BDT ৳</a>
                                        </li>
                                                                              <li class="default-dropdown__item">
                                            <a href="# " class="default-dropdown__link <?php echo $activeCurrency === 'EUR' ? 'default-dropdown__link--active' : ''; ?>" id="currencies-item" data-rate-key="EUR" data-rate-symbol="€">EUR €</a>
                                        </li>
                                                                              <li class="default-dropdown__item">
                                            <a href="# " class="default-dropdown__link <?php echo $activeCurrency === 'INR' ? 'default-dropdown__link--active' : ''; ?>" id="currencies-item" data-rate-key="INR" data-rate-symbol="₹">INR ₹</a>
                                        </li>
                                                                              <li class="default-dropdown__item">
                                            <a href="# " class="default-dropdown__link <?php echo $activeCurrency === 'PKR' ? 'default-dropdown__link--active' : ''; ?>" id="currencies-item" data-rate-key="PKR" data-rate-symbol="Rs">PKR Rs</a>
                                        </li>
                                                                         </ul>
                                </div>
                              </div>
                                                  </ul>
                        <ul class="navbar-nav">
                                                                                                                                                    <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                        <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private <?php echo auth_nav_active($activeNav, 'account'); ?>" href="/account">Account</a>
                                    </li>
                                                                                                                        <li class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                        <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private" href="/logout">Logout</a>
                                    </li>
                                                                                  </ul>
                     </div>
                  </div>
               </nav>
            </div>
         </div>
      </div>
   </span>
    <span class="component_private_sidebar ">
      <div class="component-sidebar_wrapper">
         <div class="sidebar-block__left component-sidebar component-sidebar-with-navbar component_private_navbar editor__component-wrapper">
           <div class="component-sidebar__menu">
            <div class="component-sidebar__menu-logo">
                                  <a href="/" class="component-navbar-logo" style="background-image: url(<?php echo e($assetPrefix); ?>assets/images/z861dlyhpj8p4bzp.png)"></a>
                                          </div>
            <ul class="sidebar-block__left-menu editor__component-wrapper">
                                  <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                       <a class="component-sidebar__menu-item-link" href="/">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fas fa-bags-shopping"></span>
                               </span>
                                                    NEW ORDER
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="https://chat.whatsapp.com/DuI1TiM8VryBQJt3MLA4JB" target="_blank">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fab fa-whatsapp"></span>
                               </span>
                                                    Join WHATSAPP Community
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/updates">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fas fa-cart-plus"></span>
                               </span>
                                                    SERVICES &amp; UPDATES
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/services">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fad fa-concierge-bell"></span>
                               </span>
                                                    ALL SERVICES
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/orders">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fas fa-briefcase"></span>
                               </span>
                                                    YOUR ORDERS
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/addfunds">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fas fa-money-bill-wave"></span>
                               </span>
                                                    ADD FUNDS
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/api">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fad fa-smile-plus"></span>
                               </span>
                                                    API
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/affiliates">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fas fa-handshake"></span>
                               </span>
                                                    EARN 5% COMMISSION
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/child-panel">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fad fa-baby"></span>
                               </span>
                                                    CREATE OWN PANEL
                                                </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/tickets">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fas fa-user-headset"></span>
                               </span>
                                                    TICKETS
                                                                                                    </a>
                   </li>
                                  <li class="component-sidebar__menu-item ">
                       <a class="component-sidebar__menu-item-link" href="/massorder">
                                                        <span class="sidebar-block__menu-item-icon">
                                <span class="fad fa-album-collection"></span>
                               </span>
                                                    MASS ORDER
                                                </a>
                   </li>
                            </ul>
           </div>
         </div>
      </div>
   </span>
</div>
   <div class="wrapper-content">
    <div class="wrapper-content__header">
          </div>
    <div class="wrapper-content__body">
      <!-- Main variables *content* -->
