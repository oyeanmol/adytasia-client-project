<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$pdo = get_db();
$accNotice = '';
$accNoticeType = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['_csrf'] ?? '';
    $action = (string) ($_GET['action'] ?? '');

    if (!verify_csrf_token($csrf)) {
        $accNotice = 'Invalid security token. Please refresh and try again.';
    } elseif ($action === 'newkey') {
        $newKey = bin2hex(random_bytes(32));
        $pdo->prepare('UPDATE users SET api_key = :k WHERE id = :uid')->execute([':k' => $newKey, ':uid' => (int) $authUser['id']]);
        $_SESSION['user']['api_key'] = $newKey;
        $authUser = get_user_record((int) $authUser['id']);
        $accNoticeType = 'success';
        $accNotice = 'New API key generated: ' . $newKey;
    } elseif ($action === '2fa_generate') {
        $secret = strtoupper(substr(bin2hex(random_bytes(16)), 0, 16));
        $pdo->prepare('UPDATE users SET twofa_secret = :s WHERE id = :uid')->execute([':s' => $secret, ':uid' => (int) $authUser['id']]);
        $authUser = get_user_record((int) $authUser['id']);
        $accNoticeType = 'info';
        $accNotice = 'Local 2FA secret generated: ' . $secret . '. Enter any 6-digit code in the approval form to enable 2FA locally.';
    } elseif ($action === '2fa_approve') {
        $code = trim((string) ($_POST['code'] ?? ''));
        if (!preg_match('/^\d{6}$/', $code)) {
            $accNotice = 'Please enter a valid 6-digit numeric verification code.';
        } else {
            $pdo->prepare('UPDATE users SET twofa_enabled = 1 WHERE id = :uid')->execute([':uid' => (int) $authUser['id']]);
            $authUser = get_user_record((int) $authUser['id']);
            $accNoticeType = 'success';
            $accNotice = 'Two-factor authentication enabled for your local account.';
        }
    } elseif ($action === 'change_email') {
        $newEmail = trim((string) ($_POST['email'] ?? $_POST['SettingsFrom']['email'] ?? ''));
        if ($newEmail === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $accNotice = 'Please enter a valid new email address.';
        } else {
            $pdo->prepare('UPDATE users SET email = :e WHERE id = :uid')->execute([':e' => $newEmail, ':uid' => (int) $authUser['id']]);
            $_SESSION['user']['email'] = $newEmail;
            $authUser = get_user_record((int) $authUser['id']);
            $accNoticeType = 'success';
            $accNotice = 'Email updated to ' . $newEmail . '.';
        }
    } elseif (isset($_POST['SettingsFrom']['lang'])) {
        $lang = trim((string) $_POST['SettingsFrom']['lang']);
        $pdo->prepare('UPDATE users SET language = :l WHERE id = :uid')->execute([':l' => $lang, ':uid' => (int) $authUser['id']]);
        $accNoticeType = 'success';
        $accNotice = 'Language preference saved (' . $lang . ').';
    } elseif (isset($_POST['SettingsFrom']['timezone'])) {
        $tz = trim((string) $_POST['SettingsFrom']['timezone']);
        $pdo->prepare('UPDATE users SET timezone = :t WHERE id = :uid')->execute([':t' => $tz, ':uid' => (int) $authUser['id']]);
        $accNoticeType = 'success';
        $accNotice = 'Timezone saved (' . $tz . ').';
    } elseif (isset($_POST['SettingsFrom']['current_password'])) {
        $cur = (string) $_POST['SettingsFrom']['current_password'];
        $newP = (string) ($_POST['SettingsFrom']['password'] ?? '');
        $conf = (string) ($_POST['SettingsFrom']['confirm_password'] ?? '');
        $row = $pdo->prepare('SELECT password_hash FROM users WHERE id = :uid LIMIT 1');
        $row->execute([':uid' => (int) $authUser['id']]);
        $hash = (string) $row->fetchColumn();
        if (!password_verify($cur, $hash)) {
            $accNotice = 'Current password is incorrect.';
        } elseif (strlen($newP) < 6 || $newP !== $conf) {
            $accNotice = 'New passwords must match and be at least 6 characters.';
        } else {
            $pdo->prepare('UPDATE users SET password_hash = :ph WHERE id = :uid')
                ->execute([':ph' => password_hash($newP, PASSWORD_DEFAULT), ':uid' => (int) $authUser['id']]);
            session_regenerate_id(true);
            $accNoticeType = 'success';
            $accNotice = 'Password updated successfully.';
        }
    }
}

