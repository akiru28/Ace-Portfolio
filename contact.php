<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Contact — ' . $site['name'];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">LET'S CONNECT</p><h1>Let's start a <span class="gradient-text">conversation.</span></h1><p>Have a question, an idea, or a project in mind? Send a message.</p></div></section>
<section class="section"><div class="container contact-page-grid">
    <div class="contact-details reveal"><p class="eyebrow">CONTACT DETAILS</p><h2>Reach out<br>anytime.</h2><p class="muted-copy">The quickest way to reach me is through email or my social profiles.</p><a class="contact-email large-email" href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?> <?= icon('arrow-up-right') ?></a><div class="social-list vertical-socials"><?php foreach ($site['socials'] as $label => $url): ?><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($label) ?> <?= icon('arrow-up-right') ?></a><?php endforeach; ?></div><p class="location-line"><?= icon('location') ?> <?= e($site['location']) ?></p></div>
    <form class="contact-form reveal" id="contact-form" data-recipient="<?= e($site['email']) ?>" novalidate>
        <p class="eyebrow">SEND A MESSAGE</p>
        <label for="name">Your name</label><input id="name" name="name" type="text" autocomplete="name" placeholder="John Doe" required minlength="2">
        <label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
        <label for="message">Message</label><textarea id="message" name="message" rows="6" placeholder="Tell me a little about what you have in mind..." required minlength="10"></textarea>
        <p class="form-hint">This form opens your default email app with your message prepared. It does not store or send data to a server.</p>
        <button class="button button-primary submit-button" type="submit">Prepare email <?= icon('arrow-up-right') ?></button><p class="form-status" id="form-status" role="status" aria-live="polite"></p>
    </form>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; require __DIR__ . '/includes/scripts.php'; ?>
</body></html>
