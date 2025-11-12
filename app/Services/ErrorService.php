<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\Response;

/**
 * ErrorService
 *
 * Centralized HTTP error definitions for consistent error handling.
 *
 * Usage Example:
 *   $error = ErrorService::get('AUTH_INVALID_CREDENTIALS');
 *   return response()->json(['message' => $error['message']], $error['status']);
 */
class ErrorService
{
    /**
     * List of all application-level error definitions.
     */
    private static array $errors = [

        // 🔒 Authentication Errors
        'AUTH_INVALID_CREDENTIALS' => [
            'status' => Response::HTTP_UNAUTHORIZED, // 401
            'message' => 'Invalid email or password.',
            'description' => 'Triggered when login credentials do not match any user.',
        ],
        'AUTH_UNAUTHORIZED_ACCESS' => [
            'status' => Response::HTTP_FORBIDDEN, // 403
            'message' => 'You are not authorized to access this resource.',
            'description' => 'User attempted to access a route without proper permissions.',
        ],

        // 🧍 User Errors
        'USER_NOT_FOUND' => [
            'status' => Response::HTTP_NOT_FOUND, // 404
            'message' => 'User not found.',
            'description' => 'Requested user record does not exist in the database.',
        ],
        'USER_ALREADY_EXISTS' => [
            'status' => Response::HTTP_CONFLICT, // 409
            'message' => 'A user with this email already exists.',
            'description' => 'Occurs during registration when duplicate email is detected.',
        ],

        // ⚙️ Validation Errors
        'VALIDATION_FAILED' => [
            'status' => Response::HTTP_UNPROCESSABLE_ENTITY, // 422
            'message' => 'Validation failed for the submitted data.',
            'description' => 'Triggered when form or API validation fails.',
        ],

        // 💾 Database / Server Errors
        'DB_CONNECTION_ERROR' => [
            'status' => Response::HTTP_INTERNAL_SERVER_ERROR, // 500
            'message' => 'Database connection error.',
            'description' => 'Occurs when database is unreachable or misconfigured.',
        ],
        'SERVER_INTERNAL_ERROR' => [
            'status' => Response::HTTP_INTERNAL_SERVER_ERROR, // 500
            'message' => 'An unexpected server error occurred.',
            'description' => 'Fallback error for unhandled exceptions.',
        ],
    ];

    /**
     * Get a specific error definition by key.
     */
    public static function get(string $key): array
    {
        return self::$errors[$key] ?? [
            'status' => Response::HTTP_INTERNAL_SERVER_ERROR,
            'message' => 'Unknown error.',
            'description' => 'Undefined error key or missing entry in ErrorService.',
        ];
    }

    /**
     * Quick helper: return just the message.
     */
    public static function message(string $key): string
    {
        return self::$errors[$key]['message'] ?? 'Unknown error.';
    }

    /**
     * Quick helper: return just the status code.
     */
    public static function status(string $key): int
    {
        return self::$errors[$key]['status'] ?? Response::HTTP_INTERNAL_SERVER_ERROR;
    }
}
