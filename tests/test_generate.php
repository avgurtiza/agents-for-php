<?php

declare(strict_types=1);

// Simple test script to run the generate_agents_md.php script on test classes

require_once __DIR__ . '/test_class.php';

// Temporarily override the root directory for testing
define('TEST_ROOT', __DIR__);

// Include the generate script
require_once __DIR__ . '/../generate_agents_md.php';

// Run the scan on the current directory
scanDirectory($rootDirectory, [__DIR__ . '/vendor']);

// Output the generated AGENTS.md content
if (file_exists(__DIR__ . '/AGENTS.md')) {
    echo "Generated AGENTS.md:\n";
    echo file_get_contents(__DIR__ . '/AGENTS.md');
} else {
    echo "No AGENTS.md file was generated.\n";
}