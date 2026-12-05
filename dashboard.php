<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$pdo = get_db();
$uid = (int) $authUser['id'];
$activeCurrency = get_selected_currency();

// Real user order statistics
$totalOrders = (int) $pdo->prepare('SELECT COUNT(*) FROM orders WHERE user_id = :u')->execute([':u' => $uid]) ? 0 : 0;
$stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE user_id = :u');
$stmt->execute([':u' => $uid]);
$totalOrders = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = :u AND status = 'Completed'");
$stmt->execute([':u' => $uid]);
$completedOrders = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = :u AND status = 'Pending'");
$stmt->execute([':u' => $uid]);
$pendingOrders = (int) $stmt->fetchColumn();

// Recent 5 orders for authenticated user
$recStmt = $pdo->prepare(
    'SELECT o.id, o.quantity, o.status, o.created_at, s.name AS service_name
     FROM orders o
     LEFT JOIN services s ON s.id = o.service_id
     WHERE o.user_id = :u
     ORDER BY o.id DESC
     LIMIT 5'
);
$recStmt->execute([':u' => $uid]);
$recentOrders = $recStmt->fetchAll();

// Popular services resolved dynamically from SQLite services table
$popularQueries = [
    ['label' => 'Instagram Followers', 'icon' => 'fab fa-instagram', 'badge' => 'fgh-social-ig', 'like' => '%Instagram%Follower%'],
    ['label' => 'Instagram Likes',     'icon' => 'fas fa-heart',     'badge' => 'fgh-social-ig', 'like' => '%Instagram%Like%'],
    ['label' => 'Instagram Views',     'icon' => 'fas fa-play',      'badge' => 'fgh-social-ig', 'like' => '%Instagram%View%'],
    ['label' => 'YouTube Subscribers', 'icon' => 'fab fa-youtube',   'badge' => 'fgh-social-yt', 'like' => '%YouTube%Subscriber%'],
    ['label' => 'YouTube Views',       'icon' => 'fas fa-eye',       'badge' => 'fgh-social-yt', 'like' => '%YouTube%View%'],
    ['label' => 'Facebook Followers',  'icon' => 'fab fa-facebook-f','badge' => 'fgh-social-fb', 'like' => '%Facebook%Follower%'],
    ['label' => 'Telegram Members',    'icon' => 'fab fa-telegram-plane', 'badge' => 'fgh-social-tg', 'like' => '%Telegram%Member%'],
];

$popularServices = [];
$svcLookup = $pdo->prepare('SELECT id, name, rate FROM services WHERE name LIKE :q ORDER BY rate ASC, id ASC LIMIT 1');
foreach ($popularQueries as $pq) {
    $svcLookup->execute([':q' => $pq['like']]);
    $row = $svcLookup->fetch();
    if ($row) {
        $popularServices[] = [
            'id' => (int) $row['id'],
            'label' => $pq['label'],
            'name' => $row['name'],
            'rate' => (float) $row['rate'],
            'icon' => $pq['icon'],
            'badge' => $pq['badge'],
        ];
    }
}

$pageTitle = 'Dashboard - FameGrowHub';
$canonicalUrl = SITE_URL . '/';
$activeNav = 'dashboard';

require __DIR__ . '/includes/auth_header.php';
?>

<section class="fgh-hero">
  <div class="fgh-hero-left">
    <img src="assets/images/famegrowhub-logo.jpg" alt="FameGrowHub Logo" class="fgh-hero-logo">
    <div>
      <h1 class="fgh-hero-title">FameGrow<span>Hub</span></h1>
      <div class="fgh-hero-sub">Premium SMM Panel</div>
      <p class="fgh-hero-desc">Boost Your Social Media Presence with Fast &amp; Reliable Services</p>
      <a href="/new-order" class="fgh-btn-gold">Start New Order <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
  <div class="fgh-hero-icons">
    <a href="/services?q=Instagram" class="fgh-social-badge fgh-social-ig" title="Instagram"><img src="/assets/images/icons/instagram.svg" alt="Instagram" class="fgh-social-svg"></a>
    <a href="/services?q=Telegram" class="fgh-social-badge fgh-social-tg" title="Telegram"><img src="/assets/images/icons/telegram.svg" alt="Telegram" class="fgh-social-svg"></a>
    <a href="/services?q=Facebook" class="fgh-social-badge fgh-social-fb" title="Facebook"><img src="/assets/images/icons/facebook.svg" alt="Facebook" class="fgh-social-svg"></a>
    <a href="/services?q=YouTube" class="fgh-social-badge fgh-social-yt" title="YouTube"><img src="/assets/images/icons/youtube.svg" alt="YouTube" class="fgh-social-svg"></a>
  </div>
</section>

