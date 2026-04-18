<?php include('../includes/db_config.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Expenses</title>
</head>
<body style="margin: 0; font-family: sans-serif;">

    <?php include('../includes/sidebar.php'); ?>

    <div style="margin-left: 260px; padding: 40px;">
        <h1>Hostel Expenses</h1>
        
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; max-width: 500px; margin-bottom: 30px;">
            <h3>Log New Expense</h3>
            <form method="POST">
                <label>Description:</label><br>
                <input type="text" name="desc" placeholder="e.g. Electricity Bill" required style="width: 100%; padding: 10px; margin: 10px 0;"><br>

                <label>Amount (₹):</label><br>
                <input type="number" name="amount" placeholder="e.g. 1500" required style="width: 100%; padding: 10px; margin: 10px 0;"><br>

                <label>Date:</label><br>
                <input type="date" name="e_date" value="<?php echo date('Y-m-d'); ?>" required style="width: 100%; padding: 10px; margin: 10px 0;"><br>

                <button type="submit" name="add_expense" style="background: #e67e22; color: white; padding: 12px 20px; border: none; cursor: pointer; width: 100%;">Save Expense</button>
            </form>
        </div>

        <?php
        if(isset($_POST['add_expense'])) {
            $desc = $conn->real_escape_string($_POST['desc']);
            $amt = $_POST['amount'];
            $date = $_POST['e_date'];

            $sql = "INSERT INTO expenses (description, amount, date) VALUES ('$desc', '$amt', '$date')";
            
            if($conn->query($sql) === TRUE) {
                echo "<p style='color:green;'>Expense recorded successfully!</p>";
            } else {
                echo "Error: " . $conn->error;
            }
        }
        ?>

        <h3>Recent Spending</h3>
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <tr style="background: #f4f4f4;">
                <th style="padding: 10px;">Date</th>
                <th style="padding: 10px;">Description</th>
                <th style="padding: 10px;">Amount</th>
            </tr>
            <?php
            $history = $conn->query("SELECT * FROM expenses ORDER BY date DESC LIMIT 10");
            $total_exp = 0;
            while($row = $history->fetch_assoc()) {
                $total_exp += $row['amount'];
                echo "<tr>
                        <td style='padding: 10px;'>".$row['date']."</td>
                        <td style='padding: 10px;'>".$row['description']."</td>
                        <td style='padding: 10px;'>₹".$row['amount']."</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
