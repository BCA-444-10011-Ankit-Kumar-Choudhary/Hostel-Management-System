<?php
include('../includes/db_config.php');
if (!isset($_GET['id'])) {
    header("Location: manage_rooms.php");
    exit();
}
$room_id = $_GET['id'];

// Fetch Room Info
$room_sql = "SELECT * FROM rooms WHERE id = '$room_id'";
$room = $conn->query($room_sql)->fetch_assoc();

// Handle Status Toggle (Maintenance vs Active)
if (isset($_POST['toggle_status'])) {
    $new_status = ($room['status'] == 'Active') ? 'Maintenance' : 'Active';
    $conn->query("UPDATE rooms SET status = '$new_status' WHERE id = '$room_id'");
    header("Location: room_details.php?id=$room_id"); // Refresh
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room <?php echo $room['room_number']; ?> Details - <?php echo $SITE_NAME; ?></title>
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
        }

        /* Header & Nav */
        .back-nav {
            margin-bottom: 24px;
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

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .room-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .room-title h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .type-badge {
            background: #e2e8f0;
            color: var(--text-muted);
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            border: none;
        }

        .btn-edit {
            background: white;
            color: var(--text-main);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        }

        .btn-edit:hover {
            background: #f8fafc;
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-status {
            color: white;
        }

        .btn-status.active {
            background: var(--danger);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        .btn-status.maintenance {
            background: var(--success);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .btn-status:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.02);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-details span {
            display: block;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            margin-top: 4px;
        }

        /* Table Styling */
        .card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        .card-header {
            padding: 24px 30px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 16px 30px;
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 18px 30px;
            border-bottom: 1px solid #f8fafc;
            font-size: 14px;
            font-weight: 500;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .bed-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            color: var(--primary);
        }

        .hostel-id-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .hostel-id-link:hover {
            text-decoration: underline;
        }

        .vacant-text {
            color: var(--success);
            font-style: italic;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pill.active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-pill.maintenance {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
    </style>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <!-- Navigation -->
        <div class="back-nav">
            <a href="manage_rooms.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Back to Manage Rooms
            </a>
        </div>

        <!-- Header -->
        <div class="page-header">
            <div class="room-title">
                <h1>Room <?php echo $room['room_number']; ?></h1>
                <span class="type-badge"><?php echo $room['type']; ?></span>
            </div>

            <div class="actions">
                <a href="edit_room.php?id=<?php echo $room_id; ?>" class="btn btn-edit">
                    <i class="fas fa-edit"></i> Edit Details
                </a>

                <form method="POST" style="margin: 0;">
                    <button type="submit" name="toggle_status"
                        class="btn btn-status <?php echo ($room['status'] == 'Active') ? 'active' : 'maintenance'; ?>">
                        <i
                            class="fas <?php echo ($room['status'] == 'Active') ? 'fa-tools' : 'fa-check-circle'; ?>"></i>
                        <?php echo ($room['status'] == 'Active') ? 'Put on Maintenance' : 'Set as Active'; ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="stat-details">
                    <span class="stat-label">System Status</span>
                    <span class="status-pill <?php echo ($room['status'] == 'Active') ? 'active' : 'maintenance'; ?>">
                        <i class="fas <?php echo ($room['status'] == 'Active') ? 'fa-circle' : 'fa-clock'; ?>"
                            style="font-size: 8px;"></i>
                        <?php echo $room['status']; ?>
                    </span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
                    <i class="fas <?php echo $ICON_RENT; ?>"></i>
                </div>
                <div class="stat-details">
                    <span class="stat-label">Rent per Bed</span>
                    <span class="stat-value">₹<?php echo number_format($room['price']); ?></span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
                    <i class="fas <?php echo $ICON_ROOMS; ?>"></i>
                </div>
                <div class="stat-details">
                    <span class="stat-label">Total Capacity</span>
                    <span class="stat-value"><?php echo $room['capacity']; ?> Beds</span>
                </div>
            </div>
        </div>

        <!-- Residents Card -->
        <div class="card">
            <div class="card-header">
                <h3>Occupancy Details</h3>
                <i class="fas <?php echo $ICON_ROOMS; ?>" style="color: var(--text-muted); opacity: 0.5;"></i>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Bed Location</th>
                            <th>Hostel ID</th>
                            <th>Resident Name</th>
                            <th>Contact Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_residents = "SELECT beds.bed_label, residents.id as res_db_id, residents.name, residents.hostel_id, residents.phone 
                                          FROM beds 
                                          LEFT JOIN residents ON beds.id = residents.bed_id AND residents.status='Active'
                                          WHERE beds.room_id = '$room_id' 
                                          ORDER BY beds.bed_label ASC";

                        $res_query = $conn->query($sql_residents);

                        while ($row = $res_query->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><div class='bed-badge'><i class='fas fa-cube'></i> " . $row['bed_label'] . "</div></td>";

                            if ($row['name']) {
                                echo "<td><a href='resident_details.php?id=" . $row['res_db_id'] . "' class='hostel-id-link'>" . $row['hostel_id'] . "</a></td>";
                                echo "<td>" . $row['name'] . "</td>";
                                echo "<td><i class='fas fa-phone' style='font-size: 11px; margin-right: 8px; opacity: 0.5;'></i> " . $row['phone'] . "</td>";
                            } else {
                                echo "<td colspan='3'><div class='vacant-text'><i class='fas fa-leaf'></i> Vacant & Available</div></td>";
                            }
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>