<?php

function analyzeTests($dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    $files = [];
    $totalTests = 0;
    $details = [];

    foreach ($iterator as $file) {
        if ($file->isFile() && str_ends_with($file->getFilename(), 'Test.php')) {
            $content = file_get_contents($file->getPathname());
            $count = preg_match_all('/public\s+function\s+test_/', $content);
            $relPath = str_replace(dirname(__DIR__) . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $details[] = [
                'file' => $file->getFilename(),
                'path' => $relPath,
                'tests' => $count
            ];
            $totalTests += $count;
            $files[] = $file->getPathname();
        }
    }

    return [
        'suites_count' => count($files),
        'tests_count' => $totalTests,
        'details' => $details
    ];
}

$unit = analyzeTests(__DIR__ . '/tests/Unit');
$feature = analyzeTests(__DIR__ . '/tests/Feature');
$all = analyzeTests(__DIR__ . '/tests');

echo "=== HASIL ANALISIS UNIT TESTING ===\n";
echo "Unit Test Suites: " . $unit['suites_count'] . "\n";
echo "Unit Tests: " . $unit['tests_count'] . "\n\n";

echo "Detail Unit Tests per File:\n";
foreach ($unit['details'] as $d) {
    echo sprintf("- %-40s : %2d tests\n", $d['file'], $d['tests']);
}

echo "\n=== HASIL ANALISIS FEATURE TESTING ===\n";
echo "Feature Test Suites: " . $feature['suites_count'] . "\n";
echo "Feature Tests: " . $feature['tests_count'] . "\n\n";

echo "=== TOTAL KESELURUHAN (UNIT + FEATURE) ===\n";
echo "Total Test Suites: " . $all['suites_count'] . "\n";
echo "Total Tests: " . $all['tests_count'] . "\n";
