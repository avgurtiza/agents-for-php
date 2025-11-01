<?php

declare(strict_types=1);

/**
 * A test class for multi-line PHPDoc documentation.
 *
 * This class demonstrates how the script handles
 * multi-line descriptions in PHPDoc comments.
 * It should properly extract the summary and
 * handle complex documentation structures.
 */
class MultiLineTestClass
{
    /**
     * Constructor with multi-line documentation.
     *
     * This constructor accepts multiple parameters
     * and demonstrates how multi-line descriptions
     * are handled by the documentation generator.
     *
     * @param string $name The name parameter that spans
     *                     multiple lines in the documentation
     * @param int $value A numeric value with constraints
     */
    public function __construct(string $name, int $value)
    {
        // Implementation
    }

    /**
     * A method with extensive multi-line documentation.
     *
     * This method performs a complex operation that requires
     * detailed explanation. The description spans multiple
     * lines and includes various aspects of the method's
     * behavior, including edge cases and usage patterns.
     *
     * The method validates input data, processes it according
     * to business rules, and returns a formatted result.
     * It handles various error conditions gracefully.
     *
     * @param array $data An array of data items that will be
     *                    processed. Each item should contain
     *                    the required fields for processing.
     * @param bool $validate Whether to perform validation on
     *                       the input data before processing.
     *                       Defaults to true for safety.
     * @return array The processed result containing the
     *               transformed data and any metadata about
     *               the processing operation.
     * @throws InvalidArgumentException When the input data
     *                                  is malformed or missing
     *                                  required fields.
     * @throws RuntimeException When an unexpected error occurs
     *                          during processing that cannot
     *                          be recovered from.
     */
    public function processComplexData(array $data, bool $validate = true): array
    {
        // Implementation would go here
        return [];
    }
}