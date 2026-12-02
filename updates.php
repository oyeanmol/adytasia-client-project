<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$search = trim((string) ($_GET['search'] ?? ''));
$pdo = get_db();

if ($search !== '') {
    $stmt = $pdo->prepare('SELECT * FROM service_updates WHERE service_name LIKE :q OR update_text LIKE :q ORDER BY id ASC LIMIT 100');
    $stmt->execute([':q' => '%' . $search . '%']);
} else {
    $stmt = $pdo->query('SELECT * FROM service_updates ORDER BY id ASC LIMIT 100');
}
$updates = $stmt->fetchAll();

$pageTitle = 'Updates';
$canonicalUrl = SITE_URL . '/updates';
$activeNav = 'updates';

require __DIR__ . '/includes/auth_header.php';
?>

      <!-- Main variables *content* -->
      <div id="block_45"><div class="block-bg"></div><div class="container-fluid"><div class="updates-list ">
    <div class="row">
        <div class="col ">
            <div class="updates-filters component_filter_form_group component_filter_card updates__margin-search">
                <div class="card">
                    <div class="row">
                                                    <div class="col-md-auto mb-3 mb-md-0">
                                <div class="component_filter_button">
                                    <div class="dropdown">
                                        <a class="btn btn-big-primary w-sm-auto w-100 dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                  <span>
                                                      All
                                                  </span>
                                        </a>
                                        <div class="dropdown-menu">
                                                                                            <a class="dropdown-item active" href="/updates">
                                                    All
                                                </a>
                                                                                            <a class="dropdown-item" href="/updates/new">
                                                    New service
                                                </a>
                                                                                            <a class="dropdown-item" href="/updates/decreased">
                                                    Rate decreased
                                                </a>
                                                                                            <a class="dropdown-item" href="/updates/increased">
                                                    Rate increased
                                                </a>
                                                                                            <a class="dropdown-item" href="/updates/enabled">
                                                    Service enabled
                                                </a>
                                                                                            <a class="dropdown-item" href="/updates/disabled">
                                                    Service disabled
                                                </a>
                                                                                    </div>
                                    </div>
                                </div>
                            </div>
                                                <div class="col">
                            <form action="/updates" method="get" id="history-search">
                                <div class="input-group">
                                    <input type="text" class="form-control" value="" placeholder="Search" name="search" value="<?php echo e($search); ?>">
                                    <span class="input-group-append component_button_search">
                                                <button class="btn btn-big-secondary" type="submit">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="updates__margin-table">
                <div class="table-bg component_table ">
                    <div class="table-wr table-responsive">
                        <table class="table updates-table">
                            <thead>
                            <tr>
                                <th>
                                    Service
                                </th>
                                <th>
                                    Date
                                </th>
                                <th>
                                    Update
                                </th>
                            </tr>
                            </thead>
                                                            <tbody>
<?php if (empty($updates)): ?>
  <tr><td colspan="3" class="text-center">No updates found.</td></tr>
<?php else: ?>
  <?php foreach ($updates as $u): ?>
    <tr>
      <td data-label="Service"><?php echo e($u['service_name']); ?></td>
      <td data-label="Date"><?php echo e($u['update_date']); ?></td>
      <td data-label="Update"><?php echo e($u['update_text']); ?></td>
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
    <div class="row">
        <div class="col-5">
            <nav class="component_pagination">
                <div class="">
                                                                    <ul class="pagination">
                                                                                                                                                                                                                                                                                                        <li class="page-item pagination-item pagination-item__active">
                                        <a href="/updates" class="page-link pagination-link">
                                            1
                                        </a>
                                    </li>
                                                                                                                                <li class="page-item pagination-item ">
                                        <a href="/updates/2" class="page-link pagination-link">
                                            2
                                        </a>
                                    </li>
                                                                                                                                <li class="page-item pagination-item ">
                                        <a href="/updates/3" class="page-link pagination-link">
                                            3
                                        </a>
                                    </li>
                                                                                                                                <li class="page-item pagination-item ">
                                        <a href="/updates/4" class="page-link pagination-link">
                                            4
                                        </a>
                                    </li>
                                                                                                                                <li class="page-item pagination-item ">
                                        <a href="/updates/5" class="page-link pagination-link">
                                            5
                                        </a>
                                    </li>
                                                                                                                                <li class="page-item pagination-item ">
                                        <a href="/updates/6" class="page-link pagination-link">
                                            6
                                        </a>
                                    </li>
                                                                                                                                <li class="page-item pagination-item ">
                                        <a href="/updates/7" class="page-link pagination-link">
                                            7
                                        </a>
                                    </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <li class="page-item pagination-item">
                                    <a href="/updates/2" class="page-link pagination-link" aria-label="Next">
                                        <span aria-hidden="true">»</span>
                                    </a>
                                </li>
                                                    </ul>
                                    </div>
            </nav>
        </div>
    </div>
</div></div></div>
    
<?php
require __DIR__ . '/includes/auth_footer.php';
