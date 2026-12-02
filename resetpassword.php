<?php
require_once __DIR__ . '/includes/functions.php';

$formNotice = '';
$formNoticeType = 'danger';
$localResetLink = '';
$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['_csrf'] ?? '';
    if (!verify_csrf_token($csrf)) {
        $formNotice = 'Invalid security token. Please refresh the page and try again.';
    } elseif ($token !== '') {
        $newPass = $_POST['ResetPasswordForm']['password'] ?? '';
        $confirmPass = $_POST['ResetPasswordForm']['password_again'] ?? '';
        if ($newPass === '' || strlen($newPass) < 6) {
            $formNotice = 'Please enter a new password (at least 6 characters).';
        } elseif ($newPass !== $confirmPass) {
            $formNotice = 'Passwords do not match.';
        } else {
            [$ok, $msg] = complete_password_reset($token, $newPass);
            $formNoticeType = $ok ? 'success' : 'danger';
            $formNotice = $msg;
            if ($ok) {
                $token = '';
            }
        }
    } else {
        $email = trim($_POST['ResetPasswordForm']['email'] ?? '');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $formNotice = 'Please enter a valid email address.';
        } else {
            $rawToken = create_password_reset_token($email);
            $formNoticeType = 'success';
            $formNotice = 'If an account with that email exists, a password reset link has been generated.';
            if ($rawToken !== null) {
                $localResetLink = SITE_URL . '/resetpassword?token=' . urlencode($rawToken);
            }
        }
    }
}

$pageTitle = 'Reset password - ADYTASIA';
$canonicalUrl = SITE_URL . '/resetpassword';
$activeNav = '';
$preloadHeroSign = false;
$includeSigninModule = false;

require __DIR__ . '/includes/header.php';
?>
<div id="block_62"><div class="block-bg"></div><div class="container"><div class="reset-password-form">
    <div class="row reset-password-form__alignment">
        <div class="col-lg-4">
            <div class="component_card">
                <div class="card">
                    <?php if (!empty($formNotice)): ?>
                        <div class="alert alert-<?php echo e($formNoticeType); ?> mb-3" role="alert">
                            <?php echo e($formNotice); ?>
                            <?php if ($localResetLink !== ''): ?>
                                <div class="mt-2 small">
                                    Local dev reset link (no SMTP server configured):
                                    <a href="<?php echo e($localResetLink); ?>"><?php echo e($localResetLink); ?></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" action="">
                        <div class="component_form_group">
                            <?php if ($token !== ''): ?>
                                <input type="hidden" name="token" value="<?php echo e($token); ?>">
                                <div class="form-group">
                                    <label for="new_password" class="control-label">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="ResetPasswordForm[password]" required>
                                </div>
                                <div class="form-group">
                                    <label for="confirm_password" class="control-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="ResetPasswordForm[password_again]" required>
                                </div>
                            <?php else: ?>
                                <div class="">
                                    <div class="form-group">
                                        <label for="email" class="control-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="ResetPasswordForm[email]">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                            <div class="component_button_submit">
                                <div class="">
                                    <button type="submit" class="btn btn-block btn-big-primary"><?php echo $token !== '' ? 'Update password' : 'Send'; ?></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div></div></div>
<?php
require __DIR__ . '/includes/footer.php';
