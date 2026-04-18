<?php include('../includes/db_config.php'); ?>
<?php
$show_success = false;
if (isset($_POST['save'])) {
    $cat = $conn->real_escape_string($_POST['category']);
    $desc = $conn->real_escape_string($_POST['description']);
    $amt = $conn->real_escape_string($_POST['amount']);
    $dt = $conn->real_escape_string($_POST['date']);
    $my = date('F Y', strtotime($dt));

    $sql = "INSERT INTO expenses (category, description, amount, date, month_year) VALUES ('$cat', '$desc', '$amt', '$dt', '$my')";
    if ($conn->query($sql)) {
        $show_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Expense - <?php echo $SITE_NAME; ?></title>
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
            max-width: 600px;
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
            border-color: var(--warning);
            background: white;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }

        .form-control:focus+i {
            color: var(--warning);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--warning);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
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
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--primary);
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 24px;
            transition: all 0.2s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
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
                    <h2>Expense Recorded!</h2>
                    <p style="color:var(--text-muted);">The expense has been successfully logged to the database.</p>

                    <a href="manage_expenses.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Return to Expenses
                    </a>
                </div>

            <?php else: ?>
                <div class="card">
                    <div class="header">
                        <h2><i class="fas <?php echo $ICON_EXPENSES; ?>"></i> Record Expense</h2>
                        <a href="manage_expenses.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>

                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Expense Category</label>
                            <div class="input-wrapper">
                                <select name="category" required class="form-control">
                                    <option value="Electricity">Electricity</option>
                                    <option value="Water">Water</option>
                                    <option value="Maintenance">Maintenance / Repairs</option>
                                    <option value="Salary">Staff Salary</option>
                                    <option value="Groceries">Groceries / Kitchen</option>
                                    <option value="Others">Others</option>
                                </select>
                                <i class="fas fa-tag"></i>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description / Remarks</label>
                            <div class="input-wrapper">
                                <textarea name="description" placeholder="e.g. Geyser repair in Room 201"
                                    class="form-control"></textarea>
                                <i class="fas fa-comment-dots" style="top: 25px;"></i>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label class="form-label">Amount (₹)</label>
                                <div class="input-wrapper">
                                    <input type="number" name="amount" placeholder="0.00" required class="form-control">
                                    <i class="fas fa-indian-rupee-sign"></i>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Transaction Date</label>
                                <div class="input-wrapper">
                                    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required
                                        class="form-control">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="save" class="btn-submit">
                            <i class="fas fa-save"></i> Save Transaction
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>