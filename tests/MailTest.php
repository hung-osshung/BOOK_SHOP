<?php
/**
 * Kiểm thử cấu hình mail trong backend/core/mail.php
 * (Không gửi SMTP thật khi chạy unit test.)
 */

class MailTest extends TestCase {
    public function test_mail_functions_exist(): void {
        $this->assertTrue(function_exists('mail_da_cau_hinh'));
        $this->assertTrue(function_exists('gui_mail'));
    }

    public function test_mail_da_cau_hinh_matches_config(): void {
        $cfg = require dirname(__DIR__) . '/backend/core/mail_config.php';
        $expected = ($cfg['user'] !== '' && $cfg['pass'] !== '');

        $actual = mail_da_cau_hinh();
        $this->assertIsBool($actual);
        $this->assertSame($expected, $actual);
    }

    public function test_mail_config_has_required_keys(): void {
        $cfg = require dirname(__DIR__) . '/backend/core/mail_config.php';
        $this->assertArrayHasKey('user', $cfg);
        $this->assertArrayHasKey('pass', $cfg);
    }

    public function test_google_config_has_required_keys(): void {
        $cfg = require dirname(__DIR__) . '/backend/core/google_config.php';
        $this->assertArrayHasKey('client_id', $cfg);
        $this->assertArrayHasKey('client_secret', $cfg);
        $this->assertArrayHasKey('redirect_uri', $cfg);
    }
}
