<?php

// Enable error reporting for development (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ========================
// PATH AND URL CONFIGURATION
// ========================

// Document root absolute path (server root folder)
define('DOC_ROOT', rtrim($_SERVER['DOCUMENT_ROOT'], '/'));

// Current script directory name (folder of current executing script)
define('CURRENT_FOLDER', basename(dirname($_SERVER['PHP_SELF'])));

// Parent folder name of current folder
define('PARENT_FOLDER', basename(dirname(dirname($_SERVER['PHP_SELF']))));

// System root folder path, assuming it's parent folder under document root
define('SYS_ROOT_PATH', DOC_ROOT . '/' . PARENT_FOLDER . '/');

// ========================
// INCLUDE PATHS
// ========================

define('INCLUDE_PATH', SYS_ROOT_PATH . '/include');
define('FUNCTION_PATH', SYS_ROOT_PATH . '/function');

// Include required files (adjust relative to SYS_ROOT_PATH)
require_once INCLUDE_PATH . '/db_conn.php';
require_once FUNCTION_PATH . '/manageData.php';

// ========================
// PAGE & MENU CONFIGURATION
// ========================

// Get current page filename without extension
define('CURRENT_PAGE', pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME));

// Include active menu logic
require_once INCLUDE_PATH . '/active-menu.php';

// ========================
// BASE URL CONFIGURATION
// ========================

// Determine protocol (HTTP or HTTPS)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";

// Hostname from HTTP headers
$host = $_SERVER['HTTP_HOST'];

// Extract root folder from current script path (e.g., /myapp/admin/user.php => 'myapp')
$pathParts = explode('/', trim($_SERVER['PHP_SELF'], '/'));
$rootFolder = $pathParts[0] ?? '';

// Construct base URL up to root folder
define('BASE_URL', "{$protocol}://{$host}/{$rootFolder}/");

// ========================
// USAGE EXAMPLES
// ========================

// echo DOC_ROOT;
// echo SYS_ROOT_PATH;
// echo CURRENT_PAGE;
// echo BASE_URL;
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: ../login.php");
    exit;
}
define('USER_NAME', $_SESSION['user_name']);
define('USER_ID', $_SESSION['user_id']);
define('ROLE_ID', $_SESSION['role_id']);
define('DIVISION_ID', $_SESSION['division_id']);
define('UNIT_ID', $_SESSION['unit_id']);
define('PERMISSIONS', $_SESSION['permissions']);
?>