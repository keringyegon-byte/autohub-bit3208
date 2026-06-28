<?php
/**
 * Database Connection Test Page
 * Visit this page in your browser to confirm PHP can talk to MySQL.
 * Example URL: http://localhost/MediCare/Week1/db_test.php
 */

include("includes/connection.php");

if ($conn) {
    echo "<h2 style='color:green;'>Connected Successfully to hospitaldb!</h2>";
    echo "<p>MySQL server info: " . mysqli_get_server_info($conn) . "</p>";
} else {
    echo "<h2 style='color:red;'>Connection Failed</h2>";
}
?>
