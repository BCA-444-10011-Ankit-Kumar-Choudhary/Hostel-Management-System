<?php
include('../includes/db_config.php');

// HANDLE PASSWORD CHANGE
if (isset($_POST['update_pass'])) {
    $old_input = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];

    $res = $conn->query("SELECT password FROM admin WHERE username='admin'");
    $admin = $res->fetch_assoc();

    // Direct string comparison
    if ($admin['password'] === $old_input) {
        $conn->query("UPDATE admin SET password='$new_pass' WHERE username='admin'");
        echo "<script>alert('Password Updated Successfully!');</script>";
    } else {
        echo "<script>alert('Current Password is incorrect!');</script>";
    }
}

// SIMPLE DATABASE EXPORT LOGIC
if (isset($_POST['backup'])) {
    $tables = array();
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    $sql_script = "";
    foreach ($tables as $table) {
        $result = $conn->query("SELECT * FROM $table");
        $num_fields = $result->field_count;
        $sql_script .= "DROP TABLE IF EXISTS $table;";
        $row2 = $conn->query("SHOW CREATE TABLE $table")->fetch_row();
        $sql_script .= "\n\n" . $row2[1] . ";\n\n";

        for ($i = 0; $i < $num_fields; $i++) {
            while ($row = $result->fetch_row()) {
                $sql_script .= "INSERT INTO $table VALUES(";
                for ($j = 0; $j < $num_fields; $j++) {
                    $row[$j] = $conn->real_escape_string($row[$j]);
                    $sql_script .= (isset($row[$j])) ? '"' . $row[$j] . '"' : 'NULL';
                    if ($j < ($num_fields - 1)) {
                        $sql_script .= ',';
                    }
                }
                $sql_script .= ");\n";
            }
        }
    }
    header('Content-Type: application/octet-stream');
    header("Content-Transfer-Encoding: Binary");
    header("Content-disposition: attachment; filename=\"hostel_backup_" . date('Y-m-d') . ".sql\"");
    echo $sql_script;
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - <?php echo $SITE_NAME; ?></title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary:
                <?php echo $PRIMARY_COLOR; ?>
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

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .page-header p {
            color: var(--text-muted);
            margin-top: 8px;
            font-size: 14px;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 24px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 15px;
            border-bottom: 1.5px solid #f1f5f9;
        }

        .card-header i {
            font-size: 20px;
            color: var(--primary);
        }

        .card-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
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
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px 12px 48px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            background: #fcfcfc;
            font-family: inherit;
            font-size: 14px;
            color: var(--text-main);
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.05);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            width: 100%;
            justify-content: center;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .btn-success {
            background: var(--success);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .security-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 24px;
            border: 1px solid #f1f5f9;
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-muted);
        }

        .security-info i {
            margin-right: 8px;
            color: var(--success);
        }
    </style>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="page-header">
            <h1>System Settings</h1>
            <p>Manage your administrative security and data backups.</p>
        </div>

        <div class="settings-grid">
            <!-- Password Security Card -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-lock"></i>
                    <h3>Admin Security</h3>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-key"></i>
                            <input type="password" name="old_pass" placeholder="••••••••" required class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-shield-alt"></i>
                            <input type="password" name="new_pass" placeholder="Enter new password" required
                                class="form-control">
                        </div>
                    </div>
                    <button type="submit" name="update_pass" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Credentials
                    </button>
                </form>
            </div>

            <!-- Backup Card -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-database"></i>
                    <h3>Data Maintenance</h3>
                </div>
                <div class="security-info">
                    <i class="fas fa-shield-check"></i>
                    Protect your business data. This export includes all resident files, room allocations, and financial
                    transaction history in a portable SQL format.
                </div>
                <form method="POST">
                    <button type="submit" name="backup" class="btn btn-success">
                        <i class="fas fa-download"></i> Generate Complete Backup
                    </button>
                </form>
                <div style="margin-top: 20px; font-size: 11px; color: var(--text-muted); text-align: center;">
                    <i class="fas fa-info-circle"></i> Recommended to backup at the end of every month.
                </div>
            </div>
        </div>
    </div>
</body>

</html>