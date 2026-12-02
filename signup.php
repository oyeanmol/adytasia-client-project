<?php
require_once __DIR__ . '/includes/functions.php';

$formNotice = '';
$formNoticeType = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['_csrf'] ?? '';
    $login = trim($_POST['RegistrationForm']['login'] ?? '');
    $email = trim($_POST['RegistrationForm']['email'] ?? '');
    $whatsapp = trim($_POST['RegistrationForm']['whatsapp'] ?? '');
    $password = $_POST['RegistrationForm']['password'] ?? '';
    $passwordAgain = $_POST['RegistrationForm']['password_again'] ?? '';

    if (!verify_csrf_token($csrf)) {
        $formNotice = 'Invalid security token. Please refresh the page and try again.';
    } elseif (!verify_recaptcha_if_configured($_POST['g-recaptcha-response'] ?? null)) {
        $formNotice = 'Please complete the reCAPTCHA verification.';
    } elseif ($login === '' || $email === '' || $password === '') {
        $formNotice = 'Please fill in all required registration fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formNotice = 'Please enter a valid email address.';
    } elseif (strpos($login, ' ') !== false) {
        $formNotice = 'Username must not contain spaces.';
    } elseif ($password !== $passwordAgain) {
        $formNotice = 'Passwords do not match.';
    } else {
        [$ok, $msg] = register_local_user($login, $email, $whatsapp, $password);
        $formNoticeType = $ok ? 'success' : 'danger';
        $formNotice = $ok ? $msg . ' You can now sign in on the homepage.' : $msg;
    }
}

$pageTitle = 'Sign up - ADYTASIA';
$canonicalUrl = 'https://adytasia.net/signup';
$activeNav = 'signup';
$preloadHeroSign = false;
$includeSigninModule = false;

require __DIR__ . '/includes/header.php';
?>
<div id="block_105"><div class="block-bg"></div><div class="container"><div class="text-block-with-card ">
    <div class="row">
        <div class="col-12">
            <div class="component_card_1">
                <div class="card">
                    <div class="text-block__description">
                                                    <h4 class="text-center"><span style="text-align: CENTER"><strong style="font-weight: bold">🚫Don't use </strong></span><span style="color: var(--color-id-217)"><span style="text-align: CENTER"><strong style="font-weight: bold">SPACE</strong></span></span><span style="text-align: CENTER"><strong style="font-weight: bold"> in user name else you will not be able to </strong></span><span style="color: var(--color-id-218)"><span style="text-align: CENTER"><strong style="font-weight: bold">SIGNUP</strong></span></span></h4>
                                            </div>
                </div>
            </div>
        </div>
    </div>
</div></div></div><div id="block_53"><div class="block-bg"></div><div class="container"><div class="sign-in">
    <div class="row sign-up-center-alignment">
        <div class="col-lg-8">
            <div class="component_card">
                <div class="card">
                    <?php if (!empty($formNotice)): ?>
                        <div class="alert alert-<?php echo e($formNoticeType); ?> mb-3" role="alert">
                            <?php echo e($formNotice); ?>
                        </div>
                    <?php endif; ?>
                    <form action="" method="post">
                        <div>
                                                                                                                                                <div class="component_form_group">
                                    <div class="">
                                        <div class="form-group">
                                            <label for="login" class="control-label">Username</label>
                                            <input type="text" class="form-control" id="login" value="" name="RegistrationForm[login]" required>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="component_form_group">
                                    <div class="">
                                        <div class="form-group">
                                            <label for="email" class="control-label">Email</label>
                                            <input type="email" class="form-control" id="email" value="" name="RegistrationForm[email]" required>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="component_form_group">
                                    <div class="">
                                        <div class="form-group">
                                            <label for="whatsapp" class="control-label">WhatsApp</label>
                                            <input type="text" class="form-control" id="whatsapp" value="" name="RegistrationForm[whatsapp]" >
                                        </div>
                                    </div>
                                </div>
                                                            <div class="component_form_group">
                                    <div class="">
                                        <div class="form-group">
                                            <label for="password" class="control-label">Password</label>
                                            <input type="password" class="form-control" id="password" value="" name="RegistrationForm[password]" required>
                                        </div>
                                    </div>
                                </div>
                                                            <div class="component_form_group">
                                    <div class="">
                                        <div class="form-group">
                                            <label for="password_again" class="control-label">Confirm password</label>
                                            <input type="password" class="form-control" id="password_again" value="" name="RegistrationForm[password_again]" required>
                                        </div>
                                    </div>
                                </div>
                                                                                </div>

                        <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                        <div class="component_button_submit">
                            <div class="form-group">
                                <div class="">
                                    <button type="submit" class="btn btn-block btn-big-primary">Sign up</button>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">Already have an account?<a href="/" class="sign-up-center-signin-link">Sign in</a></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div></div></div>
<?php
require __DIR__ . '/includes/footer.php';
