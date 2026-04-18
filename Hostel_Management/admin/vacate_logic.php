<?php
include('../includes/db_config.php');

if (isset($_POST['vacate'])) {
    $res_id = $_POST['resident_id'];
    $bed_id = $_POST['bed_id'];

    // 1. Fetch current price and details before vacating
    $res_info = $conn->query("SELECT rooms.price 
                             FROM residents 
                             LEFT JOIN beds ON residents.bed_id = beds.id 
                             LEFT JOIN rooms ON beds.room_id = rooms.id 
                             WHERE residents.id = '$res_id'")->fetch_assoc();
    $last_price = $res_info['price'] ?? 0;
    $exit_date = date('Y-m-d');

    // 2. Mark bed as vacant
    $conn->query("UPDATE beds SET is_occupied = 0 WHERE id = '$bed_id'");

    // 3. Mark resident as Checked-out, save exit date and last known price
    $conn->query("UPDATE residents SET 
                  status = 'Checked-out', 
                  bed_id = NULL, 
                  exit_date = '$exit_date', 
                  last_price = '$last_price' 
                  WHERE id = '$res_id'");

    header("Location: manage_residents.php?status=Checked-out");
}
?>