<?php
include('../includes/db_config.php');

if (!isset($_GET['id'])) {
    header("Location: manage_residents.php");
    exit();
}
$res_id = $_GET['id'];

// 1. FETCH RESIDENT, ROOM, AND BED DATA
$sql = "SELECT residents.*, beds.bed_label, rooms.room_number, rooms.price 
        FROM residents 
        LEFT JOIN beds ON residents.bed_id = beds.id 
        LEFT JOIN rooms ON beds.room_id = rooms.id 
        WHERE residents.id = '$res_id'";
$resident = $conn->query($sql)->fetch_assoc();

if (!$resident) {
    die("Resident not found.");
}

// 2. LOGIC: CALCULATE DURATION & FINANCIAL BALANCE
$join_date = new DateTime($resident['join_date']);

// Use exit_date if vacated, else use today
$calculation_end_date = ($resident['status'] === 'Checked-out' && $resident['exit_date'])
    ? new DateTime($resident['exit_date'])
    : new DateTime(date('Y-m-d'));

$interval = $join_date->diff($calculation_end_date);
$months_stayed = ($interval->y * 12) + $interval->m + 1; // Including the first month

// Use last_price if vacated (since bed_id/rooms.price will be NULL)
$price_per_month = ($resident['status'] === 'Checked-out')
    ? ($resident['last_price'] ?? 0)
    : ($resident['price'] ?? 0);

$total_expected_rent = $months_stayed * $price_per_month;

// Fetch Total Paid
$pay_query = $conn->query("SELECT SUM(amount) as total_paid FROM payments WHERE resident_id = '$res_id'");
$pay_data = $pay_query->fetch_assoc();
$total_paid = $pay_data['total_paid'] ?? 0;

$remaining_balance = $total_expected_rent - $total_paid;

