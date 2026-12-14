<?php
declare(strict_types=1);
require __DIR__.'/includes/public.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyPost();
    header('Content-Type: application/json');
    $name = input('name');
    $email = input('email');
    $body = input('body');
    if (!$name || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 180 || !$body || mb_strlen($body) > 2500) {
        http_response_code(422);
        exit(json_encode(['message' => 'Enter your name, email address and a message up to 2,500 characters.']));
    }
    if (time() - ($_SESSION['message_time'] ?? 0) < 15) {
        http_response_code(429);
        exit(json_encode(['message' => 'Wait 15 seconds between messages.']));
    }
    query('INSERT INTO messages (name,email,body) VALUES (?,?,?)', [$name, $email, $body]);
    $_SESSION['message_time'] = time();
    echo json_encode(['message' => 'Thank you. Your message is in my inbox.']);
    exit;
}
publicHeader('about');
?>
<h2><?= e($profile['name']) ?></h2>
<p><?= nl2br(e($profile['bio'])) ?></p>
<h3>Education</h3><p><?= e($profile['education']) ?></p>
<?php if ($profile['awards']): ?><h3>Beyond the classroom</h3><p><?= e($profile['awards']) ?></p><?php endif ?>
<a class="pill primary" href="resume.php">View resume ↗</a>

<div id="contact" class="about-contact">
    <h3>Get in touch</h3>
    <a class="email" href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?> ↗</a>
    <div class="socials">
        <?php foreach (['github'=>'GitHub','linkedin'=>'LinkedIn','facebook'=>'Facebook'] as $network=>$label):
            if ($profile[$network]): ?><a href="<?= e($profile[$network]) ?>" target="_blank" rel="noopener noreferrer"><?= $label ?> ↗</a><?php endif ?>
        <?php endforeach ?>
    </div>
    <form method="post" action="about.php" class="contact-form">
        <?= token() ?>
        <label>Your name<input name="name" autocomplete="name" maxlength="100" required></label>
        <label>Email<input name="email" type="email" autocomplete="email" maxlength="180" required></label>
        <label>Message<textarea name="body" maxlength="2500" rows="4" required></textarea></label>
        <button class="primary pill">Send message →</button>
        <div role="status"></div>
    </form>
</div>
<?php publicFooter('about'); ?>
