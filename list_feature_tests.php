<?php

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/tests/Feature'));
$results = [];
foreach ($iterator as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), 'Test.php')) {
        $content = file_get_contents($file->getPathname());
        preg_match_all('/public\s+function\s+(test_\w+)\s*\(\)/', $content, $matches);
        $rel = str_replace(__DIR__ . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'Feature' . DIRECTORY_SEPARATOR, '', $file->getPathname());
        $results[$rel] = $matches[1];
    }
}

ksort($results);

foreach ($results as $file => $tests) {
    echo "### " . $file . " (" . count($tests) . " tests)\n";
    foreach ($tests as $t) {
        echo "- " . $t . "\n";
    }
    echo "\n";
}
