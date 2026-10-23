<?php

namespace OnlinePayments\ExampleApp\Presentation\Extensions;

use OnlinePayments\Sdk\Domain\APIError;
use OnlinePayments\Sdk\ReferenceException;
use OnlinePayments\Sdk\ResponseException;
use Throwable;

final class ExceptionExtension
{
    public static function composeErrorMessage(?APIError $e): string
    {
        if ($e === null) {
            return 'Internal platform error.';
        }

        if (!empty($e->id)) {
            return $e->id;
        }

        if (!empty($e->message)) {
            return $e->message;
        }

        return sprintf('%s (%s)', $e->category ?? 'UNKNOWN', $e->errorCode ?? 'UNKNOWN');
    }

    public static function extractFirstApiError(Throwable $ex): ?APIError
    {
        if (method_exists($ex, 'getResponse')) {
            try {
                $response = $ex->getResponse();
                if ($response !== null && method_exists($response, 'getErrors')) {
                    $errors = $response->getErrors();
                    if (!empty($errors) && is_array($errors)) {
                        return $errors[0];
                    }
                }
            } catch (Throwable) {
                return null;
            }
        }

        if (method_exists($ex, 'getErrors')) {
            try {
                $errors = $ex->getErrors();
                if (!empty($errors) && is_array($errors)) {
                    return $errors[0];
                }
            } catch (Throwable) {
                return null;
            }
        }

        return null;
    }

    public static function extractApiErrorContext(Throwable $ex): array
    {
        if (!$ex instanceof ResponseException || ($ex->getErrors() === [] && empty($ex->getErrorId()))) {
            return [];
        }

        return [
            'httpStatusCode' => $ex->getHttpStatusCode(),
            'errorId' => $ex->getErrorId(),
            'errors' => array_map(
                fn(APIError $error) => array_filter([
                    'errorCode' => $error->errorCode,
                    'id' => $error->id,
                    'category' => $error->category,
                    'propertyName' => $error->propertyName,
                    'message' => $error->message,
                ], fn($value) => $value !== null),
                $ex->getErrors()
            ),
        ];
    }

    public static function extractMessageFromReferenceException(ReferenceException $ex): ?string
    {
        if (method_exists($ex, 'getResponse')) {
            try {
                $response = $ex->getResponse();
                if ($response !== null && method_exists($response, 'getErrors')) {
                    $errors = $response->getErrors();
                    if (!empty($errors) && is_array($errors)) {
                        $first = $errors[0];
                        if (is_object($first)) {
                            if (!empty($first->message)) {
                                return $first->message;
                            }

                            if (!empty($first->id)) {
                                return $first->id;
                            }
                        }
                    }
                }
            } catch (Throwable) {
                return null;
            }
        }

        return $ex->getMessage() ?: null;
    }
}
