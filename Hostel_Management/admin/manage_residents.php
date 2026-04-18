<?php include('../includes/db_config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Residents - <?php echo $SITE_NAME; ?></title>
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

        /* Page Header */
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

        /* Advanced Filters */
        .filter-section {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-box {
            display: flex;
            background: white;
            padding: 5px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
            width: 300px;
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
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .filter-wrapper i {
            position: absolute;
            left: 16px;
            color: var(--text-muted);
            font-size: 14px;
            pointer-events: none;
        }

        .filter-select {
            padding: 12px 40px 12px 42px;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            background: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            outline: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 14px;
            transition: all 0.2s;
        }

        .filter-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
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
            white-space: nowrap;
        }

        .btn-clear:hover {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        /* Resident Table Card */
        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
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
            padding: 18px 24px;
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #f1f5f9;
        }

        .res-row {
            transition: all 0.2s;
            cursor: pointer;
        }

        .res-row:hover {
            background: #f1f5f9;
        }

        td {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: var(--text-main);
        }

        .hostel-id {
            font-weight: 700;
            color: var(--primary);
        }

        .res-name {
            font-weight: 600;
        }

        .room-tag {
            background: #f1f5f9;
            color: var(--text-muted);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-due {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .badge-paid {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-pill {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-active {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }

        .status-vacated {
            background: #f1f5f9;
            color: var(--text-muted);
        }

        /* Simple Circle FAB */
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
            padding: 60px 0;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.2;
        }

        .empty-state h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h2>Manage Residents</h2>
            </div>

            <div class="filter-section">
                <form method="GET" style="display: flex; gap: 15px; align-items: center;">
                    <?php
                    $is_filtered = (isset($_GET['filter']) && $_GET['filter'] != 'Active') || (isset($_GET['search']) && !empty($_GET['search']));
                    if ($is_filtered):
                        ?>
                        <a href="manage_residents.php" class="btn-clear" style="margin-right: 5px;">
                            <i class="fas fa-times"></i>
                            Clear Filters
                        </a>
                    <?php endif; ?>

                    <div class="filter-wrapper">
                        <i class="fas fa-filter"></i>
                        <select name="filter" onchange="this.form.submit()" class="filter-select">
                            <option value="Active" <?php echo ($_GET['filter'] ?? '') == 'Active' ? 'selected' : ''; ?>>
                                Active Residents</option>
                            <option value="Dues" <?php echo ($_GET['filter'] ?? '') == 'Dues' ? 'selected' : ''; ?>>
                                Outstanding Dues</option>
                            <option value="Checked-out" <?php echo ($_GET['filter'] ?? '') == 'Checked-out' ? 'selected' : ''; ?>>Past Residents</option>
                        </select>
                    </div>

                    <div class="search-box">
                        <input type="text" name="search" placeholder="Search Hostel-ID..."
                            value="<?php echo $_GET['search'] ?? ''; ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Hostel ID</th>
                            <th>Name</th>
                            <th>Room Info</th>
                            <th>Contact</th>
                            <th>Due Balance</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $filter = $_GET['filter'] ?? 'Active';
                        $search = $conn->real_escape_string($_GET['search'] ?? '');

                        // Base Query
                        $sql = "SELECT r.*, rooms.room_number, rooms.price 
                                FROM residents r 
                                LEFT JOIN beds ON r.bed_id = beds.id 
                                LEFT JOIN rooms ON beds.room_id = rooms.id";

                        if ($filter == 'Checked-out') {
                            $sql .= " WHERE r.status = 'Checked-out'";
                        } else {
                            $sql .= " WHERE r.status = 'Active'";
                        }

                        if ($search) {
                            $sql .= " AND r.hostel_id LIKE '%$search%'";
                        }
                        $sql .= " ORDER BY r.id DESC";

                        $res = $conn->query($sql);

                        if ($res->num_rows > 0) {
                            $found = false;
                            while ($row = $res->fetch_assoc()) {
                                // Balance Calculation
                                $d1 = new DateTime($row['join_date']);
                                $d2 = new DateTime(date('Y-m-d'));
                                $diff = $d1->diff($d2);
                                $months = ($diff->y * 12) + $diff->m + 1;
                                $expected = $months * ($row['price'] ?? 0);

                                $rid = $row['id'];
                                $tp_query = $conn->query("SELECT SUM(amount) as tp FROM payments WHERE resident_id = '$rid'");
                                $paid = $tp_query->fetch_assoc()['tp'] ?? 0;
                                $due = $expected - $paid;

                                if ($filter == 'Dues' && $due <= 0)
                                    continue;
                                $found = true;
                                ?>
                                <tr class="res-row"
                                    onclick="window.location.href='resident_details.php?id=<?php echo $rid; ?>'">
                                    <td class="hostel-id"><?php echo $row['hostel_id']; ?></td>
                                    <td class="res-name"><?php echo $row['name']; ?></td>
                                    <td><span class="room-tag">Room <?php echo $row['room_number'] ?? 'N/A'; ?></span></td>
                                    <td><i class="fas fa-phone"
                                            style="font-size: 11px; margin-right: 8px; opacity: 0.5;"></i><?php echo $row['phone']; ?>
                                    </td>
                                    <td>
                                        <?php if ($due > 0): ?>
                                            <span class="badge badge-due">
                                                <i class="fas fa-exclamation-circle"></i> ₹<?php echo number_format($due); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-paid">
                                                <i class="fas fa-check-circle"></i> Paid
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span
                                            class="status-pill <?php echo $row['status'] == 'Active' ? 'status-active' : 'status-vacated'; ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php
                            }
                            if (!$found) {
                                echo '<tr><td colspan="6" class="empty-state"><i class="fas fa-user-slash"></i><h3>No residents found matching criteria.</h3></td></tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6" class="empty-state"><i class="fas ' . $ICON_RESIDENTS . '" style="opacity:0.1; font-size:48px;"></i><h3>No residents found.</h3></td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="add_resident.php" class="fab"><i class="fas fa-plus"></i></a>
</body>

</html>