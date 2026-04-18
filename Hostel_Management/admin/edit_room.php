<?php
include('../includes/db_config.php');
if (!isset($_GET['id'])) {
    header("Location: manage_rooms.php");
    exit();
}
$room_id = $_GET['id'];

// 1. Fetch Current Data
$sql = "SELECT * FROM rooms WHERE id = '$room_id'";
$result = $conn->query($sql);
$room = $result->fetch_assoc();
if (!$room) {
    die("Room not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room <?php echo $room['room_number']; ?> - <?php echo $SITE_NAME; ?></title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary:
                <?php echo $PRIMARY_COLOR; ?>
            ;
            --secondary:
                <?php echo $SECONDARY_COLOR; ?>
            ;
            --primary-dark: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --background: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text-main);
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .content-wrapper {
            width: 100%;
            max-width: 700px;
        }

        /* Header & Nav */
        .back-nav {
            margin-bottom: 24px;
            width: 100%;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: var(--primary);
        }

        /* Form Card */
        .card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .card-header {
            margin-bottom: 32px;
            border-bottom: 1.5px solid #f1f5f9;
            padding-bottom: 20px;
        }

        .card-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header h2 i {
            color: var(--primary);
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
            transition: all 0.2s;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            font-family: inherit;
            font-size: 15px;
            color: var(--text-main);
            transition: all 0.2s;
            box-sizing: border-box;
            background: #fcfcfc;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .form-control:focus+i {
            color: var(--primary);
        }

        .capacity-info {
            background: rgba(245, 158, 11, 0.05);
            border: 1px solid rgba(245, 158, 11, 0.1);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .capacity-info p {
            margin: 0;
            font-size: 13px;
            color: var(--warning);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
        }

        /* Danger Zone */
        .danger-zone {
            background: white;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.02);
        }

        .danger-zone h3 {
            color: var(--danger);
            margin-top: 0;
            font-size: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .danger-zone p {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .btn-delete {
            background: transparent;
            color: var(--danger);
            border: 1.5px solid var(--danger);
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }
    </style>
</head>

<body>

    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="content-wrapper">
            <!-- Navigation -->
            <div class="back-nav">
                <a href="room_details.php?id=<?php echo $room_id; ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Cancel & Go Back
                </a>
            </div>

            <!-- Edit Form Card -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas <?php echo $ICON_ROOMS; ?>"></i> Edit Room <?php echo $room['room_number']; ?>
                    </h2>
                </div>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Room Number</label>
                        <div class="input-wrapper">
                            <input type="text" name="room_no" value="<?php echo $room['room_number']; ?>" required
                                class="form-control">
                            <i class="fas fa-hashtag"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Monthly Rent (₹)</label>
                        <div class="input-wrapper">
                            <input type="number" name="price" value="<?php echo $room['price']; ?>" required
                                class="form-control">
                            <i class="fas fa-indian-rupee-sign"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Total Capacity</label>
                        <div class="capacity-info">
                            <p><i class="fas fa-exclamation-triangle"></i> Note: You can only increase capacity here.
                            </p>
                        </div>
                        <div class="input-wrapper">
                            <input type="number" name="capacity" value="<?php echo $room['capacity']; ?>"
                                min="<?php echo $room['capacity']; ?>" required class="form-control">
                            <i class="fas <?php echo $ICON_ROOMS; ?>"></i>
                        </div>
                    </div>

                    <button type="submit" name="update" class="btn-submit">
                        <i class="fas fa-save"></i>
                        <span>Save Changes</span>
                    </button>
                </form>
            </div>

            <!-- Danger Zone -->
            <div class="danger-zone">
                <h3><i class="fas fa-shield-alt"></i> Danger Zone</h3>
                <p>Deleting this room will permanently remove it and all its associated beds. This action cannot be
                    undone.</p>

                <form method="POST"
                    onsubmit="return confirm('ARE YOU SURE? \n\nThis will permanently delete Room <?php echo $room['room_number']; ?> and all its beds.\n\n(Action cannot be undone)');">
                    <button type="submit" name="delete_room" class="btn-delete">
                        <i class="fas fa-trash-alt"></i>
                        Delete Room Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php
    // UPDATE LOGIC
    if (isset($_POST['update'])) {
        $new_no = $conn->real_escape_string($_POST['room_no']);
        $new_price = $conn->real_escape_string($_POST['price']);
        $new_capacity = (int) $_POST['capacity'];
        $old_capacity = (int) $room['capacity'];

        $conn->query("UPDATE rooms SET room_number = '$new_no', price = '$new_price', capacity = '$new_capacity' WHERE id = '$room_id'");

        if ($new_capacity > $old_capacity) {
            $beds_to_add = $new_capacity - $old_capacity;
            $start_label = $old_capacity + 1;
            for ($i = 0; $i < $beds_to_add; $i++) {
                $current_num = $start_label + $i;
                $bed_label = "Bed " . $current_num;
                $conn->query("INSERT INTO beds (room_id, bed_label, is_occupied) VALUES ('$room_id', '$bed_label', 0)");
            }
        }
        echo "<script>window.location.href='room_details.php?id=$room_id';</script>";
    }

    // DELETE LOGIC
    if (isset($_POST['delete_room'])) {
        // 1. Safety Check: Are there active residents?
        $check = $conn->query("SELECT residents.id FROM residents 
                               JOIN beds ON residents.bed_id = beds.id 
                               WHERE beds.room_id = '$room_id' AND residents.status = 'Active'");

        if ($check->num_rows > 0) {
            echo "<script>alert('❌ CANNOT DELETE: There are still active residents in this room. Please check them out or move them first.');</script>";
        } else {
            // 2. Safe to delete
            $conn->query("DELETE FROM beds WHERE room_id = '$room_id'");
            $conn->query("DELETE FROM rooms WHERE id = '$room_id'");

            echo "<script>
                    alert('Room Deleted Successfully.');
                    window.location.href='manage_rooms.php';
                  </script>";
        }
    }
    ?>
</body>

</html>