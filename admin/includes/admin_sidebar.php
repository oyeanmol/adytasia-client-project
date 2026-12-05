<?php
$activeAdminNav = $activeAdminNav ?? 'dashboard';
$navGroups = [
    'Overview' => [
        ['key' => 'dashboard', 'href' => '/admin/dashboard.php', 'icon' => 'fas fa-tachometer-alt', 'label' => 'Dashboard'],
    ],
    'Management' => [
        ['key' => 'users', 'href' => '/admin/users/', 'icon' => 'fas fa-users', 'label' => 'Users'],
        ['key' => 'orders', 'href' => '/admin/orders/', 'icon' => 'fas fa-shopping-bag', 'label' => 'Orders'],
        ['key' => 'services', 'href' => '/admin/services/', 'icon' => 'fas fa-list-alt', 'label' => 'Services'],
        ['key' => 'categories', 'href' => '/admin/services/categories.php', 'icon' => 'fas fa-folder-open', 'label' => 'Categories'],
    ],
    'Finance' => [
        ['key' => 'transactions', 'href' => '/admin/transactions/', 'icon' => 'fas fa-exchange-alt', 'label' => 'Transactions'],
        ['key' => 'adjustment', 'href' => '/admin/transactions/adjustment.php', 'icon' => 'fas fa-wallet', 'label' => 'Wallet Adjustments'],
    ],
    'Support' => [
        ['key' => 'tickets', 'href' => '/admin/tickets/', 'icon' => 'fas fa-headset', 'label' => 'Tickets'],
    ],
    'Growth' => [
        ['key' => 'affiliates', 'href' => '/admin/affiliates/', 'icon' => 'fas fa-percentage', 'label' => 'Affiliates'],
        ['key' => 'child_panels', 'href' => '/admin/child-panels/', 'icon' => 'fas fa-layer-group', 'label' => 'Child Panels'],
    ],
    'Platform' => [
        ['key' => 'api', 'href' => '/admin/api/', 'icon' => 'fas fa-code', 'label' => 'API Management'],
        ['key' => 'analytics', 'href' => '/admin/analytics/', 'icon' => 'fas fa-chart-line', 'label' => 'Analytics'],
        ['key' => 'activity_logs', 'href' => '/admin/activity-logs/', 'icon' => 'fas fa-clipboard-list', 'label' => 'Activity Logs'],
        ['key' => 'settings', 'href' => '/admin/settings/', 'icon' => 'fas fa-cog', 'label' => 'Settings'],
    ],
];
?>
<aside class="fgh-adm-sidebar" aria-label="Admin Navigation">
  <a href="/admin/dashboard.php" class="fgh-adm-brand">
    <img src="/assets/images/famegrowhub-logo.jpg" alt="FameGrowHub Logo">
    <div>
      <div class="fgh-adm-brand-title">FameGrow<span>Hub</span></div>
      <div class="fgh-adm-brand-sub">Admin Console</div>
    </div>
  </a>
  <nav class="fgh-adm-nav">
    <?php foreach ($navGroups as $groupLabel => $items): ?>
      <div class="fgh-adm-nav-group"><?php echo admin_e($groupLabel); ?></div>
      <?php foreach ($items as $item): ?>
        <a href="<?php echo admin_e($item['href']); ?>" class="fgh-adm-nav-link <?php echo $activeAdminNav === $item['key'] ? 'active' : ''; ?>">
          <i class="<?php echo admin_e($item['icon']); ?>" aria-hidden="true"></i>
          <span><?php echo admin_e($item['label']); ?></span>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
</aside>
