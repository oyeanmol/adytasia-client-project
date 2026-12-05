<?php
require_once __DIR__ . '/includes/functions.php';

$authUser = require_local_auth();
$cpNotice = '';
$cpNoticeType = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['_csrf'] ?? '';
    $domain = trim((string) ($_POST['CreateOrderForm']['domain'] ?? ''));
    $currency = trim((string) ($_POST['CreateOrderForm']['currency'] ?? 'USD'));
    $adminUser = trim((string) ($_POST['CreateOrderForm']['username'] ?? ''));
    $adminPass = (string) ($_POST['CreateOrderForm']['password'] ?? '');
    $adminPassConfirm = (string) ($_POST['CreateOrderForm']['password_confirm'] ?? '');

    if (!verify_csrf_token($csrf)) {
        $cpNotice = 'Invalid security token. Please refresh and try again.';
    } elseif ($domain === '' || $adminUser === '' || $adminPass === '') {
        $cpNotice = 'Please fill in domain, admin username, and admin password.';
    } elseif ($adminPass !== $adminPassConfirm) {
        $cpNotice = 'Admin passwords do not match.';
    } else {
        $pdo = get_db();
        $pdo->prepare(
            'INSERT INTO child_panels (user_id, domain, currency, admin_username, admin_password_hash, price)
             VALUES (:uid, :dom, :cur, :au, :ap, 25.00)'
        )->execute([
            ':uid' => (int) $authUser['id'],
            ':dom' => $domain,
            ':cur' => $currency,
            ':au' => $adminUser,
            ':ap' => password_hash($adminPass, PASSWORD_DEFAULT),
        ]);
        $cpNoticeType = 'success';
        $cpNotice = 'Local simulation: Child panel request for "' . $domain . '" ($25/month) recorded without charging real funds.';
    }
}

$pageTitle = 'Child panel';
$canonicalUrl = SITE_URL . '/child-panel';
$activeNav = 'child_panel';

require __DIR__ . '/includes/auth_header.php';
?>

      <!-- Main variables *content* -->
      <div id="block_157"><div class="block-bg"></div><div class="block-divider-top"><svg width="100%" height="100%" viewBox="0 0 1280 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><g fill="currentColor"><path d="M0 0v100c20 17.3 40 29.51 80 29.51 51.79 0 74.69-48.57 151.75-48.57 73.72 0 91 54.88 191.56 54.88C543.95 135.8 554 14 665.69 14c109.46 0 98.85 87 188.2 87 70.37 0 69.81-33.73 115.6-33.73 55.85 0 62 39.62 115.6 39.62 58.08 0 57.52-46.59 115-46.59 39.8 0 60 22.48 79.89 39.69V0z"></path></g></svg></div><div class="container"><div class="text-block ">
    <div class="row">
        <div class="col-12">
            <div class="text-block__description">
                                    <p class="text-left"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">If you do not have any idea about </strong></span></span><span style="color: var(--color-id-187)"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">SMM Panels</strong></span></span></span><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold"> and </strong></span></span><span style="color: var(--color-id-187)"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">Services</strong></span></span></span><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold"> then Watch these </strong></span></span><span style="color: var(--color-id-199)"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">Two Videos Closely</strong></span></span></span><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold"> so that you can understand the concept and functionality</strong></span></span></p>
<p class="text-left"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">अगर आपको </strong></span></span><span style="color: var(--color-id-199)"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">SMM Panels and Services</strong></span></span></span><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold"> के बारे में कोई भी जानकारी नहीं है की ये क्या है और कैसे काम करती ही तो आप हमारे ये </strong></span></span><span style="color: var(--color-id-214)"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">दो VIDEOS</strong></span></span></span><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold"> को पहले ध्यान से देखें ताकि आपके सभी </strong></span></span><span style="color: var(--color-id-200)"><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold">doubts solve</strong></span></span></span><span style="font-size: 20px"><span style="text-align: LEFT"><strong style="font-weight: bold"> हो सकें</strong></span></span></p>
                            </div>
        </div>
    </div>
</div></div></div><div id="block_158"><div class="block-bg"></div><div class="container"><div class="text-block-with-button ">
    <div class="row">
        <div class="col-12">
            <div class="text-block-with-button__description">
                                    <p><strong>Part 1 (SMM Panels and Industry Explained)</strong></p>
                            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="text-block-with-button__button component_button_link">
                <div class="">
                    <a class="btn btn-big-primary" target="_self" href="https://www.youtube.com/watch?v=blpwPtGeS_k">
                                                    <p>WATCH NOW</p>
                                            </a>
                </div>
            </div>
        </div>
    </div>
