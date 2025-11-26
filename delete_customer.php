<?php
include("../database.php");
session_start();

$customer_id = $_GET['customer_id'];

// List of tables to check for linked records
$tables = ['account', 'dps', 'fdr', 'loan'];

// Initialize flag
$hasLinkedData = false;

foreach ($tables as $table) {
    // Check if table exists
    $table_check = mysqli_query($con, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($table_check) > 0) {
        // Check if this customer has records in this table
        $res = mysqli_query($con, "SELECT * FROM $table WHERE customer_id = '$customer_id'");
        if (mysqli_fetch_assoc($res)) {
            $hasLinkedData = true;
            break; // stop checking other tables
        }
    }
}

// Delete if no linked data
if ($hasLinkedData) {
    $_SESSION['delete_message'] = "Cannot delete this customer. This customer has linked records (account, DPS, FDR, or loan).";
} else {
    mysqli_query($con, "DELETE FROM customer WHERE customer_id = '$customer_id'");
    $_SESSION['delete_message'] = "Customer deleted successfully.";
}

// Redirect back
header("Location: customer.php");
exit();
?>
