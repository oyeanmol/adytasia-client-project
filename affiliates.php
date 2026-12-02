<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$pdo = get_db();

$stmt = $pdo->prepare('SELECT * FROM affiliate_stats WHERE user_id = :uid LIMIT 1');
$stmt->execute([':uid' => (int) $authUser['id']]);
$aff = $stmt->fetch();
if (!$aff) {
    $code = substr(hash('sha256', $authUser['username'] . ':' . $authUser['id']), 0, 10);
    $pdo->prepare('INSERT OR IGNORE INTO affiliate_stats (user_id, referral_code) VALUES (:uid, :code)')
        ->execute([':uid' => (int) $authUser['id'], ':code' => $code]);
    $stmt->execute([':uid' => (int) $authUser['id']]);
    $aff = $stmt->fetch();
}

$referralLink = SITE_URL . '/signup?ref=' . urlencode($aff['referral_code']);

$pageTitle = 'Affiliates';
$canonicalUrl = SITE_URL . '/affiliates';
$activeNav = 'affiliates';

require __DIR__ . '/includes/auth_header.php';
?>

      <!-- Main variables *content* -->
      <div id="block_156"><div class="block-bg"></div><div class="container"><div class="text-block-with-card ">
    <div class="row">
        <div class="col-12">
            <div class="component_card_1">
                <div class="card">
                    <div class="text-block__description">
                                                    <p>You can earn upto <span style="color: var(--color-id-187)"><strong style="font-weight: bold">5% Commission</strong></span> if someone registers through <span style="color: var(--color-id-187)">your link</span> and purchases our services, You can check-out the <span style="color: var(--color-id-187)">analytics</span> below here👇, We will add the commission money into your wallet not into your bank account so copy<span style="color: var(--color-id-187)"> your affiliate link</span> and start working together🤝</p>
                                            </div>
                </div>
            </div>
        </div>
    </div>
</div></div></div><div id="block_58"><div class="block-bg"></div><div class="container"><div class="affiliates-info">
    <div class="row affiliates-info__alignment affiliate-block__main-table">
        <div class="col-lg-12">
            <div class="table-bg affiliates-info__data-table component_table_link ">
                <div class="table-wr table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Referral link</th>
                            <th>Commission rate</th>
                            <th>Minimum payout</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td data-label="Referral link" nowrap="">
                                <span id="link" class="mr-1"><?php echo e($referralLink); ?></span>
                                <a href="#">
                                            <span data-clip="true" title="Link copied" data-clipboard-action="copy" data-clipboard-target="#link" class="fas fa-clone"></span>
                                </a>
                            </td>
                            <td data-label="Commission rate">5%</td>
                            <td data-label="Minimum payout">$50.00</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row affiliates-info__alignment">
        <div class="col-lg-12">
            <div class="table-bg component_table_statistics ">
                <div class="table-wr table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Visits</th>
                            <th>Registrations</th>
                            <th>Referrals</th>
                            <th>Conversion rate</th>
                            <th>Total earnings</th>
                            <th>Available earnings</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="affiliates-table-border-none">
                            <td data-label="Visits">0</td>
                            <td data-label="Registrations">0</td>
                            <td data-label="Referrals">0</td>
                            <td data-label="Conversion rate">0.00%</td>
                            <td data-label="Total earnings">$0.00</td>
                            <td data-label="Available earnings">$0.00</td>
                        </tr>
                                                </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div></div></div><div id="block_55"><div class="block-bg"></div><div class="container"><div class="affiliates-list">
    <div class="row">
        <div class="col-lg-12">
            <div class="table-bg affiliate-block__table-payments component_table ">
                <div class="table-wr table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Payout date</th>
                            <th>Payout amount</th>
                            <th>Payout status</th>
                        </tr>
                        </thead>
                        <tbody>
                                                    <tr>
                                <td colspan="3">
                                    &nbsp;
                                </td>
                            </tr>
                                                </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <nav class="component_pagination">
                <div class="">
                                    </div>
            </nav>
        </div>
    </div>
</div></div></div>
    
<?php
require __DIR__ . '/includes/auth_footer.php';
