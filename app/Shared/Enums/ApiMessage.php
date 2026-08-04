<?php

declare(strict_types=1);

namespace App\Shared\Enums;

/**
 * Standard, reusable API response messages.
 *
 * These are generic defaults every module can fall back on so endpoints
 * don't each invent their own wording for the same outcome. A module is
 * always free to pass its own message string instead — this enum exists
 * to remove the need to, not to forbid it.
 */
enum ApiMessage: string
{
    case Success = 'Request completed successfully.';
    case Created = 'Resource created successfully.';
    case Updated = 'Resource updated successfully.';
    case Deleted = 'Resource deleted successfully.';
    case NotFound = 'The requested resource was not found.';
    case Unauthorized = 'You are not authorized to perform this action.';
    case Forbidden = 'You do not have permission to access this resource.';
    case ValidationFailed = 'The given data was invalid.';
    case TooManyRequests = 'Too many requests. Please try again later.';
    case ServerError = 'An unexpected error occurred.';
}
