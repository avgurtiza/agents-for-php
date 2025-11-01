<?php

declare(strict_types=1);

// Test script for multi-line PHPDoc documentation

require_once __DIR__ . '/test_multiline.php';

// Define test root directory
define('TEST_ROOT', __DIR__);

// Include the generate script
require_once __DIR__ . '/../generate_agents_md.php';

// Run the scan
scanDirectory(TEST_ROOT, [__DIR__ . '/../vendor']);

// Output the generated AGENTS.md content
if (file_exists(__DIR__ . '/AGENTS.md')) {
    echo "Generated AGENTS.md for multi-line test:\n";
    echo file_get_contents(__DIR__ . '/AGENTS.md');
} else {
    echo "No AGENTS.md file was generated.\n";
}