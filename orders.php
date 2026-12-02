<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$statusSlug = strtolower(trim((string) ($_GET['status'] ?? '')));
$search = trim((string) ($_GET['search'] ?? ''));

$statusMap = [
    'pending' => 'Pending',
    'inprogress' => 'In progress',
    'completed' => 'Completed',
    'partial' => 'Partial',
    'processing' => 'Processing',
    'canceled' => 'Canceled',
];

$pdo = get_db();
$sql = 'SELECT o.*, s.name AS service_name FROM orders o LEFT JOIN services s ON s.id = o.service_id WHERE o.user_id = :uid';
$params = [':uid' => (int) $authUser['id']];

if (isset($statusMap[$statusSlug])) {
    $sql .= ' AND o.status = :st';
    $params[':st'] = $statusMap[$statusSlug];
}
if ($search !== '') {
    $sql .= ' AND (CAST(o.id AS TEXT) LIKE :q OR o.link LIKE :q OR s.name LIKE :q)';
    $params[':q'] = '%' . $search . '%';
}
$sql .= ' ORDER BY o.id DESC LIMIT 100';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Orders';
$canonicalUrl = SITE_URL . '/orders';
$activeNav = 'orders';

require __DIR__ . '/includes/auth_header.php';
?>

      <!-- Main variables *content* -->
      <div id="block_44"><div class="block-bg"></div><div class="container-fluid"><div class="orders-history ">
	<div class="row">
		<div class="col">
			<div class="orders-history__margin-tab">
				<div class="component_status_tabs">
					<div class="">
						<ul class="nav nav-pills tab">
							<li class="nav-item">
								<a class="nav-link <?php echo $statusSlug === '' ? 'active' : ''; ?>" href="/orders">All</a>
							</li>
							<li class="nav-item">
								<a class="nav-link " href="/orders/pending">Pending</a>
							</li>
							<li class="nav-item">
								<a class="nav-link " href="/orders/inprogress">In progress</a>
							</li>
							<li class="nav-item">
								<a class="nav-link " href="/orders/completed">Completed</a>
							</li>
							<li class="nav-item">
								<a class="nav-link " href="/orders/partial">Partial</a>
							</li>
							<li class="nav-item">
								<a class="nav-link " href="/orders/processing">Processing</a>
							</li>
							<li class="nav-item">
								<a class="nav-link " href="/orders/canceled">Canceled</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col">
			<div class="orders-history__margin-table">
				<div class="table-bg component_table ">
					<div class="table-wr ">
						<table class="table">
							<thead>
							<tr>
								<th>
									<div class="orders-history__margin-search orders-history__header-search">
										<div class="component_form_group component_button_search">
											<div class="">
												<form action="/orders" method="get" id="history-search">
													<div class="input-group">
														<input type="text" name="search" value="<?php echo e($search); ?>" class="form-control" value="" placeholder="Search">
														<div class="input-group-append">
															<button class="btn btn-big-secondary" type="submit">
																<span class="fas fa-search"></span>
															</button>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>
								</th>
							</tr>
							</thead>
						</table>
						<div class="table-responsive table-responsive__search ">
							<table class="table">
								<thead>
								<tr>
									<th>ID</th>
									<th>Date</th>
									<th>Link</th>
									<th>Charge</th>
									<th class="nowrap">Start count</th>
									<th>Quantity</th>
									<th>Service</th>
									<th>Status</th>
									<th>Remains</th>
																	</tr>
								</thead>
								<tbody>
<?php if (empty($orders)): ?>
  <tr><td colspan="9" class="text-center">No orders found.</td></tr>
<?php else: ?>
  <?php foreach ($orders as $ord): ?>
    <tr>
      <td data-label="ID"><?php echo (int) $ord['id']; ?></td>
      <td data-label="Date"><span class="nowrap"><?php echo e($ord['created_at']); ?></span></td>
      <td data-label="Link" class="table-link"><a href="<?php echo e($ord['link']); ?>" target="_blank" rel="noopener noreferrer"><?php echo e($ord['link']); ?></a></td>
      <td data-label="Charge"><?php echo e(format_currency_amount((float) $ord['charge'], $activeCurrency)); ?></td>
      <td data-label="Start count"><?php echo (int) $ord['start_count']; ?></td>
      <td data-label="Quantity"><?php echo (int) $ord['quantity']; ?></td>
      <td data-label="Service"><?php echo e($ord['service_name']); ?></td>
      <td data-label="Status"><?php echo e($ord['status']); ?></td>
      <td data-label="Remains"><?php echo (int) $ord['remains']; ?></td>
    </tr>
  <?php endforeach; ?>
<?php endif; ?>
</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-5">
			<nav class="component_pagination">
				<div class="">
									</div>
			</nav>
		</div>
	</div>
</div></div></div>
    
<?php
require __DIR__ . '/includes/auth_footer.php';
