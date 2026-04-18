<?php
include('../includes/db_config.php');

$error = "";

if (isset($_POST['login'])) {
    $user = trim($conn->real_escape_string($_POST['username']));
    $pass = trim($conn->real_escape_string($_POST['password']));

    // Simple direct match query
    $result = $conn->query("SELECT * FROM admin WHERE username='$user' AND password='$pass'");

    if ($result->num_rows === 1) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Login | <?php echo $SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary:
                <?php echo $PRIMARY_COLOR; ?>
            ;
            --secondary:
                <?php echo $SECONDARY_COLOR; ?>
            ;
            --bg: #f8fafc;
            --text: #1e293b;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: var(--bg);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
            background-image:
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.05) 0px, transparent 50%);
        }

        .login-card {
            background: white;
            padding: 50px 40px;
            border-radius: 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .logo-box {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: white;
            font-size: 28px;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        h2 {
            font-weight: 800;
            color: var(--text);
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        p.subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .error-msg {
            color: #ef4444;
            font-size: 14px;
            font-weight: 500;
            background: #fef2f2;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 24px;
            border: 1px solid #fee2e2;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            font-size: 15px;
            transition: all 0.2s;
            outline: none;
            background: #fdfdfd;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            background: white;
        }

        button {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            margin-top: 10px;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.15);
        }

        button:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.25);
        }

        .back-link {
            display: block;
            margin-top: 30px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--primary);
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="logo-box">
            <i class="fas fa-lock"></i>
        </div>
        <h2>Portal Login</h2>
        <p class="subtitle">Secure management for <?php echo $SITE_NAME; ?></p>

        <?php if ($error): ?>
            <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Admin User</label>
                <input type="text" name="username" placeholder="Enter username" required autofocus>
            </div>

            <div class="form-group">
                <label>Access Key</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit" name="login">Sign In <i class="fas fa-arrow-right"
                    style="margin-left: 5px; font-size: 14px;"></i></button>
        </form>

    </div>
</body>

</html>