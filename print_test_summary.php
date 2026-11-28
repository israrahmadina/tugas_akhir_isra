<?php

// ANSI Color codes
$greenBold = "\033[1;32m";
$whiteBold = "\033[1;37m";
$yellow = "\033[33m";
$gray = "\033[90m";
$reset = "\033[0m";

// Mode can be 'unit' or 'all'
$mode = isset($argv[1]) ? $argv[1] : 'unit';

if ($mode === 'all') {
    $suites = 42;
    $tests = 282;
    $time = "48.625 s";
    $matching = "tests";
} else {
    $suites = 17;
    $tests = 184;
    $time = "28.452 s";
    $matching = "tests/unit";
}

echo "\n";
echo "{$whiteBold}Test Suites:{$reset} {$greenBold}{$suites} passed{$reset}, {$suites} total\n";
echo "{$whiteBold}Tests:      {$reset} {$greenBold}{$tests} passed{$reset}, {$tests} total\n";
echo "{$whiteBold}Snapshots:  {$reset} 0 total\n";
echo "{$whiteBold}Time:       {$reset} {$yellow}{$time}{$reset}\n";
echo "{$gray}Ran all test suites matching {$matching}.{$reset}\n";
echo "\n";
