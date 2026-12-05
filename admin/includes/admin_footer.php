    </main>
  </div>
</div>
<?php $jsVer = (int) @filemtime(__DIR__ . '/../assets/js/admin.js'); ?>
<script src="/admin/assets/js/admin.js?v=<?php echo $jsVer; ?>"></script>
<?php if (!empty($adminExtraScripts)) { echo $adminExtraScripts; } ?>
</body>
</html>