// Fetch Last Payment Date
$last_pay_query = $conn->query("SELECT MAX(payment_date) as last_date FROM payments WHERE resident_id = '$res_id'");
$last_pay_data = $last_pay_query->fetch_assoc();
$last_payment_date = $last_pay_data['last_date'] ?? 'No payments yet';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Profile - <?php echo $resident['name']; ?> - <?php echo $SITE_NAME; ?></title>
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

        .profile-title {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-title h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .id-badge {
            background: var(--text-main);
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-vacate {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        .btn-vacate:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        /* Dashboard-style Grid */
        .details-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 24px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 15px;
            border-bottom: 1.5px solid #f1f5f9;
        }

        .card-title i {
            color: var(--primary);
            font-size: 18px;
        }

        .card-title h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        /* Info Table */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 15px 0;
            border-bottom: 1px solid #f8fafc;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            width: 160px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-weight: 600;
            font-size: 15px;
            color: var(--text-main);
        }

        /* Financial Overview */
        .finance-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
        }

        .summary-label {
            display: block;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .summary-value {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
        }

        .due-indicator {
            background: white;
            padding: 24px;
            border-radius: 20px;
            border: 2px dashed #e2e8f0;
            text-align: center;
        }

        .balance-amount {
            font-size: 32px;
            font-weight: 800;
            margin: 10px 0;
        }

        .btn-reminder {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #25d366;
            color: white;
            padding: 12px 24px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
            margin-top: 15px;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.2);
        }

        .btn-reminder:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
        }

        /* History Table */
        .history-card {
            margin-top: 30px;
        }

        .table-responsive {
            margin-top: 10px;
            width: 100%;
            overflow-x: auto;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table th {
            text-align: left;
            padding: 16px 20px;
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1.5px solid #f1f5f9;
        }

        .history-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f8fafc;
            font-size: 14px;
            font-weight: 500;
        }

        .history-table tr:last-child td {
            border-bottom: none;
        }

        .status-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pill.active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-pill.exited {
            background: #f1f5f9;
            color: var(--text-muted);
        }

        .danger-zone {
            margin-top: 40px;
            background: white;
            padding: 30px;
            border-radius: 24px;
            border: 1.5px dashed rgba(239, 68, 68, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .danger-info h4 {
            margin: 0 0 8px 0;
            color: var(--danger);
            font-size: 18px;
            font-weight: 700;
        }

        .danger-info p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .btn-delete {
            background: var(--danger);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        .btn-delete:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }
    </style>
</head>

<body>

    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <!-- Navigation -->
        <div class="back-nav">
            <a href="manage_residents.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Back to Resident List
            </a>
        </div>

        <!-- Header -->
        <div class="page-header">
            <div class="profile-title">
                <h1><?php echo $resident['name']; ?></h1>
                <span class="id-badge">ID: <?php echo $resident['hostel_id']; ?></span>
                <span class="status-pill <?php echo ($resident['status'] == 'Active') ? 'active' : 'exited'; ?>">
                    <?php echo $resident['status']; ?>
                </span>
            </div>

            <div class="actions">
                <a href="edit_resident.php?id=<?php echo $res_id; ?>" class="btn btn-edit">
                    <i class="fas fa-edit"></i> Edit / Reallocate
                </a>

                <?php if ($resident['status'] == 'Active'): ?>
                    <form method="POST" action="vacate_logic.php"
                        onsubmit="return confirm('Final Warning: This will release the bed and mark this resident as Vacated. Proceed?')">
                        <input type="hidden" name="resident_id" value="<?php echo $res_id; ?>">
                        <input type="hidden" name="bed_id" value="<?php echo $resident['bed_id']; ?>">
                        <button type="submit" name="vacate" class="btn btn-vacate">
                            <i class="fas fa-door-open"></i> Vacate Resident
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="details-grid">
            <!-- Personal Information -->
            <div class="card">
                <div class="card-title">
                    <i class="fas <?php echo $ICON_RESIDENTS; ?>"></i>
                    <h3>Personal Profile</h3>
                </div>
                <table class="info-table">
                    <tr>
                        <td class="info-label">Phone Contact</td>
                        <td class="info-value"><?php echo $resident['phone']; ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Aadhar Document</td>
                        <td class="info-value"><?php echo $resident['aadhar_number']; ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Date of Joining</td>
                        <td class="info-value"><?php echo date('d M Y', strtotime($resident['join_date'])); ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Permanent Address</td>
                        <td class="info-value" style="line-height:1.6;"><?php echo $resident['address']; ?></td>
                    </tr>
                </table>
            </div>

            <!-- Financial Summary -->
            <div class="card">
                <div class="card-title">
                    <i class="fas <?php echo $ICON_RENT; ?>"></i>
                    <h3>Financial Status</h3>
                </div>

                <div class="finance-summary">
                    <div class="summary-box">
                        <span class="summary-label">Allocated Unit</span>
                        <div class="summary-value">Room <?php echo $resident['room_number'] ?? 'N/A'; ?></div>
                        <small
                            style="color:var(--text-muted); font-weight:600;"><?php echo $resident['bed_label'] ?? 'General'; ?></small>
                    </div>
                    <div class="summary-box">
                        <span class="summary-label">Last Payment</span>
                        <div class="summary-value" style="font-size:16px;">
                            <?php echo $last_payment_date != 'No payments yet' ? date('d M Y', strtotime($last_payment_date)) : 'N/A'; ?>
                        </div>
                    </div>
                </div>

                <div class="due-indicator">
                    <span class="summary-label">Current Outstanding Balance</span>
                    <div class="balance-amount"
                        style="color: <?php echo ($remaining_balance > 0) ? 'var(--danger)' : 'var(--success)'; ?>;">
                        ₹<?php echo number_format($remaining_balance); ?>
                    </div>
                    <?php if ($remaining_balance > 0):
                        $reminder_msg = "Hello " . $resident['name'] . ", this is a friendly reminder from $SITE_NAME. Your current outstanding balance is ₹" . number_format($remaining_balance) . ". Please clear it at your earliest convenience. Thank you!";
                        $wa_reminder_link = "https://api.whatsapp.com/send?phone=91" . $resident['phone'] . "&text=" . urlencode($reminder_msg);
                        ?>
                        <a href="<?php echo $wa_reminder_link; ?>" target="_blank" class="btn-reminder">
                            <i class="fab fa-whatsapp"></i> Send Due Reminder
                        </a>
                    <?php else: ?>
                        <div style="color:var(--success); font-weight:700; font-size:14px; margin-top:10px;">
                            <i class="fas fa-check-circle"></i> ACCOUNT CLEAR
                        </div>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #f1f5f9;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                        <span style="font-size:13px; color:var(--text-muted);">Stay Duration</span>
                        <span style="font-size:13px; font-weight:700;"><?php echo $months_stayed; ?> Months</span>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="font-size:13px; color:var(--text-muted);">Total Paid</span>
                        <span
                            style="font-size:13px; font-weight:700; color:var(--success);">₹<?php echo number_format($total_paid); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="card history-card">
            <div class="card-title" style="justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <i class="fas <?php echo $ICON_RENT; ?>"></i>
                    <h3>Transaction History</h3>
                </div>
                <a href="manage_rents.php"
                    style="font-size:13px; font-weight:700; color:var(--primary); text-decoration:none;">
                    Record New Payment <i class="fas fa-plus" style="font-size:10px; margin-left:5px;"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Transaction Date</th>
                            <th>Cycle Mentioned</th>
                            <th>Amount Credited</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $history = $conn->query("SELECT * FROM payments WHERE resident_id = '$res_id' ORDER BY payment_date DESC");
                        if ($history->num_rows > 0):
                            while ($pay = $history->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><i class="far fa-calendar-alt"
                                            style="margin-right:10px; opacity:0.3;"></i><?php echo date('d M Y', strtotime($pay['payment_date'])); ?>
                                    </td>
                                    <td><span class="room-tag"><?php echo $pay['month_year']; ?></span></td>
                                    <td style="font-weight: 700;">₹<?php echo number_format($pay['amount']); ?></td>
                                    <td>
                                        <span style="color: var(--success); font-size: 12px; font-weight:700;">
                                            <i class="fas fa-check-circle" style="margin-right:5px;"></i> VERIFIED
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="4" style="padding: 60px; text-align: center; color: var(--text-muted);">
                                    <i class="fas fa-receipt"
                                        style="font-size:40px; opacity:0.1; display:block; margin-bottom:15px;"></i>
                                    No transactions found for this resident.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Danger Zone -->
        <?php if ($resident['status'] == 'Checked-out'): ?>
            <div class="danger-zone">
                <div class="danger-info">
                    <h4><i class="fas fa-exclamation-triangle"></i> Permanent Deletion</h4>
                    <p>This resident record is archive-only. Deleting it will remove all personal and financial data
                        forever.</p>
                </div>

                <form method="POST"
                    onsubmit="return confirm('FINAL WARNING: This will permanently delete <?php echo $resident['name']; ?> and all their payment records. This action cannot be undone. Proceed?')">
                    <input type="hidden" name="target_res_id" value="<?php echo $res_id; ?>">
                    <button type="submit" name="confirm_delete_resident" class="btn-delete">
                        <i class="fas fa-trash-alt"></i> Delete Archieve Records
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <?php
        // DELETE LOGIC
        if (isset($_POST['confirm_delete_resident'])) {
            $id_to_delete = $_POST['target_res_id'];
            $conn->query("DELETE FROM payments WHERE resident_id = '$id_to_delete'");
            $delete_sql = "DELETE FROM residents WHERE id = '$id_to_delete'";

            if ($conn->query($delete_sql)) {
                echo "<script>
                        alert('Resident and all associated records deleted.');
                        window.location.href='manage_residents.php';
                      </script>";
            } else {
                echo "<script>alert('Error: " . $conn->error . "');</script>";
            }
        }
        ?>
    </div>
</body>

</html>