</div></div></div><div id="block_159"><div class="block-bg"></div><div class="block-divider-bottom"><svg width="100%" height="100%" viewBox="0 0 1280 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><g fill="currentColor"><path d="M504.854,80.066c7.812,0,14.893,0.318,21.41,0.879 c-25.925,22.475-56.093,40.852-102.946,40.852c-20.779,0-37.996-2.349-52.898-6.07C413.517,107.295,434.056,80.066,504.854,80.066z M775.938,51.947c19.145,18.596,39.097,35.051,77.956,35.051c46.907,0,62.299-14.986,80.912-24.98 c-21.357-15.783-46.804-28.348-85.489-28.348C816.829,33.671,794.233,41.411,775.938,51.947z" fill-opacity=".3"></path><path d="M1200.112,46.292c39.804,0,59.986,22.479,79.888,39.69v16.805 c-19.903-10.835-40.084-21.777-79.888-21.777c-72.014,0-78.715,43.559-147.964,43.559c-56.84,0-81.247-35.876-117.342-62.552 c9.309-4.998,19.423-8.749,34.69-8.749c55.846,0,61.99,39.617,115.602,39.617C1143.177,92.887,1142.618,46.292,1200.112,46.292z M80.011,115.488c-40.006,0-60.008-12.206-80.011-29.506v16.806c20.003,10.891,40.005,21.782,80.011,21.782 c80.004,0,78.597-30.407,137.669-30.407c55.971,0,62.526,24.026,126.337,24.026c9.858,0,18.509-0.916,26.404-2.461 c-57.186-14.278-80.177-48.808-138.66-48.808C154.698,66.919,131.801,115.488,80.011,115.488z M526.265,80.945 c56.848,4.902,70.056,28.726,137.193,28.726c54.001,0,73.43-35.237,112.48-57.724C751.06,27.782,727.548,0,665.691,0 C597.381,0,567.086,45.555,526.265,80.945z" fill-opacity=".5"></path><path d="M0,0v85.982c20.003,17.3,40.005,29.506,80.011,29.506c51.791,0,74.688-48.569,151.751-48.569 c58.482,0,81.473,34.531,138.66,48.808c43.096-8.432,63.634-35.662,134.433-35.662c7.812,0,14.893,0.318,21.41,0.879 C567.086,45.555,597.381,0,665.691,0c61.856,0,85.369,27.782,110.246,51.947c18.295-10.536,40.891-18.276,73.378-18.276 c38.685,0,64.132,12.564,85.489,28.348c9.309-4.998,19.423-8.749,34.69-8.749c55.846,0,61.99,39.617,115.602,39.617 c58.08,0,57.521-46.595,115.015-46.595c39.804,0,59.986,22.479,79.888,39.69V0H0z"></path></g></svg></div><div class="container"><div class="text-block-with-button ">
    <div class="row">
        <div class="col-12">
            <div class="text-block-with-button__description">
                                    <p><strong>Part 2 (Management of Panel or SMM Website)</strong></p>
                            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="text-block-with-button__button component_button_link">
                <div class="">
                    <a class="btn btn-big-primary" target="_self" href="https://www.youtube.com/watch?v=3EVsDGfyfyM">
                                                    <p>WATCH NOW</p>
                                            </a>
                </div>
            </div>
        </div>
    </div>
</div></div></div><div id="block_160"><div class="block-bg"></div><div class="container"><div class="text-block ">
    <div class="row">
        <div class="col-12">
            <div class="text-block__description">
                                    <h4 class="text-center"><span style="text-align: CENTER"><strong style="font-weight: bold">😍You can make a </strong></span><span style="color: var(--color-id-187)"><span style="text-align: CENTER"><strong style="font-weight: bold">Child Panel</strong></span></span><span style="text-align: CENTER"><strong style="font-weight: bold"> of FameGrowHub Panel and Start working with us by </strong></span><span style="color: var(--color-id-187)"><span style="text-align: CENTER"><strong style="font-weight: bold">paying just 25$</strong></span></span><span style="text-align: CENTER"><strong style="font-weight: bold"> monthly and and resell our services with </strong></span><span style="color: var(--color-id-187)"><span style="text-align: CENTER"><strong style="font-weight: bold">10% discount</strong></span></span><span style="text-align: CENTER"><strong style="font-weight: bold">👇</strong></span></h4>
                            </div>
        </div>
    </div>
</div></div></div><div id="block_68"><div class="block-bg"></div><div class="container"><div class="order-child-form ">
    <div class="row">
        <div class="col-lg-12">
            <div class="component_card">
                <div class="card">
                    <?php if (!empty($cpNotice)): ?><div class="alert alert-<?php echo e($cpNoticeType); ?> mb-3" role="alert"><?php echo e($cpNotice); ?></div><?php endif; ?>
