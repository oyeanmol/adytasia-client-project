<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'FameGrowHub — Premium SMM Panel | Fast & Reliable Services';
$pageKeywords = $pageKeywords ?? "FameGrowHub, best SMM panel, smm panel for instagram, smm panel for youtube, buy youtube subscribers, buy instagram followers";
$pageDescription = $pageDescription ?? "FameGrowHub: Premium SMM Panel for Instagram, YouTube, Facebook, Telegram and more. Fast, reliable and affordable social media marketing services.";
$canonicalUrl = $canonicalUrl ?? 'https://adytasia.net/';
$activeNav = $activeNav ?? 'signin';
$preloadHeroSign = $preloadHeroSign ?? false;
$assetPrefix = $assetPrefix ?? '';
?>
<!DOCTYPE html>
<html id="theme_22" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($pageTitle); ?></title>
  <meta name="keywords" content="<?php echo e($pageKeywords); ?>">
  <meta name="description" content="<?php echo e($pageDescription); ?>">
  <meta name="google-site-verification" content="" />
  <meta name="format-detection" content="telephone=no">

      <link rel="shortcut icon" type="image/jpeg" href="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" />
    <link rel="icon" type="image/jpeg" href="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" />
    <link rel="apple-touch-icon" href="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" />
  
  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  <link rel="canonical" href="<?php echo e($canonicalUrl); ?>" />



<style>.integration-fixed {
  position: fixed;
  z-index: 10000000;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 24px;
  row-gap: 12px;
}
.integration-fixed__top-left {
  top: 0;
  left: 0;
}
.integration-fixed__top-right {
  top: 0;
  right: 0;
}
.integration-fixed__bottom-left {
  bottom: 0;
  left: 0;
}
.integration-fixed__bottom-right {
  bottom: 0;
  right: 0;
}
</style>


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e(GA_MEASUREMENT_ID); ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', '<?php echo e(GA_MEASUREMENT_ID); ?>');
</script>

<script type="text/javascript" async src="//l.getsitecontrol.com/<?php echo e(GETSITECONTROL_ID); ?>.js"></script>




      <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/m0naujb08qy393ux.css">
      <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/niu2apj536dtr3s2.css">
      <link rel="stylesheet" type="text/css" href="<?php echo e($assetPrefix); ?>assets/css/famegrowhub.css?v=<?php echo (int) @filemtime(__DIR__ . '/../assets/css/famegrowhub.css'); ?>">
    <script>
    window.modules = {};
  </script>
</head>
<body class="body  body-public">
<div class="wrapper  wrapper-navbar ">
   <div id="block_37">
    <div class="block-wrapper">
        <div class="component_navbar ">
          <div class="component-navbar__wrapper ">
             <div class="sidebar-block__top component-navbar component-navbar__navbar-public editor__component-wrapper ">
                <div>
                   <nav class="navbar navbar-expand-lg navbar-light container-lg ">
                      <div class="navbar-public__header">
                        <div class="sidebar-block__top-brand">
                                                                                <div class="component-navbar-logo">
                              <a href="/" class="d-inline-flex align-items-center" style="gap: 11px; text-decoration: none; white-space: nowrap;">
                                <img src="<?php echo e($assetPrefix); ?>assets/images/famegrowhub-logo.jpg" alt="FameGrowHub" style="width: 42px; height: 42px; border-radius: 11px; border: 1.5px solid #FFC928; object-fit: cover; flex-shrink: 0; box-shadow: 0 0 12px rgba(133, 0, 255, 0.45);">
                                <span style="font-size: 19px; font-weight: 800; color: #FFFFFF; letter-spacing: 0.2px;">FameGrow<span style="color: #FFC928;">Hub</span></span>
                              </a>
                            </div>
                                                  </div>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-collapse-37" aria-controls="navbar-collapse-37" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-burger">
                            <span class="navbar-burger-line"></span>
                        </span>
                        </button>
                      </div>
                     <div class="collapse navbar-collapse" id="navbar-collapse-37">
                        <div class="component-navbar-collapse-divider"></div>
                                                 <div class="d-flex component-navbar-collapse">
                           <ul class="navbar-nav">
                                                            <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                 <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public <?php echo nav_active_class($activeNav, 'signup'); ?>" href="/signup" ><i class="navbar-icon fas fa-user-plus"></i> Sign up</a>
                               </li>
                                                            <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                 <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public <?php echo nav_active_class($activeNav, 'signin'); ?>" href="/" ><i class="navbar-icon fas fa-sign-in-alt"></i> Sign in</a>
                               </li>
                                                            <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                 <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public <?php echo nav_active_class($activeNav, 'services'); ?>" href="/services" ><i class="navbar-icon fas fa-clipboard-list"></i> Services</a>
                               </li>
                                                            <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                 <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public <?php echo nav_active_class($activeNav, 'contact'); ?>" href="/contact-us" ><i class="navbar-icon far fa-user-headset"></i> Contact Us</a>
                               </li>
                                                            <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                 <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public <?php echo nav_active_class($activeNav, 'blog'); ?>" href="/blog" ><i class="navbar-icon fab fa-blogger"></i> Blog</a>
                               </li>
                                                        </ul>
                         </div>
                      </div>
                   </nav>
                </div>
             </div>
          </div>
       </div>
    </div>
    <div class="component_navbar"></div>
</div>
   <div class="wrapper-content">
    <div class="wrapper-content__header">
          </div>
    <div class="wrapper-content__body">
      <!-- Main variables *content* -->
<?php if ($preloadHeroSign): ?>
      <link rel="preload" as="image" href="<?php echo e($assetPrefix); ?>assets/images/fgh-hero-bg.jpg" fetchpriority="high">
<?php endif; ?>
