<?php

declare(strict_types=1);

// A script to automatically generate AGENTS.md files for a project.
// To run this script, make sure it is placed in the root directory of your Laravel project
// and that the project's autoloader is active (e.g., by running `composer dump-autoload`).
// Also, ensure phpdocumentor/reflection-docblock is installed: composer require phpdocumentor/reflection-docblock

require_once __DIR__ . '/vendor/autoload.php';

use phpDocumentor\Reflection\DocBlockFactory;

// Configuration
$rootDirectory = defined('TEST_ROOT') ? TEST_ROOT : (__DIR__ . '/app');
$excludedDirectories = [
    __DIR__ . '/vendor',
];

/**
 * Recursively scans a directory for PHP files and generates AGENTS.md files.
 *
 * @param string $dir The directory to scan.
 * @param array $excluded The directories to exclude.
 */
function scanDirectory(string $dir, array $excluded): void
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    $classesByDirectory = [];

    foreach ($iterator as $file) {
        if ($file->isDir()) {
            foreach ($excluded as $excludedDir) {
                if (str_starts_with($file->getRealPath(), $excludedDir)) {
                    continue 2;
                }
            }
            continue;
        }

        if ($file->getExtension() === 'php') {
            $className = getFullyQualifiedClassName($file->getRealPath());
            if ($className) {
                $directory = dirname($file->getRealPath());
                $classesByDirectory[$directory][] = $className;
            }
        }
    }

    foreach ($classesByDirectory as $directory => $classes) {
        generateAgentsMd($directory, $classes);
    }
}

/**
 * Gets the fully qualified class name from a file.
 * This is a simplified parser and may not work for all cases.
 *
 * @param string $filePath The path to the PHP file.
 * @return string|null The fully qualified class name, or null if not found.
 */
function getFullyQualifiedClassName(string $filePath): ?string
{
    $content = file_get_contents($filePath);
    $namespace = '';
    if (preg_match('/^namespace\s+([^;]+);/m', $content, $matches)) {
        $namespace = $matches[1];
    }

    if (preg_match('/^class\s+([^\s]+)/m', $content, $matches)) {
        return $namespace . '\\' . $matches[1];
    }

    return null;
}

/**
 * Generates an AGENTS.md file for a given directory and set of classes.
 *
 * @param string $directory The directory to create the file in.
 * @param array $classes The list of classes in that directory.
 */
function generateAgentsMd(string $directory, array $classes): void
{
    $markdown = "";
    $docBlockFactory = DocBlockFactory::createInstance();

    foreach ($classes as $className) {
        try {
            $reflection = new ReflectionClass($className);

            if (!$reflection->isUserDefined()) {
                continue;
            }

            $markdown .= "### Class: `{$reflection->getShortName()}`\n\n";
            $docComment = $reflection->getDocComment();
            if ($docComment) {
                $docBlock = $docBlockFactory->create($docComment);
                $description = $docBlock->getSummary();
                if ($description) {
                    $markdown .= "*   **Description:** {$description}\n";
                }
            }

            $constructor = $reflection->getConstructor();
            if ($constructor && $constructor->getNumberOfParameters() > 0) {
                $markdown .= "*   **Dependencies:**\n";
                foreach ($constructor->getParameters() as $param) {
                    $paramType = $param->getType();
                    if ($paramType) {
                        $markdown .= "    *   `" . formatType($paramType) . "`\n";
                    }
                }
            }

            $markdown .= "*   **Entry Points:**\n";

            $publicMethods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);

            foreach ($publicMethods as $method) {
                if ($method->class !== $reflection->getName() || $method->isConstructor()) {
                    continue;
                }
                $methodName = $method->getName();
                $parameters = [];
                foreach ($method->getParameters() as $param) {
                    $paramType = $param->getType();
                    $parameters[] = ($paramType ? formatType($paramType) . ' ' : '') . '$' . $param->getName();
                }
                $markdown .= "    *   **Method:** `{$methodName}(" . implode(', ', $parameters) . ")`\n";

                $methodDoc = $method->getDocComment();
                if ($methodDoc) {
                    $docBlock = $docBlockFactory->create($methodDoc);
                    $description = $docBlock->getSummary();
                    if ($description) {
                        $markdown .= "        *   **Description:** {$description}\n";
                    }

                    $paramTags = $docBlock->getTagsByName('param');
                    if (!empty($paramTags)) {
                        $markdown .= "        *   **Inputs:**\n";
                        foreach ($paramTags as $paramTag) {
                            $paramName = $paramTag->getVariableName();
                            $paramType = $paramTag->getType();
                            $paramDesc = $paramTag->getDescription();
                            $markdown .= "            *   `$$paramName`: {$paramType} {$paramDesc}\n";
                        }
                    }

                    $returnType = $method->getReturnType();
                    $returnTypeStr = $returnType ? formatType($returnType) : 'void';
                    $returnTags = $docBlock->getTagsByName('return');
                    $returnDesc = !empty($returnTags) ? $returnTags[0]->getDescription() : 'No return description.';
                    $markdown .= "        *   **Output:**\n";
                    $markdown .= "            *   `{$returnTypeStr}`: {$returnDesc}\n";

                    $throwsTags = $docBlock->getTagsByName('throws');
                    if (!empty($throwsTags)) {
                        $markdown .= "            *   **Error Handling:**\n";
                        foreach ($throwsTags as $throwsTag) {
                            $exception = $throwsTag->getType();
                            $desc = $throwsTag->getDescription();
                            $markdown .= "                *   `{$exception}`: {$desc}\n";
                        }
                    }
                }
            }
        } catch (Exception $e) {
            // Skip classes that cannot be reflected
            continue;
        }
    }

    if (!empty($markdown)) {
        file_put_contents($directory . '/AGENTS.md', $markdown);
    }
}

