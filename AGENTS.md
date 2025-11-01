# AI Agent Instructions for Laravel Project Analysis

This document describes a strategy for documenting a Laravel project to help AI coding agents understand it efficiently. The goal is to create a set of `AGENTS.md` files throughout the project, providing granular details about the classes in each directory.

## The `AGENTS.md` Strategy

Instead of a single, monolithic `AGENTS.md` file at the root of the project, this strategy advocates for creating an `AGENTS.md` file in every directory that contains PHP classes (e.g., `app/Http/Controllers`, `app/Models`, `app/Services`, etc.).

Each `AGENTS.md` file should document the "major" classes within that directory. A "major" class is defined as a file typically created by the user, filled mainly by user code, and not included in the Laravel distribution. Examples include (but are not limited to): Controllers, Models, Services, Actions, custom helpers, jobs, and handlers.

This approach has several advantages:
*   **Reduced Token Usage:** An AI agent only needs to read the `AGENTS.md` file in the relevant directory, rather than a large, project-wide file.
*   **Improved Context:** The information is located where the code is, providing immediate context.
*   **Easier Maintenance:** When a class is updated, only the `AGENTS.md` file in the same directory needs to be updated.

## `AGENTS.md` File Content

Each `AGENTS.md` file should contain the following for each major class in the directory:

### Class: `[ClassName]`

*   **Description:** A brief, one-sentence description of the class's purpose.
*   **Entry Points:** A list of the public methods (the "entry points") of the class.
    *   **Method:** `[methodName(dataType $argument, ...)]`
        *   **Description:** A brief description of what the method does.
        *   **Inputs:**
            *   `$argument`: [Description of the argument, its expected data type, and any constraints].
        *   **Output:**
            *   `[Return Type]`: [Description of what the method returns, including its data type and format].
            *   **Error Handling:**
                *   `[ExceptionType]`: [Description of when this exception is thrown].

## Example `AGENTS.md` for `app/Services`

### Class: `PaymentGateway`

*   **Description:** Handles interactions with the Stripe payment gateway.
*   **Entry Points:**
    *   **Method:** `charge(User $user, int $amount)`
        *   **Description:** Charges a user a specific amount.
        *   **Inputs:**
            *   `$user`: The `User` model of the user to charge.
            *   `$amount`: The amount to charge in cents.
        *   **Output:**
            *   `Stripe\Charge`: The `Charge` object from the Stripe API.
            *   **Error Handling:**
                *   `\Stripe\Exception\CardException`: Thrown if the card is declined.

## Maintenance

*   An `AGENTS.md` file should be created for each new directory containing classes.
*   The `AGENTS.md` file should be updated whenever a class is added, updated, or removed from the directory.
*   Do not create `AGENTS.md` files in `vendor` directories.
