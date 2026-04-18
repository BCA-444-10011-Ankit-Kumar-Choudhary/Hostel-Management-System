<?php
include('../includes/db_config.php');

$show_success = false;
$wa_link = "";
$res_name = "";
$paid_amt = "";
$period = "";

// HANDLE FORM SUBMISSION
if (isset($_POST['save_payment'])) {
    $rid = $conn->real_escape_string($_POST['resident_id']);
    $amt = $conn->real_escape_string($_POST['amount']);
    $my = $conn->real_escape_string($_POST['month_year']);
    $pd = $conn->real_escape_string($_POST['payment_date']);

    $sql = "INSERT INTO payments (resident_id, amount, month_year, payment_date) VALUES ('$rid', '$amt', '$my', '$pd')";

    if ($conn->query($sql)) {
        // Fetch Resident Details for the WhatsApp Message
        $res_query = $conn->query("SELECT name, phone FROM residents WHERE id = '$rid'");
        $res_data = $res_query->fetch_assoc();

        $res_name = $res_data['name'];
        $phone = $res_data['phone'];
        $paid_amt = $amt;
        $period = $my;

        // Construct WhatsApp Message
        $message = "Hello $res_name, we have received your rent payment of ₹$amt for $my. Thank you! - $SITE_NAME";
        $wa_link = "https://api.whatsapp.com/send?phone=91$phone&text=" . urlencode($message);

        $show_success = true;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Payment - <?php echo $SITE_NAME; ?></title>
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
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 700px;
        }

        /* Card form */
        .card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .header {
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1.5px solid #f1f5f9;
            padding-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header h2 i {
            color: var(--primary);
            font-size: 20px;
        }

        .btn-cancel {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .btn-cancel:hover {
            color: var(--danger);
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

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        /* Success State */
        .success-card {
            text-align: center;
            padding: 40px 20px;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 24px auto;
            animation: scaleCheck 0.5s ease-out;
        }

        @keyframes scaleCheck {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .payment-info {
            background: #f1f5f9;
            padding: 24px;
            border-radius: 16px;
            margin: 24px 0 32px 0;
            text-align: left;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .info-row:last-child {
            margin-bottom: 0;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .info-value {
            font-weight: 700;
            color: var(--text-main);
        }

        .btn-whatsapp {
            background: #25D366;
            color: white;
            padding: 16px 32px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.2);
        }

        .btn-whatsapp:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
        }

        .history-link {
            display: block;
            margin-top: 25px;
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .history-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="container">

            <?php if ($show_success): ?>
                <div class="card success-card">
                    <div class="success-icon"><i class="fas fa-check"></i></div>
                    <h2>Payment Recorded!</h2>
                    <p style="color:var(--text-muted);">The transaction has been successfully logged.</p>

                    <div class="payment-info">
                        <div class="info-row">
                            <span class="info-label">Resident Name</span>
                            <span class="info-value"><?php echo $res_name; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Payment For</span>
                            <span class="info-value"><?php echo $period; ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Amount Paid</span>
                            <span class="info-value"
                                style="color:var(--success);">₹<?php echo number_format($paid_amt); ?></span>
                        </div>
                    </div>

                    <div>
                        <a href="<?php echo $wa_link; ?>" target="_blank" class="btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> Send WhatsApp Receipt
                        </a>
                    </div>

                    <a href="manage_rents.php" class="history-link">
                        Go to Payment History <i class="fas fa-arrow-right" style="margin-left:5px; font-size:12px;"></i>
                    </a>
                </div>

            <?php else: ?>
                <div class="card">
                    <div class="header">
                        <h2><i class="fas <?php echo $ICON_RENT; ?>"></i> Record Rent Payment</h2>
                        <a href="manage_rents.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>

                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Select Resident</label>
                            <div class="input-wrapper">
                                <select name="resident_id" required class="form-control">
                                    <option value="">-- Choose Resident (ID - Name) --</option>
                                    <?php
                                    $residents = $conn->query("SELECT r.id, r.name, r.hostel_id, rooms.room_number 
                                                             FROM residents r 
                                                             JOIN beds ON r.bed_id = beds.id 
                                                             JOIN rooms ON beds.room_id = rooms.id 
                                                             WHERE r.status = 'Active'
                                                             ORDER BY r.hostel_id ASC");
                                    while ($r = $residents->fetch_assoc()) {
                                        echo "<option value='" . $r['id'] . "'>" . $r['hostel_id'] . " - " . $r['name'] . " (Room " . $r['room_number'] . ")</option>";
                                    }
                                    ?>
                                </select>
                                <i class="fas <?php echo $ICON_RESIDENTS; ?>"></i>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Amount Paid (₹)</label>
                                <div class="input-wrapper">
                                    <input type="number" name="amount" placeholder="E.g. 5000" required
                                        class="form-control">
                                    <i class="fas fa-indian-rupee-sign"></i>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Payment Date</label>
                                <div class="input-wrapper">
                                    <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required
                                        class="form-control">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Rent Period (Month / Year)</label>
                            <div class="input-wrapper">
                                <select name="month_year" required class="form-control">
                                    <?php
                                    for ($i = -1; $i < 4; $i++) {
                                        $m = date('F Y', strtotime("-$i months"));
                                        $selected = ($m == date('F Y')) ? 'selected' : '';
                                        echo "<option value='$m' $selected>$m</option>";
                                    }
                                    ?>
                                </select>
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>

                        <button type="submit" name="save_payment" class="btn-submit">
                            <i class="fas fa-check-circle"></i>
                            <span>Save Payment & Record</span>
                        </button>
                    </form>

                    <p
                        style="text-align: center; color: var(--text-muted); font-size: 13px; margin-top: 25px; font-weight: 500;">
                        <i class="fas fa-info-circle" style="margin-right:5px; opacity:0.5;"></i>
                        A WhatsApp receipt option will be available after saving.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>