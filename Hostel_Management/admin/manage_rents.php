<?php
include('../includes/db_config.php');

// HANDLE PAYMENT DELETION
if (isset($_POST['delete_payment'])) {
    $pay_id = $conn->real_escape_string($_POST['payment_id']);
    if ($conn->query("DELETE FROM payments WHERE id = '$pay_id'")) {
        echo "<script>alert('Transaction record removed successfully.'); window.location.href='manage_rents.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Collections - <?php echo $SITE_NAME; ?></title>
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

        .page-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--primary);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
        }

        /* Stat Card */
        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-info small {
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            display: block;
        }

        .stat-info div {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            margin-top: 4px;
        }

        /* Filter Section */
        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.01);
        }

        .filter-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filter-wrapper {
            position: relative;
            flex-grow: 1;
            display: flex;
            gap: 15px;
        }

        .input-group {
            position: relative;
            flex-grow: 1;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border-radius: 12px;
            border: 1.5px solid #f1f5f9;
            background: #f8fafc;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.05);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 14px;
        }

        .btn-filter {
            background: var(--text-main);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-filter:hover {
            opacity: 0.9;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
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

        td {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            font-weight: 500;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .hostel-id-link {
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            transition: color 0.2s;
        }

        .hostel-id-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .amount-value {
            font-weight: 700;
            color: var(--success);
        }

        .btn-delete {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s;
            font-size: 16px;
        }

        .btn-delete:hover {
            color: var(--danger);
            transform: scale(1.1);
        }

        .empty-state {
            text-align: center;
            padding: 60px 0;
            color: var(--text-muted);
        }
    </style>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="page-header">
            <h1>Rent Collections</h1>
            <a href="record_payment.php" class="btn-add">
                <i class="fas fa-plus"></i> Record New Payment
            </a>
        </div>

        <?php
        $selected_month = $_GET['month'] ?? date('F Y');
        $search = $conn->real_escape_string($_GET['search'] ?? '');

        // Summary Card Logic
        $sum_query = $conn->query("SELECT SUM(amount) as total FROM payments WHERE month_year = '$selected_month'");
        $month_total = $sum_query->fetch_assoc()['total'] ?? 0;
        ?>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas <?php echo $ICON_RENT; ?>"></i></div>
            <div class="stat-info">
                <small>Total Collected in <?php echo $selected_month; ?></small>
                <div>₹<?php echo number_format($month_total); ?></div>
            </div>
        </div>

        <div class="filter-card">
            <form method="GET" class="filter-form">
                <div class="filter-wrapper">
                    <div class="input-group">
                        <i class="fas fa-calendar-alt"></i>
                        <select name="month" onchange="this.form.submit()" class="form-control">
                            <?php
                            for ($i = 0; $i < 12; $i++) {
                                $m = date('F Y', strtotime("-$i months"));
                                $selected = ($m == $selected_month) ? 'selected' : '';
                                echo "<option value='$m' $selected>$m</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search ID or Name..."
                            value="<?php echo $search; ?>" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn-filter">Apply Filter</button>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Payment Date</th>
                        <th>Hostel ID</th>
                        <th>Resident Name</th>
                        <th>Amount Paid</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.*, r.name, r.hostel_id FROM payments p 
                            JOIN residents r ON p.resident_id = r.id 
                            WHERE p.month_year = '$selected_month'";

                    if ($search) {
                        $sql .= " AND (r.name LIKE '%$search%' OR r.hostel_id LIKE '%$search%')";
                    }

                    $sql .= " ORDER BY p.payment_date DESC";

                    $res = $conn->query($sql);
                    if ($res->num_rows > 0) {
                        while ($row = $res->fetch_assoc()) {
                            ?>
                            <tr>
                                <td style="color: var(--text-muted);">
                                    <?php echo date('d M Y', strtotime($row['payment_date'])); ?>
                                </td>
                                <td>
                                    <a href="resident_details.php?id=<?php echo $row['resident_id']; ?>" class="hostel-id-link">
                                        <?php echo $row['hostel_id']; ?>
                                    </a>
                                </td>
                                <td><span style="font-weight:600;"><?php echo $row['name']; ?></span></td>
                                <td class="amount-value">₹<?php echo number_format($row['amount']); ?></td>
                                <td style="text-align: right;">
                                    <form method="POST"
                                        onsubmit="return confirm('Permanently remove this payment record? This will affect the resident\'s balance.');"
                                        style="display: inline;">
                                        <input type="hidden" name="payment_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_payment" class="btn-delete"
                                            title="Delete Payment Record">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fas fa-receipt"
                                    style="font-size: 40px; opacity: 0.1; display: block; margin-bottom: 15px;"></i>
                                No transactions found for this period.
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>