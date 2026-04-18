<?php
include('../includes/db_config.php');

if(isset($_POST['room_id'])) {
    $room_id = $conn->real_escape_string($_POST['room_id']);
    $query = "SELECT id, bed_label FROM beds WHERE room_id = '$room_id' AND is_occupied = 0";
    $result = $conn->query($query);

    if($result->num_rows > 0) {
        echo '<option value="">-- Select Bed --</option>';
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['id'].'">'.$row['bed_label'].'</option>';
        }
    } else {
        echo '<option value="">No beds available in this room</option>';
    }
}
?>
