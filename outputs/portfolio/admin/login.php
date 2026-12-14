<?php
declare(strict_types=1);
require dirname(__DIR__).'/includes/app.php';
require dirname(__DIR__).'/includes/auth.php';
require dirname(__DIR__).'/includes/mailer.php';

$returnTo = '../index.php#top';
$mode = input('mode', $_GET);
if ($account) redirect($account['role']==='admin' ? 'dashboard.php' : $returnTo);

$register = $mode === 'register';
$verify = $mode === 'verify';
$reset = $mode === 'reset';
$resetConfirm = $reset && input('step', $_GET) === 'confirm';

if ($verify && empty($_SESSION['pending_reg_email'])) {
    redirect('login.php?mode=register');
}

function maskEmailAddress(string $email): string {
    [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
    if ($local === '' || $domain === '') return $email;
    $head = mb_substr($local, 0, min(2, mb_strlen($local)));
    return $head.str_repeat('•', max(2, mb_strlen($local) - mb_strlen($head))).'@'.$domain;
}

$heading = match (true) {
    $register => 'Create account',
    $verify => 'Verify email',
    $reset => ($resetConfirm ? 'New password' : 'Forgot password'),
    default => 'Welcome back',
};

$pendingEmail = (string)($_SESSION['pending_reg_email'] ?? '');
$resetEmail = (string)($_SESSION['reset_email'] ?? '');
$intro = match (true) {
    $register => 'Enter your email to receive a 6-digit verification code and unlock your account.',
    $verify => 'Enter the 6-digit code sent from '.e(appConfig('smtp_user') ?: 'the owner email').' to '.e($pendingEmail).'.',
    $reset && $resetConfirm => 'Enter the 6-digit recovery code sent to '.($resetEmail !== '' ? maskEmailAddress($resetEmail) : 'your email').' and choose a new password.',
    $reset => 'Enter your registered email or username and we will send a 6-digit recovery code.',
    default => 'Sign in to access your saved projects or dashboard.',
};

$username = input('username');
$emailInput = mb_strtolower(input('email'));
$identifier = input('identifier');
$newPassword = $register || ($reset && $resetConfirm);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyPost();
    $action = input('action');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if ($verify) {
        if ($action === 'resend') {
            $row = query(
                'SELECT payload_json FROM auth_codes WHERE purpose=? AND target_email=? AND consumed_at IS NULL ORDER BY id DESC LIMIT 1',
                ['register', $pendingEmail]
            )->fetch();
            $payload = $row ? json_decode((string)$row['payload_json'], true) : null;
            if (!is_array($payload)) {
                unset($_SESSION['pending_reg_email']);
                notice('Your registration session expired. Fill in the sign-up form again.', true);
                redirect('login.php?mode=register');
            }
            try {
                if (!mailConfigured()) throw new RuntimeException('Email delivery is not configured on this server yet.');
                $otp = issueAuthCode('register', $pendingEmail, null, $payload);
                sendAuthOtpEmail($pendingEmail, (string)($payload['username'] ?? ''), $otp, 'register');
                notice('A fresh 6-digit code was sent to '.$pendingEmail.'.');
            } catch (DomainException $error) {
                notice($error->getMessage(), true);
            } catch (Throwable $error) {
                consumeLatestPendingCode('register', $pendingEmail);
                error_log('Register OTP resend error: '.$error->getMessage());
                notice($error->getMessage(), true);
            }
            redirect('login.php?mode=verify');
        } else {
            $submittedOtp = input('code');
            $verified = verifyAuthCode('register', $pendingEmail, $submittedOtp);
            $payload = $verified ? json_decode((string)$verified['payload_json'], true) : null;
            if (!$verified || !is_array($payload) || empty($payload['username']) || empty($payload['password_hash'])) {
                notice('Invalid or expired 6-digit verification code. Check your email or request a new code.', true);
            } else {
                try {
                    query(
                        'INSERT INTO users (username, email, password, display_name, role, email_verified_at) VALUES (?, ?, ?, ?, ?, NOW())',
                        [$payload['username'], $pendingEmail, $payload['password_hash'], $payload['username'], 'user']
                    );
                    $newId = (int)$db->lastInsertId();
                    unset($_SESSION['pending_reg_email']);
                    signInUser($newId, 0, 'user');
                    notice('Account verified! Welcome, '.$payload['username'].'.');
                    redirect($returnTo);
                } catch (PDOException $error) {
                    unset($_SESSION['pending_reg_email']);
                    if (($error->errorInfo[1] ?? null) === 1062) {
                        notice('That username or email is now registered. Sign in below.', true);
                        redirect('login.php');
                    }
                    throw $error;
                }
            }
        }
    } elseif ($register) {
        if (!filter_var($emailInput, FILTER_VALIDATE_EMAIL) || mb_strlen($emailInput) > 255) {
            notice('Enter a valid email address.', true);
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]{3,40}$/D', $username)) {
            notice('Use 3–40 letters, numbers, dots, underscores or hyphens for your username.', true);
        } elseif (strlen($password)<8 || strlen($password)>72 || str_contains($password, chr(0))) {
            notice('Choose a password between 8 and 72 bytes.', true);
        } elseif ($password !== ($_POST['confirm'] ?? '')) {
            notice('Passwords must match.', true);
        } elseif (query('SELECT 1 FROM users WHERE username=?', [$username])->fetchColumn()) {
            notice('That username is taken. Choose another.', true);
        } elseif (query('SELECT 1 FROM users WHERE email=?', [$emailInput])->fetchColumn()) {
            notice('An account with that email already exists. Sign in or reset your password.', true);
        } elseif (!mailConfigured()) {
            notice('Email verification is not configured yet (add Gmail SMTP credentials) or choose Continue with Google below.', true);
        } else {
            try {
                $payload = [
                    'username' => $username,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ];
                $otp = issueAuthCode('register', $emailInput, null, $payload);
                sendAuthOtpEmail($emailInput, $username, $otp, 'register');
                $_SESSION['pending_reg_email'] = $emailInput;
                notice('We sent a 6-digit verification code to '.$emailInput.'.');
                redirect('login.php?mode=verify');
            } catch (DomainException $error) {
                notice($error->getMessage(), true);
            } catch (Throwable $error) {
                consumeLatestPendingCode('register', $emailInput);
                error_log('Register OTP send error: '.$error->getMessage());
                notice('Could not send the verification email: '.$error->getMessage(), true);
            }
        }
    } elseif ($reset && !$resetConfirm) {
        if ($identifier === '') {
            notice('Enter your email address or username.', true);
        } elseif (!mailConfigured()) {
            notice('Email recovery is not configured yet on this server. Add Gmail SMTP credentials to send recovery codes.', true);
        } else {
            $user = query(
                'SELECT id, username, COALESCE(display_name,username) AS display_name, email FROM users WHERE email=? OR username=?',
                [mb_strtolower($identifier), $identifier]
            )->fetch();
            $sentError = null;
            if ($user && !empty($user['email'])) {
                try {
                    $otp = issueAuthCode('reset', $user['email'], (int)$user['id']);
                    sendAuthOtpEmail($user['email'], $user['display_name'], $otp, 'reset');
                } catch (DomainException $error) {
                    $sentError = $error->getMessage();
                } catch (Throwable $error) {
                    consumeLatestPendingCode('reset', $user['email']);
                    error_log('Reset OTP send error: '.$error->getMessage());
                    $sentError = 'Could not send the recovery email right now. Check the server mail setup.';
                }
            }
            if ($sentError !== null) {
                notice($sentError, true);
            } else {
                $_SESSION['reset_email'] = $user['email'] ?? (filter_var($identifier, FILTER_VALIDATE_EMAIL) ? mb_strtolower($identifier) : '');
                notice('If an account with a verified email matches, a 6-digit recovery code has been sent.');
                redirect('login.php?mode=reset&step=confirm');
            }
        }
    } elseif ($reset && $resetConfirm) {
        if ($action === 'resend') {
            if ($resetEmail === '') {
                notice('Start from the Forgot password form to request a new code.', true);
                redirect('login.php?mode=reset');
            }
            $user = query('SELECT id, COALESCE(display_name,username) AS display_name, email FROM users WHERE email=?', [$resetEmail])->fetch();
            if ($user) {
                try {
                    $otp = issueAuthCode('reset', $user['email'], (int)$user['id']);
                    sendAuthOtpEmail($user['email'], $user['display_name'], $otp, 'reset');
                    notice('Sent a fresh 6-digit recovery code.');
                } catch (DomainException $error) {
                    notice($error->getMessage(), true);
                } catch (Throwable $error) {
                    consumeLatestPendingCode('reset', $user['email']);
                    notice('Could not resend the recovery email.', true);
                }
            } else {
                notice('If an account matches, a fresh code has been sent.');
            }
            redirect('login.php?mode=reset&step=confirm');
        } else {
            $lookupEmail = $resetEmail !== '' ? $resetEmail : mb_strtolower(input('email'));
            $submittedOtp = input('code');
            if ($lookupEmail === '' || !filter_var($lookupEmail, FILTER_VALIDATE_EMAIL)) {
                notice('Enter the account email address.', true);
            } elseif (strlen($password)<8 || strlen($password)>72 || str_contains($password, chr(0))) {
                notice('Choose a password between 8 and 72 bytes.', true);
            } elseif ($password !== ($_POST['confirm'] ?? '')) {
                notice('Passwords must match.', true);
            } else {
                $verified = verifyAuthCode('reset', $lookupEmail, $submittedOtp);
                if (!$verified || empty($verified['user_id'])) {
                    notice('Invalid or expired 6-digit recovery code.', true);
                } else {
                    query(
                        'UPDATE users SET password=?, email_verified_at=COALESCE(email_verified_at, NOW()), auth_version=auth_version+1 WHERE id=?',
                        [password_hash($password, PASSWORD_DEFAULT), (int)$verified['user_id']]
                    );
                    unset($_SESSION['reset_email']);
                    notice('Password updated. You can sign in now.');
                    redirect('login.php');
                }
            }
        }
    } else {
        $user = query(
            'SELECT id,password,role,auth_version,google_sub FROM users WHERE username=? OR email=?',
            [$username, mb_strtolower($username)]
        )->fetch();
        if ($user && $user['password'] === null && $user['google_sub']) {
            notice('This account signs in with Google. Choose Continue with Google above or reset your password.', true);
        } elseif ($user && $user['password'] !== null && strlen($password)<=72 && !str_contains($password, chr(0)) && password_verify($password,$user['password'])) {
            signInUser((int)$user['id'], (int)$user['auth_version'], $user['role']);
            redirect($user['role']==='admin' ? 'dashboard.php' : $returnTo);
        } else {
            notice('Username or password is incorrect.', true);
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($heading) ?> · Portfolio</title>
    <style><?php readfile(dirname(__DIR__).'/assets/transitions.css') ?></style>
    <?= favicon() ?>
    <link rel="stylesheet" href="../assets/fonts.css">
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="auth.css">
</head>
<body class="auth">
    <div class="view" aria-hidden="true">
        <img class="city" src="../assets/bg-mayon-city.jpg" alt="">
        <canvas></canvas>
        <img class="subject" src="../assets/subject.png" alt="">
    </div>
    <a href="<?= e($returnTo) ?>" class="brand"><?= mark() ?> Portfolio</a>
    <main>
        <div class="formbox">
            <div class="ornament" aria-hidden="true">✦</div>
            <h1><?= e($heading) ?></h1>
            <p class="intro"><?= $intro ?></p>
            <?php flash() ?>
            <?php if ($verify): ?>
                <form method="post">
                    <?= token() ?>
                    <label>6-digit verification code
                        <input class="otp-input" name="code" inputmode="numeric" pattern="\d{6}" maxlength="6" autocomplete="one-time-code" required placeholder="000000" autofocus>
                    </label>
                    <button class="btn primary" name="action" value="verify">Verify &amp; create account <span aria-hidden="true">→</span></button>
                </form>
                <form method="post" class="inline-form">
                    <?= token() ?>
                    <button type="submit" class="code-option" name="action" value="resend">Resend 6-digit code</button>
                </form>
                <p class="switch"><a href="login.php?mode=register">Change email or details</a></p>
            <?php else: ?>
                <?php if (!$reset): ?>
                    <a class="google-btn" href="google_login.php">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#EA4335" d="M12 10.2v3.9h5.5c-.24 1.25-.96 2.31-2.04 3.02l3.3 2.56c1.92-1.77 3.04-4.38 3.04-7.48 0-.72-.06-1.41-.19-2.08H12Z"/><path fill="#4285F4" d="M23.5 12.2c0-.8-.07-1.56-.2-2.3H12v4.36h6.47c-.28 1.48-1.12 2.74-2.38 3.58l3.7 2.87c2.16-1.99 3.71-4.92 3.71-8.51Z" opacity="0"/><path fill="#FBBC05" d="M5.3 14.3a6.9 6.9 0 0 1 0-4.6L1.9 7.04a11.8 11.8 0 0 0 0 9.92l3.4-2.66Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.91l-3.7-2.87c-1.07.72-2.44 1.15-4.24 1.15-3.26 0-6.02-2.2-7-5.16L1.6 16.87C3.58 20.8 7.5 24 12 24Z"/><path fill="#4285F4" d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.43-3.43C17.95 1.19 15.24 0 12 0 7.5 0 3.58 3.2 1.6 7.13l3.7 2.66c.98-2.96 3.74-5.04 6.7-5.04Z"/><path fill="#4285F4" d="M23.5 12.2c0-.72-.07-1.4-.19-2.08H12v4.32h6.46c-.29 1.49-1.13 2.74-2.38 3.58l3.7 2.87C21.95 18.88 23.5 15.84 23.5 12.2Z"/></svg>
                        <span><?= $register ? 'Sign up with Google' : 'Continue with Google' ?></span>
                    </a>
                    <div class="oauth-sep"><span>or</span></div>
                <?php endif ?>

                <form method="post">
                    <?= token() ?>
                    <?php if ($reset && !$resetConfirm): ?>
                        <label>Email or username
                            <span class="field">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                <input name="identifier" value="<?= e($identifier) ?>" placeholder="you@example.com or username" maxlength="255" required autocomplete="username">
                            </span>
                        </label>
                        <button class="btn primary">Send 6-digit code <span aria-hidden="true">→</span></button>
                    <?php else: ?>
                        <?php if ($register): ?>
                            <label>Email address
                                <span class="field">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                    <input type="email" name="email" value="<?= e($emailInput) ?>" placeholder="you@example.com" maxlength="255" required autocomplete="email">
                                </span>
                            </label>
                        <?php endif ?>

                        <?php if ($reset && $resetConfirm): ?>
                            <?php if ($resetEmail === ''): ?>
                                <label>Email address
                                    <span class="field">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                        <input type="email" name="email" value="<?= e($emailInput) ?>" placeholder="you@example.com" maxlength="255" required autocomplete="email">
                                    </span>
                                </label>
                            <?php endif ?>
                            <label>6-digit recovery code
                                <input class="otp-input" name="code" inputmode="numeric" pattern="\d{6}" maxlength="6" autocomplete="one-time-code" required placeholder="000000" autofocus>
                            </label>
                        <?php else: ?>
                            <label><?= (!$register && !$reset) ? 'Username or email' : 'Username' ?>
                                <span class="field">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 7 0 0 1 16 0"/></svg>
                                    <input name="username" value="<?= e($username) ?>" placeholder="<?= (!$register && !$reset) ? 'Username or email' : 'Enter your username' ?>" maxlength="255" required autocomplete="username" <?= $register?'minlength="3"':'' ?>>
                                </span>
                            </label>
                        <?php endif ?>

                        <div>
                            <div class="password-row">
                                <label for="password"><?= ($reset && $resetConfirm)?'New password':'Password' ?></label>
                                <?php if (!$newPassword && !$reset): ?><a href="login.php?mode=reset">Forgot password?</a><?php endif ?>
                            </div>
                            <div class="field">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg>
                                <input type="password" id="password" name="password" required maxlength="72" autocomplete="<?= $newPassword?'new-password':'current-password' ?>" <?= $newPassword?'minlength="8" placeholder="At least 8 characters"':'placeholder="Enter your password"' ?>>
                                <button type="button" data-show aria-label="Show password" aria-pressed="false" aria-controls="password">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12Q12-3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="strike" d="M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>

                        <?php if ($newPassword): ?>
                            <label>Confirm password<input type="password" name="confirm" autocomplete="new-password" required minlength="8" maxlength="72" placeholder="Repeat your password"></label>
                        <?php endif ?>

                        <button class="btn primary"><?= $reset?'Update password':($register?'Send 6-digit verification code':'Sign in') ?> <span aria-hidden="true">→</span></button>
                    <?php endif ?>
                </form>

                <?php if ($reset && $resetConfirm && $resetEmail !== ''): ?>
                    <form method="post" class="inline-form">
                        <?= token() ?>
                        <button type="submit" class="code-option" name="action" value="resend">Resend 6-digit code</button>
                    </form>
                <?php endif ?>

                <?php if ($reset && $resetConfirm): ?>
                    <p class="switch"><a href="login.php?mode=reset">Try another account</a></p>
                <?php endif ?>

                <?php if (!$newPassword && !$reset): ?>
                    <p class="switch">New here? <a href="login.php?mode=register">Create account</a></p>
                <?php else: ?>
                    <p class="switch"><a href="login.php">Back to sign in</a></p>
                <?php endif ?>
            <?php endif ?>
            <a class="guest" href="<?= e($returnTo) ?>">Continue as guest <span aria-hidden="true">↗</span></a>
        </div>
    </main>
    <script src="../assets/scene.js"></script>
    <script src="admin.js"></script>
</body>
</html>
