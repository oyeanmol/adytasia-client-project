<?php
$csrfToken = get_csrf_token();
$includeSigninModule = $includeSigninModule ?? false;
$assetPrefix = $assetPrefix ?? '';
?>
    </div>
    <div class="wrapper-content__footer">
       <div id="block_42"><div class="block-bg"></div><div class="container-fluid"><div class="footer ">
    <div class="component-footer__public-copyright text-center position-relative">
                    <p class="text-center"><a target="_self" href="/terms"><span style="text-align: CENTER">Terms</span></a><span style="text-align: CENTER"> &nbsp;&nbsp;&nbsp;&nbsp;© FameGrowHub (All Rights Reserved) &nbsp;&nbsp;&nbsp;</span><a target="_self" href="/refund-policy"><span style="text-align: CENTER">Refund Policy</span></a></p>
            </div>
</div></div></div>     </div>
  </div>
</div>
<!-- Notifications wrapper -->
<div id="notify-wrapper" class="alert alert-success mb-3 hidden" style="display: none;"></div>




<div class="integration-fixed integration-fixed__bottom-right">
    <style>
    .whatsapp-button {
        width: 60px;
        height: 60px;
        bottom: 40px;
        right: 40px;
        background-color: #25d366;
        color: #FFF !important;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 0px 4px 8px 0px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        -webkit-transition: all 0.3s ease;
        -moz-transition: all 0.3s ease;
        -o-transition: all 0.3s ease;
        -ms-transition: all 0.3s ease;
        transition: all 0.3s ease;
        transform: scale(0.9);
        outline: none !important;
    }

    .whatsapp-button svg {
        fill: #fff;
    }

    .whatsapp-button:hover {
        transform: scale(1);
        background-color: #1fcc5f;
    }
</style>
<div class="whatsapp-container">
    <a href="https://api.whatsapp.com/send?phone=<?php echo e(WHATSAPP_NUMBER); ?>" target="_blank" class="whatsapp-button">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="26">
            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
        </svg>
    </a>
</div></div>
  <script type="text/javascript" src="<?php echo e($assetPrefix); ?>assets/js/k7aqgrzyag7hl2h8.js">
      </script>
  <script type="text/javascript" src="<?php echo e($assetPrefix); ?>assets/js/1wch7enqkklzt9md.js">
      </script>
  <script type="text/javascript" src="<?php echo e($assetPrefix); ?>assets/js/yufjhdcmgd0ileln.js">
      </script>
  <script type="text/javascript" src="<?php echo e($assetPrefix); ?>assets/js/scoliasnik6obmj7.js">
      </script>
  <script type="text/javascript" >
     window.modules.layouts = <?php echo json_encode(['theme_id' => 22, 'auth' => 0, 'live' => true, 'csrftoken' => $csrfToken], JSON_UNESCAPED_SLASHES); ?>;   </script>
<?php if ($includeSigninModule): ?>
  <script type="text/javascript" >
     window.modules.signin = [];   </script>
  <script type="text/javascript" >
     window.modules.captcha_config = {"captcha_required":false,"captcha_site_key":"6Lf8tcctAAAAANcj2tbXXu9ASHCNsYmpuXUVvRkx","captcha_type":"g-recaptcha","altcha_url":"https:\/\/altcha.perfectpanel.com\/v1\/challenge?apiKey=key_1k6vhpdsm0093hleuou","altcha_used":false,"trusted_email_domains":["gmail.com","googlemail.com","outlook.com","hotmail.com","live.com","msn.com","yahoo.com","yahoo.co.jp","ymail.com","qq.com","foxmail.com","icloud.com","me.com","mac.com","naver.com","yandex.ru","yandex.com","yandex.kz","mail.ru","inbox.ru","bk.ru","list.ru","163.com","126.com","gmx.com","gmx.de","gmx.net","daum.net","aol.com","libero.it","proton.me","protonmail.com"],"is_editor":true,"recaptcha_use_recaptcha_net":false};   </script>
<?php endif; ?>
  <script type="text/javascript" >
     window.modules.user_app_show_config = [];   </script>
  <script type="text/javascript" >
      </script>
</body>
</html>
