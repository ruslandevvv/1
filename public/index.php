<?php

declare(strict_types = 1);

use App\Application\User\UserManagementService;
use App\Application\User\UserRegistrationService;
use App\Shared\DI\Container;
use App\Domain\User\Exceptions\ValidationException;
use App\Domain\User\Exceptions\UserAlreadyExistsException;
use App\Infrastructure\Persistence\Exceptions\DatabaseException;
use App\Domain\User\Exceptions\UserNofFoundException as UserNotFoundException;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/bootstrap_env.php';

$container = new Container();

($di = require __DIR__ . '/../config/di.php')($container);

// Register
try {
    $registrationService = $container->get(UserRegistrationService::class);

    $user = $registrationService->register(
        'John Doe',
        'john.doe@example.com',
        'password123'
    );

    echo "User registered successfully with ID: " . $user->getId() . PHP_EOL;

} catch (ValidationException $e) {
    echo "Validation errors: " . implode(', ', $e->getMessages()) . PHP_EOL;
} catch (UserAlreadyExistsException $e) {
    echo "Registration failed: " . $e->getMessage() . PHP_EOL;
} catch (DatabaseException $e) {
    echo "Database error: " . $e->getMessage() . PHP_EOL;
} catch (\Throwable $e) {
    echo "Unexpected error: " . $e->getMessage() . PHP_EOL;
}

// Delete
try {
    $managementService = $container->get(UserManagementService::class);
    $managementService->deleteUserByEmail('john.doe@example.com');

    echo "User deleted successfully" . PHP_EOL;

} catch (UserNotFoundException $e) {
    echo "Delete failed: " . $e->getMessage() . PHP_EOL;
} catch (DatabaseException $e) {
    echo "Database error: " . $e->getMessage() . PHP_EOL;
}