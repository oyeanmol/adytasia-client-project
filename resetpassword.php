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
        $resetBucket = 'reset:' . fgh_client_ip();
        $email = trim($_POST['ResetPasswordForm']['email'] ?? '');
        if (!fgh_rate_limit_check($resetBucket, 5)) {
            $formNotice = 'Too many password reset requests. Please wait 15 minutes and try again.';
        } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $formNotice = 'Please enter a valid email address.';
        } else {
            fgh_rate_limit_hit($resetBucket, 900);
            $rawToken = create_password_reset_token($email);
            $formNoticeType = 'success';
            $formNotice = 'If an account with that email exists, a password reset link has been generated.';
            $hostHeader = (string) ($_SERVER['HTTP_HOST'] ?? '');
            $isLocalHost = str_starts_with($hostHeader, 'localhost') || str_starts_with($hostHeader, '127.0.0.1');
            if ($rawToken !== null && $isLocalHost) {
                $localResetLink = SITE_URL . '/resetpassword?token=' . urlencode($rawToken);
            }
        }
    }
}

$pageTitle = 'Reset password - FameGrowHub';
$canonicalUrl = SITE_URL . '/resetpassword';
$activeNav = '';
$preloadHeroSign = false;
$includeSigninModule = false;

require __DIR__ . '/includes/header.php';
?>
<section id="block_62" class="fgh-auth-section">
    <div class="fgh-auth-stage">
        <div class="fgh-auth-orbit" aria-hidden="true"></div>
        <div class="fgh-auth-float fgh-auth-float--ig" aria-hidden="true"><img src="/assets/images/icons/instagram.svg" alt=""></div>
        <div class="fgh-auth-float fgh-auth-float--yt" aria-hidden="true"><img src="/assets/images/icons/youtube.svg" alt=""></div>
        <div class="fgh-auth-float fgh-auth-float--fb" aria-hidden="true"><img src="/assets/images/icons/facebook.svg" alt=""></div>
        <div class="fgh-auth-float fgh-auth-float--tg" aria-hidden="true"><img src="/assets/images/icons/telegram.svg" alt=""></div>

        <div class="fgh-auth-card">
            <div class="fgh-auth-brand">
                <img src="/assets/images/famegrowhub-logo.jpg" alt="FameGrowHub Logo" class="fgh-auth-logo">
                <div class="fgh-auth-brand-name">FameGrow<span>Hub</span></div>
                <div class="fgh-auth-brand-sub">Premium SMM Panel</div>
            </div>

            <div class="fgh-auth-heading">
                <h1>Reset <span>Password</span></h1>
                <p><?php echo $token !== '' ? 'Enter your new account password below' : 'Enter your email address to reset your password'; ?></p>
            </div>

            <?php if (!empty($formNotice)): ?>
                <div class="alert alert-<?php echo e($formNoticeType); ?> mb-3" role="alert">
                    <?php echo e($formNotice); ?>
                    <?php if ($localResetLink !== ''): ?>
                        <div class="mt-2 small">
                            Local dev reset link (no SMTP server configured):
                            <a href="<?php echo e($localResetLink); ?>" style="color:#FFC928; word-break:break-all;"><?php echo e($localResetLink); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <?php if ($token !== ''): ?>
                    <input type="hidden" name="token" value="<?php echo e($token); ?>">
                    <div class="form-group mb-3">
                        <label for="new_password" class="control-label">New Password</label>
                        <div class="fgh-auth-input-wrap">
                            <i class="far fa-lock fgh-auth-input-icon" aria-hidden="true"></i>
                            <input type="password" class="form-control" id="new_password" name="ResetPasswordForm[password]" placeholder="New password" autocomplete="new-password" required>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="confirm_password" class="control-label">Confirm Password</label>
                        <div class="fgh-auth-input-wrap">
                            <i class="far fa-lock fgh-auth-input-icon" aria-hidden="true"></i>
                            <input type="password" class="form-control" id="confirm_password" name="ResetPasswordForm[password_again]" placeholder="Confirm new password" autocomplete="new-password" required>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="form-group mb-3">
                        <label for="email" class="control-label">Email Address</label>
                        <div class="fgh-auth-input-wrap">
                            <i class="far fa-envelope fgh-auth-input-icon" aria-hidden="true"></i>
                            <input type="email" class="form-control" id="email" name="ResetPasswordForm[email]" placeholder="you@example.com" autocomplete="email" required>
                        </div>
                    </div>
                <?php endif; ?>

                <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                <button type="submit" class="btn btn-big-primary fgh-auth-submit mt-2">
                    <i class="fas fa-key" aria-hidden="true"></i> <?php echo $token !== '' ? 'Update Password' : 'Send Reset Link'; ?>
                </button>

                <div class="fgh-auth-footer-link">
                    Remember your password? <a href="/">Back to Sign In</a>
                </div>
            </form>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/includes/footer.php';
