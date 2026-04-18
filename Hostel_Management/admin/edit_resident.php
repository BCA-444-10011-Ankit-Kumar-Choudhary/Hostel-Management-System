<?php
include('../includes/db_config.php');

if (!isset($_GET['id'])) {
    header("Location: manage_residents.php");
    exit();
}
$res_id = $_GET['id'];

// Fetch current resident data
$res_data = $conn->query("SELECT * FROM residents WHERE id = '$res_id'")->fetch_assoc();
if (!$res_data) {
    die("Resident not found.");
}
$old_bed_id = $res_data['bed_id'];

// Logic for update
if (isset($_POST['update_res'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $aadhar = $conn->real_escape_string($_POST['aadhar_no']);
    $address = $conn->real_escape_string($_POST['address']);
    $join_date = $conn->real_escape_string($_POST['join_date']);
    $new_bed_id = $conn->real_escape_string($_POST['new_bed_id']);

    // If bed has changed, perform reallocation
    if ($new_bed_id != $old_bed_id) {
        // 1. Free the old bed
        $conn->query("UPDATE beds SET is_occupied = 0 WHERE id = '$old_bed_id'");
        // 2. Occupy the new bed
        $conn->query("UPDATE beds SET is_occupied = 1 WHERE id = '$new_bed_id'");
    }

    // 3. Update resident record
    $sql = "UPDATE residents SET 
            name='$name', 
            phone='$phone', 
            aadhar_number='$aadhar', 
            address='$address', 
            join_date='$join_date',
            bed_id='$new_bed_id' 
            WHERE id='$res_id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Resident profile updated successfully!'); window.location.href='resident_details.php?id=$res_id';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resident - <?php echo $res_data['name']; ?> - <?php echo $SITE_NAME; ?></title>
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
            flex-direction: column;
            align-items: center;
        }

        .content-wrapper {
            width: 100%;
            max-width: 750px;
        }

        /* Nav */
        .back-nav {
            margin-bottom: 24px;
            width: 100%;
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
            border-bottom: 1.5px solid #f1f5f9;
            padding-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .hostel-id-tag {
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 700;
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

        textarea.form-control {
            min-height: 80px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
        }

        .allocation-box {
            background: rgba(59, 130, 246, 0.03);
            border: 1.5px solid rgba(59, 130, 246, 0.1);
            padding: 20px;
            border-radius: 14px;
            margin-bottom: 24px;
        }

        .allocation-box p {
            margin: 0 0 12px 0;
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="content-wrapper">
            <div class="back-nav">
                <a href="resident_details.php?id=<?php echo $res_id; ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Cancel & Return to Profile
                </a>
            </div>

            <div class="card">
                <div class="header">
                    <h2>Edit Resident Profile</h2>
                    <span class="hostel-id-tag"><?php echo $res_data['hostel_id']; ?></span>
                </div>

                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <div class="input-wrapper">
                                <input type="text" name="name" value="<?php echo $res_data['name']; ?>" required
                                    class="form-control">
                                <i class="fas fa-user-edit"></i>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Contact</label>
                            <div class="input-wrapper">
                                <input type="text" name="phone" value="<?php echo $res_data['phone']; ?>" required
                                    class="form-control">
                                <i class="fas fa-phone"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Aadhar Card Identification</label>
                        <div class="input-wrapper">
                            <input type="text" name="aadhar_no" value="<?php echo $res_data['aadhar_number']; ?>"
                                pattern="[0-9]{12}" maxlength="12" required class="form-control">
                            <i class="fas fa-id-card"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Permanent Address</label>
                        <div class="input-wrapper">
                            <textarea name="address" required
                                class="form-control"><?php echo $res_data['address']; ?></textarea>
                            <i class="fas fa-map-marker-alt" style="top: 25px;"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Joining Date</label>
                        <div class="input-wrapper">
                            <input type="date" name="join_date" value="<?php echo $res_data['join_date']; ?>" required
                                class="form-control">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                    </div>

                    <div class="allocation-box">
                        <p><i class="fas fa-exchange-alt"></i> Unit Allocation & Reallocation</p>
                        <div class="input-wrapper">
                            <select name="new_bed_id" required class="form-control">
                                <?php
                                $current_bed = $conn->query("SELECT beds.id, beds.bed_label, rooms.room_number 
                                                           FROM beds JOIN rooms ON beds.room_id = rooms.id 
                                                           WHERE beds.id = '$old_bed_id'")->fetch_assoc();
                                if ($current_bed) {
                                    echo "<option value='" . $current_bed['id'] . "' selected>Current: Room " . $current_bed['room_number'] . " (" . $current_bed['bed_label'] . ")</option>";
                                }

                                $available_beds = $conn->query("SELECT beds.id, beds.bed_label, rooms.room_number 
                                                              FROM beds JOIN rooms ON beds.room_id = rooms.id 
                                                              WHERE beds.is_occupied = 0 AND rooms.status = 'Active'");
                                while ($bed = $available_beds->fetch_assoc()) {
                                    echo "<option value='" . $bed['id'] . "'>Move to: Room " . $bed['room_number'] . " (" . $bed['bed_label'] . ")</option>";
                                }
                                ?>
                            </select>
                            <i class="fas <?php echo $ICON_ROOMS; ?>"></i>
                        </div>
                    </div>

                    <button type="submit" name="update_res" class="btn-submit">
                        <i class="fas fa-save" style="margin-right:8px;"></i> Update Resident Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>