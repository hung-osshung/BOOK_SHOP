<?php
/**
 * Framework chạy Unit Test thuần PHP (không cần cài Composer/PHPUnit).
 * Tương thích PHP 8.0+ trên Windows XAMPP / Linux / macOS.
 */

class AssertionFailedException extends RuntimeException {}
class TestSkippedException extends RuntimeException {}

abstract class TestCase {
    private int $assertions = 0;

    protected function setUp(): void {}
    protected function tearDown(): void {}

    public function getAssertionCount(): int {
        return $this->assertions;
    }

    public function resetAssertionCount(): void {
        $this->assertions = 0;
    }

    public function runSetUp(): void {
        $this->setUp();
    }

    public function runTearDown(): void {
        $this->tearDown();
    }

    protected function markTestSkipped(string $reason = 'Bỏ qua test'): void {
        throw new TestSkippedException($reason);
    }

    protected function fail(string $message = 'Test thất bại'): void {
        throw new AssertionFailedException($message);
    }

    protected function assertTrue($condition, string $message = ''): void {
        $this->assertions++;
        if ($condition !== true) {
            throw new AssertionFailedException(
                $message !== '' ? $message : 'Mong đợi TRUE nhưng nhận được ' . $this->export($condition)
            );
        }
    }

    protected function assertFalse($condition, string $message = ''): void {
        $this->assertions++;
        if ($condition !== false) {
            throw new AssertionFailedException(
                $message !== '' ? $message : 'Mong đợi FALSE nhưng nhận được ' . $this->export($condition)
            );
        }
    }

    protected function assertNull($value, string $message = ''): void {
        $this->assertions++;
        if ($value !== null) {
            throw new AssertionFailedException(
                $message !== '' ? $message : 'Mong đợi NULL nhưng nhận được ' . $this->export($value)
            );
        }
    }

    protected function assertNotNull($value, string $message = ''): void {
        $this->assertions++;
        if ($value === null) {
            throw new AssertionFailedException(
                $message !== '' ? $message : 'Mong đợi khác NULL nhưng nhận được NULL'
            );
        }
    }

    protected function assertEquals($expected, $actual, string $message = ''): void {
        $this->assertions++;
        if ($expected != $actual) {
            throw new AssertionFailedException(
                $message !== ''
                    ? $message
                    : "Mong đợi: {$this->export($expected)} | Thực tế: {$this->export($actual)}"
            );
        }
    }

    protected function assertSame($expected, $actual, string $message = ''): void {
        $this->assertions++;
        if ($expected !== $actual) {
            throw new AssertionFailedException(
                $message !== ''
                    ? $message
                    : "Mong đợi (===): {$this->export($expected)} | Thực tế: {$this->export($actual)}"
            );
        }
    }

    protected function assertCount(int $expectedCount, $countable, string $message = ''): void {
        $this->assertions++;
        $actualCount = count($countable);
        if ($expectedCount !== $actualCount) {
            throw new AssertionFailedException(
                $message !== ''
                    ? $message
                    : "Mong đợi số phần tử: {$expectedCount} | Thực tế: {$actualCount}"
            );
        }
    }

    protected function assertArrayHasKey($key, array $array, string $message = ''): void {
        $this->assertions++;
        if (!array_key_exists($key, $array)) {
            throw new AssertionFailedException(
                $message !== '' ? $message : "Không tìm thấy key '{$key}' trong mảng"
            );
        }
    }

    protected function assertStringContains(string $needle, string $haystack, string $message = ''): void {
        $this->assertions++;
        if (!str_contains($haystack, $needle)) {
            throw new AssertionFailedException(
                $message !== ''
                    ? $message
                    : "Chuỗi thực tế không chứa '{$needle}'.\nThực tế: {$haystack}"
            );
        }
    }

    protected function assertStringNotContains(string $needle, string $haystack, string $message = ''): void {
        $this->assertions++;
        if (str_contains($haystack, $needle)) {
            throw new AssertionFailedException(
                $message !== ''
                    ? $message
                    : "Chuỗi thực tế không được chứa '{$needle}'.\nThực tế: {$haystack}"
            );
        }
    }

    protected function assertIsBool($value, string $message = ''): void {
        $this->assertions++;
        if (!is_bool($value)) {
            throw new AssertionFailedException(
                $message !== '' ? $message : 'Mong đợi kiểu bool nhưng nhận được ' . gettype($value)
            );
        }
    }

    protected function assertGreaterThan($expected, $actual, string $message = ''): void {
        $this->assertions++;
        if (!($actual > $expected)) {
            throw new AssertionFailedException(
                $message !== ''
                    ? $message
                    : "Mong đợi {$this->export($actual)} > {$this->export($expected)}"
            );
        }
    }

    private function export($value): string {
        if (is_bool($value)) return $value ? 'true' : 'false';
        if ($value === null) return 'null';
        if (is_string($value)) return "'" . $value . "'";
        if (is_array($value)) return json_encode($value, JSON_UNESCAPED_UNICODE);
        return (string)$value;
    }
}
