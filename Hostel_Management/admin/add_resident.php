<?php
include('../includes/db_config.php');

$show_success = false;
$new_hostel_id = "";
$wa_welcome_link = "";
$registered_name = "";

if (isset($_POST['register'])) {
    $last_id_query = $conn->query("SELECT id FROM residents ORDER BY id DESC LIMIT 1");
    $last_id_row = $last_id_query->fetch_assoc();
    $next_id_num = ($last_id_row['id'] ?? 0) + 1;
    $hostel_id = strtoupper(substr($SITE_NAME, 0, 3)) . "-" . str_pad($next_id_num, 4, "0", STR_PAD_LEFT);

    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $aadhar = $conn->real_escape_string($_POST['aadhar_no']);
    $address = $conn->real_escape_string($_POST['address']);
    $bed_id = $conn->real_escape_string($_POST['bed_id']);
    $join_date = $conn->real_escape_string($_POST['join_date']);

    $sql = "INSERT INTO residents (hostel_id, name, phone, aadhar_number, address, bed_id, join_date, status) 
            VALUES ('$hostel_id', '$name', '$phone', '$aadhar', '$address', '$bed_id', '$join_date', 'Active')";

    if ($conn->query($sql) === TRUE) {
        $conn->query("UPDATE beds SET is_occupied = 1 WHERE id = '$bed_id'");
        $new_hostel_id = $hostel_id;
        $registered_name = $name;
        $message = "Welcome to $SITE_NAME, $name! Your Resident ID is $hostel_id. We're glad to have you with us!";
        $wa_welcome_link = "https://api.whatsapp.com/send?phone=91$phone&text=" . urlencode($message);
        $show_success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Resident - <?php echo $SITE_NAME; ?></title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary:
                <?php echo $PRIMARY_COLOR; ?>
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
            max-width: 800px;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .header {
            margin-bottom: 32px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .header p {
            color: var(--text-muted);
            margin-top: 8px;
            font-size: 14px;
        }

        /* Form Styling */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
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

        .form-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
            transition: all 0.2s;
        }

        .input-wrapper {
            position: relative;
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
            min-height: 100px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 14px;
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

        .hostel-id-display {
            background: #f1f5f9;
            padding: 12px 24px;
            border-radius: 12px;
            font-family: monospace;
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            display: inline-block;
            margin: 15px 0 30px 0;
            letter-spacing: 2px;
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

        .btn-link {
            display: block;
            margin-top: 25px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-link:hover {
            color: var(--primary);
        }
    </style>

    <script>
        function fetchBeds(roomId) {
            let bedSelect = document.getElementById("bed_select");
            if (roomId == "") {
                bedSelect.innerHTML = "<option value=''>-- Select Room First --</option>";
                return;
            }

            bedSelect.disabled = true;
            let formData = new FormData();
            formData.append('room_id', roomId);

            fetch('get_available_beds.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    bedSelect.innerHTML = data;
                    bedSelect.disabled = false;
                });
        }
    </script>
</head>

<body>
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="container">

            <?php if ($show_success): ?>
                <div class="card success-card">
                    <div class="success-icon"><i class="fas fa-check"></i></div>
                    <h2>Registration Successful!</h2>
                    <p style="color:var(--text-muted);">New resident <strong><?php echo $registered_name; ?></strong> has
                        been allocated:</p>
                    <div class="hostel-id-display"><?php echo $new_hostel_id; ?></div>

                    <div>
                        <a href="<?php echo $wa_welcome_link; ?>" target="_blank" class="btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> Send Welcome Message
                        </a>
                    </div>

                    <a href="manage_residents.php" class="btn-link">
                        <i class="fas fa-arrow-left"></i> Back to Resident Directory
                    </a>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="header">
                        <h2>Register Resident</h2>
                        <p>Onboard a new guest by filling out the details below.</p>
                    </div>

                    <form method="POST">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <div class="input-wrapper">
                                    <input type="text" name="name" placeholder="E.g. John Doe" required
                                        class="form-control">
                                    <i class="fas <?php echo $ICON_RESIDENTS; ?>"></i>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Contact</label>
                                <div class="input-wrapper">
                                    <input type="text" name="phone" placeholder="10 Digit Number" required
                                        class="form-control">
                                    <i class="fas fa-phone"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Aadhar Card Identification</label>
                            <div class="input-wrapper">
                                <input type="text" name="aadhar_no" placeholder="12 Digit Aadhar Number" pattern="[0-9]{12}"
                                    maxlength="12" required class="form-control">
                                <i class="fas fa-id-card"></i>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Permanent Address</label>
                            <div class="input-wrapper">
                                <textarea name="address" placeholder="Complete Registered Address" required
                                    class="form-control"></textarea>
                                <i class="fas fa-home" style="top: 25px;"></i>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Room Allocation</label>
                                <div class="input-wrapper">
                                    <select onchange="fetchBeds(this.value)" required class="form-control">
                                        <option value="">-- Select Room --</option>
                                        <?php
                                        $rooms = $conn->query("SELECT id, room_number FROM rooms ORDER BY room_number ASC");
                                        while ($r = $rooms->fetch_assoc()) {
                                            echo "<option value='" . $r['id'] . "'>Room " . $r['room_number'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <i class="fas fa-door-closed"></i>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Bed Assignment</label>
                                <div class="input-wrapper">
                                    <select id="bed_select" name="bed_id" required class="form-control">
                                        <option value="">-- Select Room First --</option>
                                    </select>
                                    <i class="fas <?php echo $ICON_ROOMS; ?>"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Joining Date</label>
                            <div class="input-wrapper">
                                <input type="date" name="join_date" value="<?php echo date('Y-m-d'); ?>" required
                                    class="form-control">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn-submit">
                            Confirm Registration & Save
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>