<form action="/child-panel" method="post" class="component_form_group">
                        <div class="">
                                                        <div class="form-group">
                                <label for="domain" class="control-label">Domain</label>
                                <input type="text" class="form-control" id="domain" name="CreateOrderForm[domain]" value="">
                            </div>
                            <div class="component_alert_dns">
                                <div class="">
                                    <div class="alert alert-info">
                                        <div>Please change nameservers to:</div>
                                        <ul style="padding-left: 20px">
                                                                                            <li>dns1.cloudns.net</li>
                                                                                            <li>dns2.cloudns.net</li>
                                                                                    </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="createorderform-currency">Currency</label>
                                <select id="createorderform-currency" class="form-control" name="CreateOrderForm[currency]" aria-required="true">
                                                                            <option value="USD">
                                            United States Dollars (USD)
                                        </option>
                                                                            <option value="RUB">
                                            Russian Rubles (RUB)
                                        </option>
                                                                            <option value="THB">
                                            Thai Baht (THB)
                                        </option>
                                                                            <option value="TRY">
                                            Turkish Lira (TRY)
                                        </option>
                                                                            <option value="EUR">
                                            Euro (EUR)
                                        </option>
                                                                            <option value="IDR">
                                            Indonesian Rupiah (IDR)
                                        </option>
                                                                            <option value="BRL">
                                            Brazilian Real (BRL)
                                        </option>
                                                                            <option value="CNY">
                                            Chinese Yuan (CNY)
                                        </option>
                                                                            <option value="KRW">
                                            South Korean Won (KRW)
                                        </option>
                                                                            <option value="INR">
                                            Indian Rupee (INR)
                                        </option>
                                                                            <option value="IRR">
                                            Iranian Rial (IRR)
                                        </option>
                                                                            <option value="SAR">
                                            Saudi Arabia Riyal (SAR)
                                        </option>
                                                                            <option value="PLN">
                                            Polish złoty (PLN)
                                        </option>
                                                                            <option value="MYR">
                                            Malaysian Ringgit (MYR)
                                        </option>
                                                                            <option value="GBP">
                                            Pound sterling (GBP)
                                        </option>
                                                                            <option value="KWD">
                                            Kuwaiti dinar (KWD)
                                        </option>
                                                                            <option value="SEK">
                                            Swedish krona (SEK)
                                        </option>
                                                                            <option value="ILS">
                                            Israeli shekel (ILS)
                                        </option>
                                                                            <option value="HKD">
                                            Hong Kong dollar (HKD)
                                        </option>
                                                                            <option value="NGN">
                                            Nigerian naira (NGN)
                                        </option>
                                                                            <option value="KES">
                                            Kenyan shilling (KES)
                                        </option>
                                                                            <option value="JPY">
                                            Japanese Yen (JPY)
                                        </option>
                                                                            <option value="ARS">
                                            Argentine peso (ARS)
                                        </option>
                                                                            <option value="VND">
                                            Vietnamese đồng (VND)
                                        </option>
                                                                            <option value="CAD">
                                            Canadian dollar (CAD)
                                        </option>
                                                                            <option value="IQD">
                                            Iraqi dinar (IQD)
                                        </option>
                                                                            <option value="TWD">
                                            New Taiwan Dollar (TWD)
                                        </option>
                                                                            <option value="AZN">
                                            Azerbaijani manat (AZN)
                                        </option>
                                                                            <option value="BYN">
                                            Belarusian ruble (BYN)
                                        </option>
                                                                            <option value="KZT">
                                            Kazakhstani tenge (KZT)
                                        </option>
                                                                            <option value="UAH">
                                            Ukrainian hryvnia (UAH)
                                        </option>
                                                                            <option value="RON">
                                            Romanian leu (RON)
                                        </option>
                                                                            <option value="AED">
                                            United Arab Emirates dirham (AED)
                                        </option>
                                                                            <option value="COP">
                                            Colombian peso (COP)
                                        </option>
                                                                            <option value="PKR">
                                            Pakistan Rupee (PKR)
                                        </option>
                                                                            <option value="EGP">
                                            Egyptian Pound (EGP)
                                        </option>
                                                                            <option value="PHP">
                                            Philippine peso (PHP)
                                        </option>
                                                                            <option value="GHS">
                                            Ghanaian Cedi (GHS)
                                        </option>
                                                                            <option value="BDT">
                                            Bangladeshi taka (BDT)
                                        </option>
                                                                            <option value="MAD">
                                            Moroccan dirham (MAD)
                                        </option>
                                                                            <option value="NPR">
                                            Nepalese Rupee (NPR)
                                        </option>
                                                                            <option value="TND">
                                            Tunisian Dinar (TND)
                                        </option>
                                                                            <option value="CLP">
                                            Chilean Peso (CLP)
                                        </option>
                                                                            <option value="XOF">
                                            CFA Franc BCEAO (XOF)
                                        </option>
                                                                            <option value="LYD">
                                            Libyan Dinar (LYD)
                                        </option>
                                                                            <option value="TZS">
                                            Tanzanian shilling (TZS)
                                        </option>
                                                                            <option value="MXN">
                                            Mexican peso (MXN)
                                        </option>
                                                                            <option value="UGX">
                                            Ugandan shilling (UGX)
                                        </option>
                                                                            <option value="ZAR">
                                            South African rand (ZAR)
                                        </option>
                                                                            <option value="PGK">
                                            Papua New Guinean kina (PGK)
                                        </option>
                                                                            <option value="RWF">
                                            Rwandan franc (RWF)
                                        </option>
                                                                            <option value="XAF">
                                            Central African CFA franc (XAF)
                                        </option>
                                                                            <option value="OMR">
                                            Omani rial (OMR)
                                        </option>
                                                                            <option value="LAK">
                                            Laotian kip (LAK)
                                        </option>
                                                                            <option value="UZS">
                                            Uzbekistan Sum (UZS)
                                        </option>
                                                                            <option value="SDG">
                                            Sudanese pound (SDG)
                                        </option>
                                                                            <option value="CZK">
                                            Czech koruna (CZK)
                                        </option>
                                                                            <option value="SYP">
                                            Syrian pound (SYP)
                                        </option>
                                                                            <option value="DKK">
                                            Danish krone (DKK)
                                        </option>
                                                                            <option value="PEN">
                                            Peruvian sol (PEN)
                                        </option>
                                                                            <option value="HUF">
                                            Hungarian forint (HUF)
                                        </option>
                                                                            <option value="NOK">
                                            Norwegian krone (NOK)
                                        </option>
                                                                            <option value="MZN">
                                            Mozambican metical (MZN)
                                        </option>
                                                                            <option value="AOA">
                                            Angolan kwanza (AOA)
                                        </option>
                                                                            <option value="YER">
                                            Yemeni Rial (YER)
                                        </option>
                                                                            <option value="JOD">
                                            Jordanian dinar (JOD)
                                        </option>
                                                                            <option value="MMK">
                                            Myanmar kyat (MMK)
                                        </option>
                                                                            <option value="AMD">
                                            Armenian dram (AMD)
                                        </option>
                                                                            <option value="AUD">
                                            Australian dollar (AUD)
                                        </option>
                                                                            <option value="BAM">
                                            Bosnia-Herzegovina convertible mark (BAM)
                                        </option>
                                                                            <option value="BHD">
                                            Bahraini dinar (BHD)
                                        </option>
                                                                            <option value="CDF">
                                            Congolese franc (CDF)
                                        </option>
                                                                            <option value="LKR">
                                            Sri Lankan rupee (LKR)
                                        </option>
                                                                            <option value="MKD">
                                            Macedonian denar (MKD)
                                        </option>
                                                                            <option value="QAR">
                                            Qatari riyal (QAR)
                                        </option>
                                                                            <option value="RSD">
                                            Serbian dinar (RSD)
                                        </option>
                                                                            <option value="ZWG">
                                            Zimbabwe Gold (ZWG)
                                        </option>
                                                                            <option value="KGS">
                                            Kyrgyzstani som (KGS)
                                        </option>
                                                                    </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="createorderform-username">Admin username</label>
                                <input type="text" id="createorderform-username" class="form-control" name="CreateOrderForm[username]" aria-required="true" value="">
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="createorderform-password">Admin password</label>
                                <input type="password" id="createorderform-password" class="form-control" name="CreateOrderForm[password]" aria-required="true">
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="createorderform-password_confirm">Confirm password</label>
                                <input type="password" id="createorderform-password_confirm" class="form-control" name="CreateOrderForm[password_confirm]" aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="price" class="control-label">Price per month</label>
                                <input type="text" class="form-control" id="price" value="$25.00" readonly="">
                            </div>
                        </div>
                        <input type="hidden" name="_csrf" value="<?php echo e(get_csrf_token()); ?>">
                        <div class="component_button_submit">
                            <div class="">
                                <button class="btn btn-block btn-big-primary" type="submit">
                                    Submit order
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div></div></div>
    
<?php
require __DIR__ . '/includes/auth_footer.php';
