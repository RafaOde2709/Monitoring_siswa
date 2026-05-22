        </div><!-- /.page-content -->
    </div><!-- /.main-content -->
</div><!-- /.app-layout -->

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<?php if (isset($extraJS)): ?>
    <?php foreach ($extraJS as $js): ?>
        <script src="<?= $js ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
<?php if (isset($inlineJS)): ?>
<script><?= $inlineJS ?></script>
<?php endif; ?>
</body>
</html>
