</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <a class="brand" href="index.php#home" aria-label="<?= e($site['name']) ?> home"><span class="brand-mark"><?= e(strtoupper(substr($site['short_name'], 0, 1))) ?><span>.</span></span><span><?= e(strtoupper($site['short_name'])) ?><span class="brand-muted"><?= e(strtoupper(str_replace($site['short_name'], '', $site['name']))) ?></span></span></a>
        <p>Designed & built with care. <span>© <?= date('Y') ?> <?= e($site['name']) ?>.</span></p>
        <a class="back-top" href="#top" aria-label="Back to top"><?= icon('arrow-up') ?></a>
    </div>
</footer>