/**
 * Formats a ReflectionType to a string.
 *
 * @param ReflectionType|null $type The type to format.
 * @return string The formatted type string.
 */
function formatType(?ReflectionType $type): string
{
    if (!$type) {
        return 'mixed';
    }

    if ($type instanceof ReflectionNamedType) {
        return $type->getName();
    }

    if ($type instanceof ReflectionUnionType) {
        $types = array_map(fn($t) => $t->getName(), $type->getTypes());
        return implode('|', $types);
    }

    if ($type instanceof ReflectionIntersectionType) {
        $types = array_map(fn($t) => $t->getName(), $type->getTypes());
        return implode('&', $types);
    }

    return 'mixed';
}

/**
 * Parses the summary from a doc comment.
 *
 * @param string $docComment The doc comment.
 * @return string The summary.
 */
function getDocCommentSummary(string $docComment): string
{
    $lines = explode("\n", $docComment);
    foreach ($lines as $line) {
        $line = trim($line, " \t*/");
        if (!empty($line)) {
            return $line;
        }
    }
    return 'No description available.';
}

/**
 * Parses @param tags from a doc comment.
 *
 * @param string $docComment The doc comment.
 * @return array Associative array of param name to description.
 */
function parseParams(string $docComment): array
{
    $params = [];
    preg_match_all('/@param\s+([^\s]+)\s+\$([^\s]+)\s+(.+)/', $docComment, $matches, PREG_SET_ORDER);
    foreach ($matches as $match) {
        $type = $match[1];
        $name = $match[2];
        $desc = $match[3];
        $params[$name] = "$type $desc";
    }
    return $params;
}

/**
 * Parses @return tag from a doc comment.
 *
 * @param string $docComment The doc comment.
 * @return string The return description.
 */
function parseReturn(string $docComment): string
{
    if (preg_match('/@return\s+(.+)/', $docComment, $match)) {
        return $match[1];
    }
    return 'No return description.';
}

/**
 * Parses @throws tags from a doc comment.
 *
 * @param string $docComment The doc comment.
 * @return array Associative array of exception to description.
 */
function parseThrows(string $docComment): array
{
    $throws = [];
    preg_match_all('/@throws\s+([^\s]+)\s+(.+)/', $docComment, $matches, PREG_SET_ORDER);
    foreach ($matches as $match) {
        $exception = $match[1];
        $desc = $match[2];
        $throws[$exception] = $desc;
    }
    return $throws;
}


// Run the script
scanDirectory($rootDirectory, $excludedDirectories);