<?php include('../includes/db_config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Room - <?php echo $SITE_NAME; ?></title>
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
            padding: 60px 40px;
            display: flex;
            justify-content: center;
        }

        .form-container {
            width: 100%;
            max-width: 600px;
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .form-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .form-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text-main);
        }

        .form-header p {
            margin: 8px 0 0;
            color: var(--text-muted);
            font-size: 14px;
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

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-top: 24px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 18px;
        }
    </style>

    <script>
        function updateCapacity(type) {
            const capInput = document.getElementById('capacity');
            if (type === 'Single') capInput.value = 1;
            else if (type === 'Double') capInput.value = 2;
            else if (type === 'Triple') capInput.value = 3;
            else if (type === 'Four-Sharing') capInput.value = 4;
        }
    </script>
</head>

<body>

    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h1>Add New Room</h1>
                <p>Configure room details and auto-generate beds.</p>
            </div>

            <form method="POST">
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Room Number</label>
                        <div class="input-wrapper">
                            <input type="text" name="room_no" placeholder="e.g. 101" required class="form-control">
                            <i class="fas fa-hashtag"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Room Type</label>
                        <div class="input-wrapper">
                            <select name="type" onchange="updateCapacity(this.value)" class="form-control">
                                <option value="Single">Single</option>
                                <option value="Double">Double</option>
                                <option value="Triple">Triple</option>
                                <option value="Four-Sharing">Four-Sharing</option>
                            </select>
                            <i class="fas <?php echo $ICON_ROOMS; ?>"></i>
                        </div>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Total Beds (Capacity)</label>
                        <div class="input-wrapper">
                            <input type="number" id="capacity" name="capacity" value="1" required class="form-control">
                            <i class="fas <?php echo $ICON_ROOMS; ?>"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Price per Bed (₹)</label>
                        <div class="input-wrapper">
                            <input type="number" name="price" placeholder="5000" required class="form-control">
                            <i class="fas fa-indian-rupee-sign"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    <span>Save Room & Generate Beds</span>
                </button>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                $room_no = $conn->real_escape_string($_POST['room_no']);
                $type = $_POST['type'];
                $capacity = (int) $_POST['capacity'];
                $price = $_POST['price'];

                // Check if Room Number exists
                $check = $conn->query("SELECT id FROM rooms WHERE room_number = '$room_no'");
                if ($check->num_rows > 0) {
                    echo "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> Error: Room $room_no already exists!</div>";
                } else {
                    $sql_room = "INSERT INTO rooms (room_number, type, capacity, price) VALUES ('$room_no', '$type', '$capacity', '$price')";

                    if ($conn->query($sql_room) === TRUE) {
                        $room_id = $conn->insert_id;

                        for ($i = 1; $i <= $capacity; $i++) {
                            $bed_label = "Bed " . $i;
                            $conn->query("INSERT INTO beds (room_id, bed_label, is_occupied) VALUES ('$room_id', '$bed_label', 0)");
                        }

                        echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Success: Room $room_no for $capacity beds created!</div>";
                        echo "<script>setTimeout(() => { window.location.href='manage_rooms.php'; }, 2000);</script>";
                    } else {
                        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
                    }
                }
            }
            ?>
        </div>
    </div>
</body>

</html>