<?php include('../includes/db_config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms - <?php echo $SITE_NAME; ?></title>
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

        /* Header & Search */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .search-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            display: flex;
            background: white;
            padding: 5px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
            width: 350px;
        }

        .btn-clear {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--danger);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 10px;
            background: rgba(239, 68, 68, 0.05);
            border: 1px solid rgba(239, 68, 68, 0.1);
            transition: all 0.2s;
        }

        .btn-clear:hover {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        .search-box input {
            flex: 1;
            border: none;
            padding: 10px 15px;
            font-size: 14px;
            outline: none;
            font-family: inherit;
        }

        .search-box button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .search-box button:hover {
            background: #2563eb;
        }

        /* Room Grid */
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }

        .room-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border-color: var(--primary);
        }

        .room-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .room-number {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-main);
        }

        .room-type {
            font-size: 11px;
            background: #f1f5f9;
            color: var(--text-muted);
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-badge {
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-maintenance {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .room-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Simple Circle FAB - Forced Centering */
        .fab {
            position: fixed;
            bottom: 40px;
            right: 40px;
            height: 60px;
            width: 60px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            z-index: 1000;
            transition: transform 0.2s, background 0.2s;
            padding: 0 !important;
            margin: 0 !important;
            box-sizing: border-box;
        }

        .fab i {
            font-size: 24px;
            line-height: 1;
            margin: 0 !important;
            padding: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fab:hover {
            background: #2563eb;
            transform: scale(1.05);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 0;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.2;
        }
    </style>
</head>

<body>

    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h2>Manage Rooms</h2>
            </div>
            <div class="search-container">
                <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                    <a href="manage_rooms.php" class="btn-clear">
                        <i class="fas fa-times"></i>
                        Clear All
                    </a>
                <?php endif; ?>

                <form method="GET" class="search-box">
                    <input type="text" name="search" placeholder="Search by room number..."
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <?php
        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
        $sql = "SELECT * FROM rooms";
        if ($search) {
            $sql .= " WHERE room_number LIKE '%$search%'";
        }
        $sql .= " ORDER BY room_number ASC";

        $result = $conn->query($sql);

        if ($result->num_rows > 0): ?>
            <div class="room-grid">
                <?php while ($row = $result->fetch_assoc()):
                    $isActive = ($row['status'] == 'Active');
                    ?>
                    <div class="room-card" onclick="window.location.href='room_details.php?id=<?php echo $row['id']; ?>'">
                        <div class="room-header">
                            <div>
                                <div class="room-number">Room <?php echo $row['room_number']; ?></div>
                                <span class="room-type"><?php echo $row['type']; ?></span>
                            </div>
                            <div class="status-badge <?php echo $isActive ? 'status-active' : 'status-maintenance'; ?>">
                                <i class="fas <?php echo $isActive ? 'fa-check-circle' : 'fa-tools'; ?>"></i>
                                <?php echo $row['status']; ?>
                            </div>
                        </div>

                        <div class="room-info" style="display: block; text-align: center;">
                            <div class="info-item">
                                <span class="info-label">Bed Capacity</span>
                                <span class="info-value" style="justify-content: center; font-size: 18px; margin-top: 5px;">
                                    <i class="fas <?php echo $ICON_ROOMS; ?>" style="color: var(--primary);"></i>
                                    <?php echo $row['capacity']; ?> Beds
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <?php if ($search): ?>
                    <i class="fas fa-search"></i>
                    <h3>No rooms match your search.</h3>
                    <p>Try searching for a different room number or clear filtering.</p>
                <?php else: ?>
                    <i class="fas fa-door-closed"></i>
                    <h3>No rooms to show.</h3>
                    <p>It looks like you haven't added any rooms yet. Click the + button below to start.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <a href="add_room.php" class="fab"><i class="fas fa-plus"></i></a>

</body>

</html>