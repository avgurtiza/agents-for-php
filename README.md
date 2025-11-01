# AGENTS.md Generator for Laravel Projects

A PHP script that automatically generates `AGENTS.md` documentation files for Laravel projects to help AI coding agents understand the codebase efficiently.

## Overview

This tool implements the AGENTS.md strategy for Laravel project documentation as defined in the root `AGENTS.md` file. Instead of maintaining a single monolithic documentation file, it creates granular `AGENTS.md` files in each directory containing PHP classes, providing AI agents with contextual information about the classes they need to work with.

The root `AGENTS.md` file contains the complete specification and strategy for AI agent documentation in Laravel projects. This generator automates the creation of the directory-specific documentation files described in that specification.

## Features

- **Automatic Documentation Generation**: Scans PHP files and generates structured documentation
- **PHPDoc Integration**: Uses the `phpdocumentor/reflection-docblock` library for accurate parsing
- **Multi-line Support**: Properly handles complex, multi-line PHPDoc comments
- **Laravel-Optimized**: Designed specifically for Laravel project structures
- **User-Defined Classes Only**: Focuses on classes created by developers, excluding framework code

## Installation

1. Ensure you have PHP 8.0+ and Composer installed
2. Clone or download this repository
3. Run `composer install` to install dependencies

## Usage

### Basic Usage

Place the `generate_agents_md.php` script in your Laravel project's root directory and run:

```bash
php generate_agents_md.php
```

### Integration with Laravel Projects

1. Copy `generate_agents_md.php` to your Laravel project root
2. Ensure `composer dump-autoload` has been run
3. Execute the script: `php generate_agents_md.php`
4. AGENTS.md files will be created in directories containing user-defined classes

### Generated Documentation Structure

Each `AGENTS.md` file contains:

- **Class Description**: Brief summary from PHPDoc
- **Dependencies**: Constructor parameters with types
- **Entry Points**: Public methods with:
  - Method signatures
  - Parameter descriptions
  - Return type information
  - Exception handling details

## Example Output

```
### Class: `PaymentGateway`

*   **Description:** Handles interactions with the Stripe payment gateway.
*   **Dependencies:**
    *   `StripeClient`
*   **Entry Points:**
    *   **Method:** `charge(User $user, int $amount)`
        *   **Description:** Charges a user a specific amount.
        *   **Inputs:**
            *   `$user`: The User model of the user to charge.
            *   `$amount`: The amount to charge in cents.
        *   **Output:**
            *   `Stripe\Charge`: The Charge object from the Stripe API.
            *   **Error Handling:**
                *   `\Stripe\Exception\CardException`: Thrown if the card is declined.
```

## Testing

The project includes test scripts to verify functionality:

```bash
# Run basic functionality test
php tests/test_generate.php

# Run multi-line documentation test
php tests/test_multiline_generate.php
```

## Configuration

The script can be configured by modifying the following variables in `generate_agents_md.php`:

- `$rootDirectory`: The directory to scan (defaults to `app/`)
- `$excludedDirectories`: Array of directories to exclude from scanning

## Requirements

- PHP 8.0 or higher
- Composer
- `phpdocumentor/reflection-docblock` library

## Contributing

1. Fork the repository
2. Create a feature branch
3. Add tests for new functionality
4. Ensure all tests pass
5. Submit a pull request

## License

This project is open source. Please see the license file for details.

## Strategy Benefits

- **Reduced Token Usage**: AI agents only read relevant documentation
- **Improved Context**: Documentation is co-located with code
- **Easier Maintenance**: Changes only affect relevant directories
- **Scalable**: Works well with large Laravel applications