<?php

declare(strict_types=1);

/**
 * A test class for generating AGENTS.md documentation.
 *
 * This class demonstrates various PHPDoc features that the script should parse.
 */
class TestClass
{
    private string $name;

    /**
     * Constructor for TestClass.
     *
     * @param string $name The name of the test instance.
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * Processes a user request.
     *
     * This method handles user input and returns a response.
     *
     * @param User $user The user making the request.
     * @param int $amount The amount to process.
     * @param bool $isActive Whether the user is active.
     * @return string The response message.
     * @throws InvalidArgumentException When the amount is negative.
     * @throws RuntimeException When processing fails.
     */
    public function processRequest(User $user, int $amount, bool $isActive = true): string
    {
        if ($amount < 0) {
            throw new InvalidArgumentException('Amount cannot be negative');
        }

        return "Processed request for {$user->getName()} with amount {$amount}";
    }

    /**
     * Calculates the total.
     *
     * @param array<int, float> $items List of item prices.
     * @return float The total amount.
     */
    public function calculateTotal(array $items): float
    {
        return array_sum($items);
    }

    /**
     * Gets the class name.
     *
     * @return string The name of this class.
     */
    public function getClassName(): string
    {
        return self::class;
    }
}

/**
 * A simple User class for testing.
 */
class User
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }
}