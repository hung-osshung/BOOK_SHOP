<?php
function mail_da_cau_hinh() {
    $c = require __DIR__ . '/mail_config.php';
    return $c['user'] !== '' && $c['pass'] !== '';
}

// Gửi email qua SMTP của Gmail (SSL, cổng 465)
function gui_mail($den, $tieu_de, $noi_dung) {
    $c = require __DIR__ . '/mail_config.php';
    $fp = @stream_socket_client('ssl://smtp.gmail.com:465', $errno, $errstr, 15);
    if (!$fp) {
        error_log("SMTP: $errstr");
        return false;
    }
    stream_set_timeout($fp, 15);

    $lenh = function ($gui, $ma) use ($fp) {
        if ($gui !== null) fwrite($fp, $gui . "\r\n");
        do {
            $dong = fgets($fp, 515);
        } while ($dong !== false && isset($dong[3]) && $dong[3] === '-');
        return $dong !== false && str_starts_with($dong, $ma);
    };

    $thu = "From: BOOK SHOP <{$c['user']}>\r\n"
        . "To: <$den>\r\n"
        . 'Subject: =?UTF-8?B?' . base64_encode($tieu_de) . "?=\r\n"
        . "MIME-Version: 1.0\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($noi_dung));

    $ok = $lenh(null, '220')
        && $lenh('EHLO localhost', '250')
        && $lenh('AUTH LOGIN', '334')
        && $lenh(base64_encode($c['user']), '334')
        && $lenh(base64_encode($c['pass']), '235')
        && $lenh("MAIL FROM:<{$c['user']}>", '250')
        && $lenh("RCPT TO:<$den>", '250')
        && $lenh('DATA', '354')
        && $lenh($thu . "\r\n.", '250');

    fwrite($fp, "QUIT\r\n");
    fclose($fp);
    return $ok;
}
