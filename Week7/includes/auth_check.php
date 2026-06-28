<?php
/**
 * MediCare Clinic Management System
 * Week 7 - Authorization Helper
 *
 * Included at the TOP of every page that should only be reached by
 * a logged-in user (and in some cases, a specific role). It must
 * run before any HTML is sent to the browser, because
 * header("Location: ...") redirects fail once output has started.
 *
 * USAGE (from a page in the Week7 root, e.g. admin_dashboard.php):
 *   require_once("includes/auth_check.php");
 *   require_role(['admin']);
 *
 * USAGE (from a page inside a subfolder, e.g. patients/edit_patient.php):
 *   $basePath = "../";
 *   require_once("../includes/auth_check.php");
 *   require_role(['admin', 'receptionist'], $basePath);
 */

session_start();
require_once __DIR__ . "/auth_redirect_helper.php";

// Pages inside a subfolder should set $basePath = "../"; BEFORE
// including this file. Root-level pages don't need to set anything.
if (!isset($basePath)) {
    $basePath = "";
}

/**
 * Step 1: Confirm someone is logged in at all.
 */
if (!isset($_SESSION['user_id'])) {
    header("Location: " . $basePath . "login.php");
    exit;
}

/**
 * Step 2: Optional role check, called AFTER including this file.
 * Redirects to the user's own dashboard instead of showing an
 * error, so we don't reveal the existence of pages they can't use.
 */
function require_role($allowedRoles, $basePath = "") {
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        header("Location: " . $basePath . dashboard_filename_for($_SESSION['role']));
        exit;
    }
}
?>
