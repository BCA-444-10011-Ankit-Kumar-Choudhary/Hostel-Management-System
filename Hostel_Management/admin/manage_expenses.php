<?php
include('../includes/db_config.php');

// HANDLE EXPENSE DELETION
if (isset($_POST['delete_expense'])) {
    $exp_id = $conn->real_escape_string($_POST['expense_id']);
    if ($conn->query("DELETE FROM expenses WHERE id = '$exp_id'")) {
        echo "<script>alert('Expense record deleted successfully.'); window.location.href='manage_expenses.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Management - <?php echo $SITE_NAME; ?></title>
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

        .btn-record {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--warning);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }

        .btn-record:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        }

        /* Stat Grid */
        .stat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .icon-expense {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .icon-profit {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .stat-info small {
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 4px;
        }

        .stat-info div {
            font-size: 26px;
            font-weight: 800;
        }

        /* Filter Section */
        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.01);
        }

        .filter-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
            pointer-events: none;
        }

        .form-control {
            padding: 12px 40px 12px 42px;
            border-radius: 12px;
            border: 1.5px solid #f1f5f9;
            background: #f8fafc;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            outline: none;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.05);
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

        .btn-clear {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-clear:hover {
            color: var(--danger);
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

        .cat-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            background: #f1f5f9;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .amount-value {
            font-weight: 700;
            color: var(--danger);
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
            <h1>Expense Management</h1>
            <a href="add_expense.php" class="btn-record">
                <i class="fas fa-plus"></i> Record Expense
            </a>
        </div>

        <?php
        $selected_month = $_GET['month'] ?? date('F Y');

        // Logic: Calculate Monthly Totals
        $rent_q = $conn->query("SELECT SUM(amount) as total FROM payments WHERE month_year = '$selected_month'");
        $total_rent = $rent_q->fetch_assoc()['total'] ?? 0;

        $exp_q = $conn->query("SELECT SUM(amount) as total FROM expenses WHERE month_year = '$selected_month'");
        $total_exp = $exp_q->fetch_assoc()['total'] ?? 0;

        $net_profit = $total_rent - $total_exp;
        ?>

        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon icon-expense"><i class="fas <?php echo $ICON_EXPENSES; ?>"></i></div>
                <div class="stat-info">
                    <small>Total Expenses: <?php echo $selected_month; ?></small>
                    <div style="color: var(--danger);">₹<?php echo number_format($total_exp); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-profit"><i class="fas fa-sack-dollar"></i></div>
                <div class="stat-info">
                    <small>Net Profit: <?php echo $selected_month; ?></small>
                    <div style="color: var(--success);">₹<?php echo number_format($net_profit); ?></div>
                </div>
            </div>
        </div>

        <div class="filter-card">
            <form method="GET" class="filter-form">
                <div class="select-wrapper">
                    <i class="fas fa-calendar-alt"></i>
                    <select name="month" onchange="this.form.submit()" class="form-control">
                        <?php
                        for ($i = 0; $i < 12; $i++) {
                            $m = date('F Y', strtotime("-$i months"));
                            echo "<option value='$m' " . ($m == $selected_month ? 'selected' : '') . ">$m</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn-filter">Filter View</button>
            </form>
            <a href="manage_expenses.php" class="btn-clear" style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-rotate-left"></i> Reset
            </a>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description / Remarks</th>
                        <th>Amount Spent</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM expenses WHERE month_year = '$selected_month' ORDER BY date DESC");
                    if ($res->num_rows > 0) {
                        while ($row = $res->fetch_assoc()) {
                            ?>
                            <tr>
                                <td style="color: var(--text-muted);"><?php echo date('d M Y', strtotime($row['date'])); ?></td>
                                <td><span class="cat-badge"><?php echo $row['category']; ?></span></td>
                                <td style="font-weight:600;"><?php echo $row['description']; ?></td>
                                <td class="amount-value">- ₹<?php echo number_format($row['amount']); ?></td>
                                <td style="text-align: right;">
                                    <form method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this expense record?');"
                                        style="display: inline;">
                                        <input type="hidden" name="expense_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_expense" class="btn-delete" title="Delete Expense">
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
                                <i class="fas fa-wallet"
                                    style="font-size: 40px; opacity: 0.1; display: block; margin-bottom: 15px;"></i>
                                No expenses recorded for this month.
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