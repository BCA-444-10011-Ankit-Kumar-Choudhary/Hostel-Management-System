<?php
include('../includes/db_config.php');

// 1. DATA AGGREGATION LOGIC
$current_month = date('F Y');

// Stats: Occupancy
$active_res = $conn->query("SELECT COUNT(*) as total FROM residents WHERE status = 'Active'")->fetch_assoc()['total'];
$total_beds = $conn->query("SELECT COUNT(*) as total FROM beds")->fetch_assoc()['total'];
$available_beds = $total_beds - $active_res;

// Stats: Finance (Current Month)
$revenue_q = $conn->query("SELECT SUM(amount) as total FROM payments WHERE month_year = '$current_month'");
$monthly_revenue = $revenue_q->fetch_assoc()['total'] ?? 0;

$expense_q = $conn->query("SELECT SUM(amount) as total FROM expenses WHERE month_year = '$current_month'");
$monthly_expense = $expense_q->fetch_assoc()['total'] ?? 0;

$net_profit = $monthly_revenue - $monthly_expense;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo $SITE_NAME; ?></title>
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
            --card-bg: #ffffff;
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
            transition: all 0.3s;
        }

        /* Header Section */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .header-title h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .header-title p {
            margin: 4px 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .date-badge {
            background: white;
            padding: 10px 18px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            font-size: 14px;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .action-card {
            text-decoration: none;
            background: white;
            padding: 20px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.2s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        }

        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.05);
            border-color: var(--primary);
        }

        .action-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .action-info span {
            display: block;
            font-weight: 600;
            font-size: 14px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .stats-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .stats-card.primary::before {
            background: var(--primary);
        }

        .stats-card.success::before {
            background: var(--success);
        }

        .stats-card.warning::before {
            background: var(--warning);
        }

        .stats-card.info::before {
            background: #6366f1;
        }

        .stats-label {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--secondary);
            margin-top: 8px;
        }

        .stats-trend {
            margin-top: 12px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Information Cards */
        .info-cards {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        .performance-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .card-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .progress-container {
            margin-top: 24px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .progress-bar {
            height: 10px;
            background: #f1f5f9;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary);
            border-radius: 10px;
        }

        .help-card {
            background: var(--secondary);
            padding: 30px;
            border-radius: 20px;
            color: white;
            position: relative;
            background-image: radial-gradient(circle at top right, rgba(59, 130, 246, 0.2), transparent);
        }

        .help-card h3 {
            margin: 0 0 16px;
            font-size: 20px;
            font-weight: 700;
        }

        .help-card p {
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .help-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            backdrop-filter: blur(10px);
            transition: all 0.2s;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .help-btn:hover {
            background: white;
            color: var(--secondary);
        }
    </style>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <!-- Header Section -->
        <div class="dashboard-header">
            <div class="header-title">
                <h1>Admin Dashboard</h1>
                <p>Welcome back! Here's what's happening today.</p>
            </div>
            <div class="date-badge">
                <i class="far fa-calendar-alt" style="color: var(--primary);"></i>
                <span><?php echo $current_month; ?></span>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="add_room.php" class="action-card">
                <div class="action-icon" style="background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="action-info">
                    <span>Add Room</span>
                </div>
            </a>
            <a href="add_resident.php" class="action-card">
                <div class="action-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="action-info">
                    <span>Add Resident</span>
                </div>
            </a>
            <a href="record_payment.php" class="action-card">
                <div class="action-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="action-info">
                    <span>Record Rent</span>
                </div>
            </a>
            <a href="add_expense.php" class="action-card">
                <div class="action-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="action-info">
                    <span>Record Expense</span>
                </div>
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Active Residents -->
            <div class="stats-card info">
                <div class="stats-label">
                    <span>Active Residents</span>
                    <i class="fas <?php echo $ICON_RESIDENTS; ?>" style="color: var(--primary);"></i>
                </div>
                <div class="stats-value"><?php echo $active_res; ?></div>
                <div class="stats-trend">
                    <span style="color: var(--success);"><i class="fas fa-circle"></i> Occupied</span>
                </div>
            </div>

            <!-- Available Beds -->
            <div class="stats-card primary">
                <div class="stats-label">
                    <span>Available Beds</span>
                    <i class="fas <?php echo $ICON_ROOMS; ?>" style="color: var(--secondary);"></i>
                </div>
                <div class="stats-value"><?php echo $available_beds; ?></div>
                <div class="stats-trend">
                    <span style="color: var(--text-muted);">Out of <?php echo $total_beds; ?> total</span>
                </div>
            </div>

            <!-- Revenue -->
            <div class="stats-card success">
                <div class="stats-label">
                    <span>Revenue (<?php echo date('M'); ?>)</span>
                    <i class="fas <?php echo $ICON_RENT; ?>" style="color: var(--success);"></i>
                </div>
                <div class="stats-value">₹<?php echo number_format($monthly_revenue); ?></div>
                <div class="stats-trend">
                    <span style="color: var(--success);"><i class="fas fa-chart-line"></i> Monthly Earnings</span>
                </div>
            </div>

            <!-- Net Profit -->
            <div class="stats-card warning">
                <div class="stats-label">
                    <span>Net Profit</span>
                    <i class="fas <?php echo $ICON_EXPENSES; ?>" style="color: var(--warning);"></i>
                </div>
                <div class="stats-value"
                    style="color: <?php echo $net_profit >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;">
                    ₹<?php echo number_format($net_profit); ?>
                </div>
                <div class="stats-trend">
                    <?php if ($net_profit >= 0): ?>
                        <span style="color: var(--success);"><i class="fas fa-arrow-up"></i> Positive Balance</span>
                    <?php else: ?>
                        <span style="color: var(--danger);"><i class="fas fa-arrow-down"></i> Negative Balance</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="info-cards">
            <div class="performance-card">
                <div class="card-header">
                    <h3>Property Insight</h3>
                    <i class="fas fa-lightbulb" style="color: var(--warning);"></i>
                </div>
                <div style="color: var(--text-muted); line-height: 1.6;">
                    Currently, you have <strong><?php echo $total_beds; ?></strong> total beds across the residency.
                    The current occupancy rate is
                    <strong><?php echo ($total_beds > 0) ? round(($active_res / $total_beds) * 100) : 0; ?>%</strong>.
                </div>

                <div class="progress-container">
                    <?php
                    $expense_ratio = ($monthly_revenue > 0) ? round(($monthly_expense / $monthly_revenue) * 100) : 0;
                    if ($expense_ratio > 100)
                        $expense_ratio = 100;
                    ?>
                    <div class="progress-label">
                        <span>Expense to Revenue Ratio</span>
                        <span><?php echo $expense_ratio; ?>%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill"
                            style="width: <?php echo $expense_ratio; ?>%; background: <?php echo $expense_ratio > 70 ? 'var(--danger)' : 'var(--primary)'; ?>;">
                        </div>
                    </div>
                </div>

                <div style="margin-top: 24px; font-size: 14px; color: var(--text-muted);">
                    <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                    Expenses are <strong><?php echo number_format($monthly_expense); ?></strong> against
                    <strong><?php echo number_format($monthly_revenue); ?></strong> revenue this month.
                </div>
            </div>

            <div class="help-card">
                <h3>Need Attention?</h3>
                <p>Stay on top of your financials by checking the dues list. Some residents might have outstanding rent
                    payments for this month.</p>
                <a href="manage_residents.php?filter=Dues" class="help-btn">
                    <span>View All Dues</span>
                    <i class="fas fa-arrow-right"></i>
                </a>

                <div style="position: absolute; bottom: 20px; right: 20px; opacity: 0.1; font-size: 80px;">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
        </div>
    </div>
</body>

</html>