<section class="fgh-stats-grid">
  <div class="fgh-stat-card">
    <div class="fgh-stat-icon fgh-stat-purple"><i class="fas fa-users"></i></div>
    <div>
      <p class="fgh-stat-label">Total Orders</p>
      <h3 class="fgh-stat-val"><?php echo $totalOrders; ?></h3>
    </div>
  </div>
  <div class="fgh-stat-card">
    <div class="fgh-stat-icon fgh-stat-green"><i class="fas fa-wallet"></i></div>
    <div>
      <p class="fgh-stat-label">Wallet Balance</p>
      <h3 class="fgh-stat-val"><?php echo e(format_currency_amount((float) $authUser['balance'], $activeCurrency)); ?></h3>
    </div>
  </div>
  <div class="fgh-stat-card">
    <div class="fgh-stat-icon fgh-stat-blue"><i class="fas fa-check"></i></div>
    <div>
      <p class="fgh-stat-label">Completed Orders</p>
      <h3 class="fgh-stat-val"><?php echo $completedOrders; ?></h3>
    </div>
  </div>
  <div class="fgh-stat-card">
    <div class="fgh-stat-icon fgh-stat-orange"><i class="fas fa-clock"></i></div>
    <div>
      <p class="fgh-stat-label">Pending Orders</p>
      <h3 class="fgh-stat-val"><?php echo $pendingOrders; ?></h3>
    </div>
  </div>
</section>

<section class="fgh-panel-card">
  <div class="fgh-section-head">
    <h5><i class="fas fa-star" style="color: var(--fgh-gold);"></i> Our Popular Services</h5>
    <a href="/services" class="fgh-section-link">View All Services &rarr;</a>
  </div>
  <div class="fgh-popular-grid">
    <?php foreach ($popularServices as $ps):
      $svgMap = [
        'fgh-social-ig' => '/assets/images/icons/instagram.svg',
        'fgh-social-yt' => '/assets/images/icons/youtube.svg',
        'fgh-social-fb' => '/assets/images/icons/facebook.svg',
        'fgh-social-tg' => '/assets/images/icons/telegram.svg',
      ];
      $svgIcon = $svgMap[$ps['badge']] ?? '';
    ?>
      <div class="fgh-service-tile">
        <div class="fgh-social-badge <?php echo e($ps['badge']); ?>" style="width: 44px; height: 44px; font-size: 19px;">
          <?php if ($svgIcon !== ''): ?>
            <img src="<?php echo e($svgIcon); ?>" alt="<?php echo e($ps['label']); ?>" class="fgh-pop-svg">
          <?php else: ?>
            <i class="<?php echo e($ps['icon']); ?>"></i>
          <?php endif; ?>
        </div>
        <h6><?php echo e($ps['label']); ?></h6>
        <div class="fgh-service-rate">From <?php echo e(format_currency_amount($ps['rate'], $activeCurrency)); ?> / 1k</div>
        <a href="/new-order?service=<?php echo (int) $ps['id']; ?>" class="fgh-btn-sm-purple">Order Now &rarr;</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="fgh-two-col">
  <div class="fgh-panel-card mb-0">
    <div class="fgh-section-head">
      <h5><i class="fas fa-shopping-cart" style="color: var(--fgh-gold);"></i> Recent Orders</h5>
      <a href="/orders" class="fgh-section-link">View All &rarr;</a>
    </div>
    <div class="table-responsive">
      <table class="fgh-table">
        <thead>
          <tr>
            <th>Service</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentOrders)): ?>
            <tr><td colspan="4" class="text-center" style="color: var(--fgh-muted);">No orders placed yet.</td></tr>
          <?php else: ?>
            <?php foreach ($recentOrders as $ro): ?>
              <?php
                $st = strtolower(str_replace(' ', '', (string) $ro['status']));
                $badgeCls = 'fgh-badge-pending';
                if ($st === 'completed') $badgeCls = 'fgh-badge-completed';
                elseif ($st === 'processing' || $st === 'inprogress') $badgeCls = 'fgh-badge-processing';
                elseif ($st === 'partial') $badgeCls = 'fgh-badge-partial';
                elseif ($st === 'canceled' || $st === 'cancelled') $badgeCls = 'fgh-badge-canceled';
              ?>
              <tr>
                <td><?php echo e($ro['service_name'] ?? ('Service #' . (int) $ro['id'])); ?></td>
                <td><?php echo number_format((int) $ro['quantity']); ?></td>
                <td><span class="fgh-badge <?php echo $badgeCls; ?>"><?php echo e($ro['status']); ?></span></td>
                <td><?php echo e(substr((string) $ro['created_at'], 0, 10)); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="fgh-panel-card mb-0">
    <div class="fgh-section-head">
      <h5><i class="fas fa-shield-alt" style="color: #60A5FA;"></i> Why Choose FameGrowHub?</h5>
    </div>
    <ul class="fgh-why-list">
      <li><i class="fas fa-check-circle"></i> Instant Delivery</li>
      <li><i class="fas fa-check-circle"></i> 24/7 Support</li>
      <li><i class="fas fa-check-circle"></i> Secure &amp; Reliable</li>
      <li><i class="fas fa-check-circle"></i> Best Prices</li>
      <li><i class="fas fa-check-circle"></i> Customer Support</li>
    </ul>
  </div>
</section>

<?php
require __DIR__ . '/includes/auth_footer.php';
