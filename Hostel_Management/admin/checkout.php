<?php 
include('../includes/db_config.php');

if(isset($_GET['id']) && isset($_GET['bed_id'])) {
    $resident_id = $_GET['id'];
    $bed_id = $_GET['bed_id'];

    // 1. Update Resident Status to 'Checked-out'
    $sql_resident = "UPDATE residents SET status = 'Checked-out' WHERE id = '$resident_id'";
    
    // 2. Set the Bed back to Available (0)
    $sql_bed = "UPDATE beds SET is_occupied = 0 WHERE id = '$bed_id'";

    if($conn->query($sql_resident) === TRUE && $conn->query($sql_bed) === TRUE) {
        // Success: Redirect back to Dashboard
        header("Location: dashboard.php?msg=checkout_success");
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    header("Location: dashboard.php");
}
?>
