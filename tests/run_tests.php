<?php
/**
 * Điểm chạy chính cho bộ Unit Test BOOK_SHOP.
 * Cách chạy (trong thư mục gốc dự án BOOK_SHOP):
 *   php tests/run_tests.php
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$testFiles = glob(__DIR__ . '/*Test.php');
sort($testFiles);

$totalTests      = 0;
$passedTests     = 0;
$failedTests     = 0;
$skippedTests    = 0;
$totalAssertions = 0;
$failures        = [];

$startTime = microtime(true);

echo "==============================================\n";
echo "   BOOK_SHOP BACKEND UNIT TEST SUITE\n";
echo "==============================================\n\n";

foreach ($testFiles as $file) {
    require_once $file;
    $className = basename($file, '.php');
    if (!class_exists($className) || !is_subclass_of($className, TestCase::class)) {
        continue;
    }

    echo "▶ {$className}\n";
    $reflection = new ReflectionClass($className);
    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);

    foreach ($methods as $method) {
        $name = $method->getName();
        if (!str_starts_with($name, 'test')) {
            continue;
        }

        $totalTests++;
        /** @var TestCase $instance */
        $instance = $reflection->newInstance();
        $instance->resetAssertionCount();

        try {
            $instance->runSetUp();
            $method->invoke($instance);
            $instance->runTearDown();

            $passedTests++;
            $totalAssertions += $instance->getAssertionCount();
            echo "  [PASS] {$name} ({$instance->getAssertionCount()} checks)\n";
        } catch (TestSkippedException $e) {
            $skippedTests++;
            echo "  [SKIP] {$name} — {$e->getMessage()}\n";
        } catch (Throwable $e) {
            $failedTests++;
            $totalAssertions += $instance->getAssertionCount();
            $failures[] = [
                'class'   => $className,
                'method'  => $name,
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ];
            echo "  [FAIL] {$name} — {$e->getMessage()}\n";
        }
    }
    echo "\n";
}

$elapsed = number_format((microtime(true) - $startTime) * 1000, 1);

echo "----------------------------------------------\n";
echo "Tổng kết: {$totalTests} tests | {$passedTests} PASS | {$failedTests} FAIL | {$skippedTests} SKIP\n";
echo "Tổng kiểm tra (assertions): {$totalAssertions} | Thời gian: {$elapsed} ms\n";
echo "----------------------------------------------\n";

if (!empty($failures)) {
    echo "\nChi tiết lỗi:\n";
    foreach ($failures as $i => $f) {
        $num = $i + 1;
        echo "  {$num}) {$f['class']}::{$f['method']}\n";
        echo "     {$f['message']}\n";
        echo "     Tại: {$f['file']}:{$f['line']}\n";
    }
    exit(1);
}

echo "\nTất cả test đều PASS!\n";
exit(0);
