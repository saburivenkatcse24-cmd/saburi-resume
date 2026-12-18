<?php
require_once __DIR__ . '/config.php';
$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || $subject === '' || strlen($subject) > 150 || $message === '' || strlen($message) > 5000) {
        $error = 'Please complete every field with valid details.';
    } else {
        try {
            $statement = database()->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)');
            $statement->execute(['name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $message]);
            $sent = true;
            $_POST = [];
        } catch (Throwable $exception) {
            error_log('Resume contact form failed: ' . $exception->getMessage());
            $error = 'The message could not be saved. Please try again after checking the database setup.';
        }
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Contact | Saburi Venkat K</title><link rel="stylesheet" href="styles.css"></head><body><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">SV</span><span>PORTFOLIO<span class="brand-dot">.</span></span></a><nav class="nav" aria-label="Main navigation"><a href="index.php">Home</a><a href="education.php">Education</a><a href="projects.php">Projects</a><a href="activities.php">Activities</a><a href="personal.php">Personal</a><a class="active" href="contact.php">Contact</a></nav><div class="nav-actions"><a class="avatar-button" href="#photo" aria-label="View profile photo"><img src="https://raw.githubusercontent.com/saburivenkatcse24-cmd/saburi-resume/main/portrait.png" alt="Saburi Venkat K"></a></div><button class="menu-toggle" aria-label="Open navigation">☰</button></header><main class="page-shell inner-page contact-page"><div class="eyebrow"><span class="status-dot"></span> 05 — YOUR TURN</div><div class="page-heading"><div><p class="kicker">LET'S CONNECT</p><h1>Have a good<br><span>idea?</span></h1></div><p class="heading-aside">I’m open to learning opportunities, collaborations, and conversations about building useful things.</p></div><section class="contact-layout"><div class="contact-main"><p class="contact-prompt">The best projects start with a conversation. Reach out and say hello.</p><a class="email-link" href="mailto:saburivenkat@gmail.com">saburivenkat@gmail.com <span>↗</span></a><div class="contact-details"><div><span>PHONE</span><a href="tel:+917483006060">+91 74830 06060</a></div><div><span>LOCATION</span><p>Bengaluru, India</p></div></div></div><aside class="social-box"><span class="kicker">FIND ME ONLINE</span><a href="https://github.com/SaburiVenkat" target="_blank" rel="noreferrer">GitHub <span>↗</span></a><a href="https://www.linkedin.com/" target="_blank" rel="noreferrer">LinkedIn <span>↗</span></a></aside></section><div class="resume-contact-form">
  <?php if ($sent): ?><p class="form-notice form-success">Thanks! Your message was saved successfully.</p><?php endif; ?>
  <?php if ($error !== ''): ?><p class="form-notice form-error"><?= h($error) ?></p><?php endif; ?>
  <h2>Send me a message</h2>
  <form method="post" action="contact.php">
    <label for="name">Your name</label><input id="name" name="name" maxlength="100" required value="<?= h($_POST['name'] ?? '') ?>">
    <label for="email">Email</label><input id="email" name="email" type="email" maxlength="190" required value="<?= h($_POST['email'] ?? '') ?>">
    <label for="subject">Subject</label><input id="subject" name="subject" maxlength="150" required value="<?= h($_POST['subject'] ?? '') ?>">
    <label for="message">Message</label><textarea id="message" name="message" rows="5" maxlength="5000" required><?= h($_POST['message'] ?? '') ?></textarea>
    <button class="button button-dark" type="submit">Save message</button>
  </form>
</div><div class="page-next"><span>BACK TO THE START</span><a href="index.php">Overview <span>↗</span></a></div></main><footer class="site-footer"><span>© 2026 SABURI VENKAT K</span><span>BUILT WITH CURIOSITY</span><a href="mailto:saburivenkat@gmail.com">SAY HELLO ↗</a></footer><div class="photo-modal" id="photo"><a class="modal-close" href="#" aria-label="Close photo">×</a><a class="modal-backdrop" href="#" aria-label="Close photo"></a><img src="https://raw.githubusercontent.com/saburivenkatcse24-cmd/saburi-resume/main/portrait.png" alt="Full profile photo of Saburi Venkat K"></div></body></html>
