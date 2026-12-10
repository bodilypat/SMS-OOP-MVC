<?php

/**
 * Logger helper functions for logging messages and errors.
 */

function logMessage(string $message): void
{
    error_log(sprintf('[%s] %s', date('Y-m-d H:i:s'), $message));
}

function logError(string $error, ?Throwable $exception = null): void
{
    $details = sprintf('[%s] [ERROR] %s', date('Y-m-d H:i:s'), $error);

    if ($exception !== null) {
        $details .= sprintf(
            "\nException: %s: %s\nFile: %s:%d\nTrace:\n%s",
            get_class($exception),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            $exception->getTraceAsString()
        );
    }

    error_log($details);
}


