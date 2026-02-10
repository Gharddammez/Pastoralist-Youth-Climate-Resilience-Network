<?php
function handleError($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno] $errstr in $errfile on line $errline");
    return true; // Don't execute PHP internal error handler
}

function handleException($exception) {
    error_log("Uncaught exception: " . $exception->getMessage());
    http_response_code(500);
    if (file_exists(__DIR__ . '/../500.php')) {
        include __DIR__ . '/../500.php';
    } else {
        echo "An error occurred. Please try again later.";
    }
    exit();
}

function handleShutdown() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        error_log("Fatal error: [{$error['type']}] {$error['message']} in {$error['file']} on line {$error['line']}");
        http_response_code(500);
        if (file_exists(__DIR__ . '/../500.php')) {
            include __DIR__ . '/../500.php';
        }
        exit();
    }
}

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');

// Set handlers
set_error_handler('handleError');
set_exception_handler('handleException');
register_shutdown_function('handleShutdown');
