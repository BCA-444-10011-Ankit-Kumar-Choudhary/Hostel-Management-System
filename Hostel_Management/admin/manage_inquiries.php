<?php include('../includes/db_config.php');

// Handle Status Change
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $sql = "UPDATE contact_inquiries SET status = '$status' WHERE id = '$id'";
    $conn->query($sql);
    header("Location: manage_inquiries.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM contact_inquiries WHERE id = '$id'";
    $conn->query($sql);
    header("Location: manage_inquiries.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries - <?php echo $SITE_NAME; ?></title>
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

        td {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: var(--text-main);
            vertical-align: top;
        }

        .inquiry-row:hover {
            background: #f8fafc;
        }

        .name-cell {
            font-weight: 600;
        }

        .date-cell {
            color: var(--text-muted);
            font-size: 13px;
        }

        .status-pill {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-new {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }

        .status-responded {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-closed {
            background: #f1f5f9;
            color: var(--text-muted);
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-view {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .btn-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        .btn-view:hover {
            background: var(--primary);
            color: white;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        .btn-success:hover {
            background: var(--success);
            color: white;
        }

        .message-brief {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--text-muted);
            font-size: 13px;
        }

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
    </style>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h2>Tour Inquiries</h2>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date Recieved</th>
                            <th>Contact Info</th>
                            <th>Preferred Slot</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "ORDER BY id DESC"; // Basic ordering
                        $res = $conn->query("SELECT * FROM contact_inquiries ORDER BY id DESC");

                        if ($res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                ?>
                                <tr class="inquiry-row">
                                    <td class="date-cell">
                                        <?php echo date('M d, Y', strtotime($row['created_at'])); ?><br>
                                        <small>
                                            <?php echo date('h:i A', strtotime($row['created_at'])); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="name-cell">
                                            <?php echo $row['name']; ?>
                                        </div>
                                        <div style="font-size: 12px; color: var(--text-muted);">
                                            <i class="fas fa-envelope" style="width: 14px;"></i>
                                            <?php echo $row['email']; ?><br>
                                            <i class="fas fa-phone" style="width: 14px;"></i>
                                            <?php echo $row['phone']; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-day" style="color: var(--warning);"></i>
                                        <?php echo date('M d, Y', strtotime($row['preferred_date'])); ?>
                                    </td>
                                    <td>
                                        <div class="message-brief" title="<?php echo $row['message']; ?>">
                                            <?php echo !empty($row['message']) ? $row['message'] : 'No message provided'; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-pill status-<?php echo $row['status']; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td class="actions">
                                        <?php if ($row['status'] == 'new'): ?>
                                            <a href="manage_inquiries.php?id=<?php echo $row['id']; ?>&status=responded"
                                                class="btn-action btn-success" title="Mark as Responded">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>

                                        <?php
                                        $wa_phone = preg_replace('/[^0-9]/', '', $row['phone']);
                                        if (strlen($wa_phone) == 10)
                                            $wa_phone = "91" . $wa_phone;

                                        $confirm_msg = urlencode("Hello " . $row['name'] . ", this is " . $SITE_NAME . ". Your tour appointment for " . date('M d, Y', strtotime($row['preferred_date'])) . " is confirmed. We look forward to seeing you!");
                                        $sorry_msg = urlencode("Hello " . $row['name'] . ", thank you for reaching out to " . $SITE_NAME . ". We're sorry, but currently, no rooms are available. We'll let you know once a vacancy opens up!");
                                        ?>
                                        <a href="https://wa.me/<?php echo $wa_phone; ?>?text=<?php echo $confirm_msg; ?>"
                                            target="_blank" class="btn-action"
                                            style="background: rgba(37, 211, 102, 0.1); color: #25D366;"
                                            title="Confirm via WhatsApp">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>

                                        <a href="https://wa.me/<?php echo $wa_phone; ?>?text=<?php echo $sorry_msg; ?>"
                                            target="_blank" class="btn-action"
                                            style="background: rgba(239, 68, 68, 0.1); color: var(--danger);"
                                            title="No Rooms Available (WhatsApp)">
                                            <i class="fas fa-calendar-times"></i>
                                        </a>

                                        <a href="manage_inquiries.php?delete=<?php echo $row['id']; ?>"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Are you sure you want to delete this inquiry?')"
                                            title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="6" class="empty-state"><i class="fas ' . $ICON_INQUIRIES . '" style="opacity:0.1; font-size:48px;"></i><h3>No inquiries received yet.</h3></td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>