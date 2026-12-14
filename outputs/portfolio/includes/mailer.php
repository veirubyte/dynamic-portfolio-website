<?php
declare(strict_types=1);

function mailConfigured(): bool {
    return appConfig('smtp_user') !== '' && appConfig('smtp_pass') !== '';
}

function smtpReadResponse($socket): array {
    $lines = [];
    while (($line = fgets($socket, 515)) !== false) {
        $lines[] = rtrim($line, "\r\n");
        if (strlen($line) < 4 || $line[3] !== '-') break;
    }
    if (!$lines) throw new RuntimeException('SMTP connection closed unexpectedly.');
    $code = (int)substr($lines[count($lines) - 1], 0, 3);
    return [$code, implode("\n", $lines)];
}

function smtpExpect($socket, array $allowed, ?string $command = null): string {
    if ($command !== null) {
        fwrite($socket, $command."\r\n");
    }
    [$code, $text] = smtpReadResponse($socket);
    if (!in_array($code, $allowed, true)) {
        throw new RuntimeException('SMTP error '.$code.': '.$text);
    }
    return $text;
}

function smtpEncodeHeader(string $value): string {
    if (!preg_match('/[^\x20-\x7E]/', $value)) return $value;
    return '=?UTF-8?B?'.base64_encode($value).'?=';
}

function sendMail(string $toEmail, string $toName, string $subject, string $textBody, string $htmlBody, array $overrides = []): void {
    $user = $overrides['smtp_user'] ?? appConfig('smtp_user');
    $pass = $overrides['smtp_pass'] ?? appConfig('smtp_pass');
    $host = $overrides['smtp_host'] ?? appConfig('smtp_host', 'smtp.gmail.com');
    $port = (int)($overrides['smtp_port'] ?? (appConfig('smtp_port') ?: '587'));
    $fromName = $overrides['smtp_from_name'] ?? appConfig('smtp_from_name', 'Jake Roi Eloreta · Portfolio');
    $skipTls = !empty($overrides['plain']);

    if ($user === '' || $pass === '') {
        throw new RuntimeException('Email delivery is not configured on this server yet.');
    }
    $cleanTo = str_replace(["\r", "\n"], '', trim($toEmail));
    $cleanUser = str_replace(["\r", "\n"], '', trim($user));
    $cleanName = str_replace(["\r", "\n"], '', trim($toName));

    $context = stream_context_create([
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'allow_self_signed' => false],
    ]);
    $scheme = $port === 465 && !$skipTls ? 'ssl://' : 'tcp://';
    $socket = @stream_socket_client($scheme.$host.':'.$port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        throw new RuntimeException("Could not connect to SMTP server ($errstr).");
    }
    stream_set_timeout($socket, 15);

    try {
        smtpExpect($socket, [220]);
        $ehloHost = preg_replace('/[^a-zA-Z0-9.-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost') ?: 'localhost';
        smtpExpect($socket, [250], 'EHLO '.$ehloHost);
        if ($port !== 465 && !$skipTls) {
            smtpExpect($socket, [220], 'STARTTLS');
            $crypto = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            if (!@stream_socket_enable_crypto($socket, true, $crypto)) {
                throw new RuntimeException('Unable to start TLS encryption with Gmail SMTP.');
            }
            smtpExpect($socket, [250], 'EHLO '.$ehloHost);
        }
        smtpExpect($socket, [334], 'AUTH LOGIN');
        smtpExpect($socket, [334], base64_encode($cleanUser));
        smtpExpect($socket, [235], base64_encode(str_replace(' ', '', $pass)));

        smtpExpect($socket, [250], 'MAIL FROM:<'.$cleanUser.'>');
        smtpExpect($socket, [250, 251], 'RCPT TO:<'.$cleanTo.'>');
        smtpExpect($socket, [354], 'DATA');

        $boundary = 'b1_'.bin2hex(random_bytes(12));
        $fromHeader = smtpEncodeHeader($fromName).' <'.$cleanUser.'>';
        $toHeader = $cleanName !== '' ? smtpEncodeHeader($cleanName).' <'.$cleanTo.'>' : '<'.$cleanTo.'>';
        $headers = [
            'Date: '.date(DATE_RFC2822),
            'From: '.$fromHeader,
            'To: '.$toHeader,
            'Subject: '.smtpEncodeHeader($subject),
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="'.$boundary.'"',
            'X-Mailer: MayonPortfolio/1.0',
        ];
        $mime = implode("\r\n", $headers)."\r\n\r\n"
            ."--$boundary\r\n"
            ."Content-Type: text/plain; charset=UTF-8\r\n"
            ."Content-Transfer-Encoding: base64\r\n\r\n"
            .chunk_split(base64_encode($textBody), 76, "\r\n")
            ."--$boundary\r\n"
            ."Content-Type: text/html; charset=UTF-8\r\n"
            ."Content-Transfer-Encoding: base64\r\n\r\n"
            .chunk_split(base64_encode($htmlBody), 76, "\r\n")
            ."--$boundary--\r\n.";

        $mime = preg_replace('/^\.(?!\r?$)/m', '..', $mime);
        fwrite($socket, $mime."\r\n");
        smtpExpect($socket, [250]);
        fwrite($socket, "QUIT\r\n");
    } finally {
        fclose($socket);
    }
}

function sendAuthOtpEmail(string $toEmail, string $toName, string $code, string $purpose): void {
    $isReset = $purpose === 'reset';
    $subject = $isReset
        ? 'Your 6-digit password reset code · Portfolio'
        : 'Verify your email with this 6-digit code · Portfolio';
    $headline = $isReset ? 'Reset your password' : 'Confirm your account';
    $copy = $isReset
        ? 'Use this one-time 6-digit recovery code to set a new password. It expires in 15 minutes.'
        : 'Enter this 6-digit verification code to finish creating your portfolio account. It expires in 15 minutes.';
    $greeting = $toName !== '' ? 'Hi '.$toName.',' : 'Hello,';

    $textBody = "$greeting\n\n$copy\n\nCode: $code\n\nIf you did not request this, you can safely ignore this message.\n";
    $htmlBody = '<!doctype html><html><body style="margin:0;padding:32px 16px;background:#090f18;font-family:Inter,Segoe UI,Arial,sans-serif;color:#f4f0e9">'
        .'<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:480px;margin:0 auto;background:#111b29;border:1px solid #2b3b52;border-radius:16px">'
        .'<tr><td style="padding:32px">'
        .'<p style="margin:0 0 10px;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#e7cda4">Portfolio · Verification</p>'
        .'<h1 style="margin:0 0 14px;font-family:Georgia,serif;font-weight:400;font-size:28px;color:#f4f0e9">'.htmlspecialchars($headline, ENT_QUOTES, 'UTF-8').'</h1>'
        .'<p style="margin:0 0 22px;font-size:14px;line-height:1.6;color:#b2bed0">'.htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8').'<br><br>'.htmlspecialchars($copy, ENT_QUOTES, 'UTF-8').'</p>'
        .'<div style="margin:0 0 22px;padding:18px;background:#090f18;border:1px dashed #e7cda4;border-radius:12px;text-align:center;font-family:Consolas,monospace;font-size:32px;letter-spacing:8px;font-weight:700;color:#e7cda4">'.htmlspecialchars($code, ENT_QUOTES, 'UTF-8').'</div>'
        .'<p style="margin:0;font-size:12px;line-height:1.5;color:#899bb4">If you didn\'t request this code, no action is needed.</p>'
        .'</td></tr></table></body></html>';

    sendMail($toEmail, $toName, $subject, $textBody, $htmlBody);
}