$pageTitle = 'Account';
$canonicalUrl = SITE_URL . '/account';
$activeNav = 'account';

require __DIR__ . '/includes/auth_header.php';
?>

      <!-- Main variables *content* -->
      <div id="block_56"><?php if (!empty($accNotice)): ?><div class="container mt-3"><div class="alert alert-<?php echo e($accNoticeType); ?>" role="alert"><?php echo e($accNotice); ?></div></div><?php endif; ?><div class="block-bg"></div><div class="container"><div class="account ">
    <div class="row">
        <div class="col-lg-12">
                                    <div class="component_tabs account-card">
                <div class="">
                    <ul class="nav nav-pills tab">
                        <li class="nav-item">
                            <a class="nav-link active" href="/account">General</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/notifications">Notifications</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="component_card">
                <div class="card account-card">
                    <div class="component_form_group">
                        <div class="">
                                                                                    <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" id="username" value="<?php echo e($authUser['username']); ?>" disabled="disabled">
                            </div>
                            <div class="component_button_save">
                                <div class="form-group">
                                    <label for="email" class="control-label">Email</label>
                                    <input type="text" class="form-control" id="email" value="<?php echo e($authUser['email']); ?>" readonly="">
                                </div>
                                <button class="btn btn-block btn-big-primary" id="changeEmailLink">
                                    Change email
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="component_card">
                <div class="card account-card">
                    <form class="component_form_group" method="post" action="">
                        <div class="">
                            <div class="form-group">
                                <label>Language</label>
                                <div class="d-flex">
                                    <div class="w-100">
                                        <select class="form-control" id="language" name="SettingsFrom[lang]">
                                                                                            <option value="en" selected="">English</option>
                                                                                    </select>
                                    </div>
                                    <div class="account-button-right">
                                        <div class="component_button_save">
                                            <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                                            <button type="submit" class="btn btn-block btn-big-primary">
                                                Save
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="component_card">
                <div class="card account-card">
                    <form class="component_form_group" method="post" action="">
                        <div class="">
                                                        <div class="form-group">
                                <label>Current password</label>
                                <input type="password" class="form-control" id="current" name="SettingsFrom[current_password]">
                            </div>
                            <div class="form-group">
                                <label>New password</label>
                                <input type="password" class="form-control" id="new" name="SettingsFrom[password]">
                            </div>
                            <div class="form-group">
                                <label>Confirm new password</label>
                                <input type="password" class="form-control" id="confirm" name="SettingsFrom[confirm_password]">
                            </div>
                        </div>
                        <div class="component_button_save">
                            <div class="">
                                <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                                <button class="btn btn-block btn-big-primary" type="submit">
                                    Change password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="component_card">
                <div class="card account-card">
                    <div id="2fa-approve-error-block" style="display: none;" class="alert alert-dismissible alert-danger mb-3 ">
                        <button type="button" class="close">×</button>
                        <span id="2fa-error-text"></span>
                    </div>

                    <div class="component_form_group ">
                        <div class="form-group">
                            <label>
                                Two-factor authentication
                                                            </label>

                            <!-- 2FA Form generate code -->
                            <form id="2fa-generate-form" method="post" action="/account/2fa/generate" style=" display: block; ">
                                <div class="mb-4">Email-based option to add an extra layer of protection to your account. When signing in you’ll need to enter a code that will be sent to your email address.</div>
                                <input type="hidden" name="enabled" value="1">
                                <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                                <div class="component_button_save">
                                    <div class="">
                                        <button id="2fa-generate" type="submit" class="btn btn-block btn-big-primary">
                                                                                            Enable
                                                                                    </button>
                                    </div>
                                </div>
                            </form>

                            <!-- 2FA Form approve code -->
                            <form id="2fa-approve-form" method="post" action="/account/2fa/approve" style=" display: none; ">
                                <div class="mb-4">Please check your email and enter the code below.</div>
                                <div class="form-group">
                                    <label for="code" class="control-label">Code</label>
                                    <input type="text" id="code" name="code" class="form-control">
                                </div>
                                <input type="hidden" name="enabled" value="1">
                                <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                                <div class="component_button_save">
                                    <div class="">
                                        <button id="2fa-approve" type="submit" class="btn btn-block btn-big-primary">
                                                                                            Enable
                                                                                    </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="component_card">
                <div class="card account-card">
                    <form class="component_form_group" method="post" action="">
                        <div class="">
                            <div class="form-group">
                                <label>Timezone</label>
                                <div class="d-flex">
                                    <div class="w-100">
                                        <select name="SettingsFrom[timezone]" id="timezone" class="form-control">
                                                                                            <option value="-43200">(UTC -12:00) Baker/Howland Island</option>
                                                                                            <option value="-39600">(UTC -11:00) Niue</option>
                                                                                            <option value="-36000">(UTC -10:00) Hawaii-Aleutian Standard Time, Cook Islands, Tahiti</option>
                                                                                            <option value="-34200">(UTC -9:30) Marquesas Islands</option>
                                                                                            <option value="-32400">(UTC -9:00) Alaska Standard Time, Gambier Islands</option>
                                                                                            <option value="-28800">(UTC -8:00) Pacific Standard Time, Clipperton Island</option>
                                                                                            <option value="-25200">(UTC -7:00) Mountain Standard Time</option>
                                                                                            <option value="-21600">(UTC -6:00) Central Standard Time</option>
                                                                                            <option value="-18000">(UTC -5:00) Eastern Standard Time, Western Caribbean Standard Time</option>
                                                                                            <option value="-16200">(UTC -4:30) Venezuelan Standard Time</option>
                                                                                            <option value="-14400">(UTC -4:00) Atlantic Standard Time, Eastern Caribbean Standard Time</option>
                                                                                            <option value="-12600">(UTC -3:30) Newfoundland Standard Time</option>
                                                                                            <option value="-10800">(UTC -3:00) Argentina, Brazil, French Guiana, Uruguay</option>
                                                                                            <option value="-7200">(UTC -2:00) South Georgia/South Sandwich Islands</option>
                                                                                            <option value="-3600">(UTC -1:00) Azores, Cape Verde Islands</option>
                                                                                            <option value="0">(UTC) Greenwich Mean Time, Western European Time</option>
                                                                                            <option value="3600">(UTC +1:00) Central European Time, West Africa Time</option>
                                                                                            <option value="7200">(UTC +2:00) Central Africa Time, Eastern European Time, Kaliningrad Time</option>
                                                                                            <option value="10800">(UTC +3:00) Moscow Time, East Africa Time, Arabia Standard Time</option>
                                                                                            <option value="12600">(UTC +3:30) Iran Standard Time</option>
                                                                                            <option value="14400">(UTC +4:00) Azerbaijan Standard Time, Samara Time</option>
                                                                                            <option value="16200">(UTC +4:30) Afghanistan</option>
                                                                                            <option value="18000">(UTC +5:00) Pakistan Standard Time, Yekaterinburg Time</option>
                                                                                            <option value="19800" selected="">(UTC +5:30) Indian Standard Time, Sri Lanka Time</option>
                                                                                            <option value="20700">(UTC +5:45) Nepal Time</option>
                                                                                            <option value="21600">(UTC +6:00) Bangladesh Standard Time, Bhutan Time, Omsk Time</option>
                                                                                            <option value="23400">(UTC +6:30) Cocos Islands, Myanmar</option>
                                                                                            <option value="25200">(UTC +7:00) Krasnoyarsk Time, Cambodia, Laos, Thailand, Vietnam</option>
                                                                                            <option value="28800">(UTC +8:00) Australian Western Standard Time, Beijing Time, Irkutsk Time</option>
                                                                                            <option value="31500">(UTC +8:45) Australian Central Western Standard Time</option>
                                                                                            <option value="32400">(UTC +9:00) Japan Standard Time, Korea Standard Time, Yakutsk Time</option>
                                                                                            <option value="34200">(UTC +9:30) Australian Central Standard Time</option>
                                                                                            <option value="36000">(UTC +10:00) Australian Eastern Standard Time, Vladivostok Time</option>
                                                                                            <option value="37800">(UTC +10:30) Lord Howe Island</option>
                                                                                            <option value="39600">(UTC +11:00) Srednekolymsk Time, Solomon Islands, Vanuatu</option>
                                                                                            <option value="41400">(UTC +11:30) Norfolk Island</option>
                                                                                            <option value="43200">(UTC +12:00) Fiji, Gilbert Islands, Kamchatka Time, New Zealand Standard Time</option>
                                                                                            <option value="45900">(UTC +12:45) Chatham Islands Standard Time</option>
                                                                                            <option value="46800">(UTC +13:00) Samoa Time Zone, Phoenix Islands Time, Tonga</option>
                                                                                            <option value="50400">(UTC +14:00) Line Islands</option>
                                                                                    </select>
                                    </div>
                                    <div class="account-button-right">
                                        <div class="component_button_save">
                                            <div class="">
                                                <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                                                <button class="btn btn-block btn-big-primary" type="submit">
                                                    Save
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="component_card">
                <div class="card account-card">
                    <div style=" display: none; " class="alert alert-dismissible alert-danger mr-2 mb-3 ">
                        <button type="button" class="close">×</button>
                        <span></span>
                    </div>
                    <form class="component_form_group" action="/account/newkey" method="post">
                        <div class="">
                            <div class="form-group">
                                <label>API key</label>
                                <div class="d-flex">
                                                                        <div class="">
                                        <div class="component_button_save">
                                            <div class="">
                                                <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                                                <button class="btn btn-block btn-big-primary" type="submit">
                                                    Generate new
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change email -->
<div class="modal fade" tabindex="-1" role="dialog" id="changeEmailModal" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <form id="changeEmailForm" class="modal-content" method="post" action="/change-email">
            <div class="modal-header">
                <h4 class="modal-title">Change email</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body component_form_group">
                <div id="changeEmailError" class="error-summary alert alert-dismissible alert-danger mb-3 hidden"></div>
                <div class="form-group">
                    <label for="current-email">Current email</label>
                    <input type="email" class="form-control" value="<?php echo e($authUser['email']); ?>" readonly="">
                </div>
                <div class="form-group">
                    <label for="new-email">New email</label>
                    <input type="email" class="form-control" id="new-email" name="ChangeEmailForm[email]">
                </div>
                <div class="form-group">
                    <label for="current-password">Current password</label>
                    <input type="password" class="form-control" id="current-password" name="ChangeEmailForm[password]">
                </div>
                <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
            </div>
            <div class="modal-footer component_button_save">
                <button type="button" class="btn btn-big-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-big-primary" id="changeEmailSubmitBtn">Change email</button>
            </div>
        </form>
    </div>
</div></div></div>
    
<?php
require __DIR__ . '/includes/auth_footer.php';
