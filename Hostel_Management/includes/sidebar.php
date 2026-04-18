<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<!-- Google Fonts & Font Awesome -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --sidebar-bg: #0f172a;
        --sidebar-hover: #1e293b;
        --sidebar-active:
            <?php echo $PRIMARY_COLOR; ?>
        ;
        --sidebar-text: #94a3b8;
        --sidebar-text-active: #ffffff;
        --sidebar-width: 260px;
        --sidebar-accent:
            <?php echo $SECONDARY_COLOR; ?>
        ;
        --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Apply global reset for pages including this sidebar */
    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: #f8fafc;
        color: #1e293b;
    }

    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--sidebar-bg);
        color: var(--sidebar-text);
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        transition: var(--transition);
        border-right: 1px solid rgba(255, 255, 255, 0.05);
    }

    .sidebar-header {
        padding: 32px 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        margin-bottom: 10px;
    }

    .sidebar-header .logo-container {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg,
                <?php echo $PRIMARY_COLOR; ?>
                0%,
                <?php echo $SECONDARY_COLOR; ?>
                100%);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.25);
        transition: var(--transition);
    }

    .sidebar-header:hover .logo-container {
        transform: scale(1.05) rotate(5deg);
    }

    .sidebar-header .logo-container i {
        font-size: 22px;
        color: white;
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: white;
        letter-spacing: -0.5px;
    }

    .sidebar-header small {
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
        margin-top: 2px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sidebar-content {
        padding: 10px 16px;
        flex-grow: 1;
        overflow-y: auto;
    }

    /* Custom Scrollbar */
    .sidebar-content::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar-content::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-content::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }

    .menu-group {
        margin-bottom: 20px;
    }

    .menu-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #475569;
        padding: 0 12px;
        margin-bottom: 8px;
        letter-spacing: 1.2px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        color: var(--sidebar-text);
        text-decoration: none;
        padding: 12px 14px;
        border-radius: 12px;
        margin-bottom: 4px;
        transition: var(--transition);
        font-size: 14px;
        font-weight: 500;
        position: relative;
    }

    .nav-link i {
        margin-right: 12px;
        font-size: 18px;
        width: 24px;
        text-align: center;
        transition: var(--transition);
        opacity: 0.7;
    }

    .nav-link:hover {
        background: var(--sidebar-hover);
        color: white;
    }

    .nav-link:hover i {
        transform: translateX(2px);
        color: var(--sidebar-accent);
        opacity: 1;
    }

    .nav-link.active {
        background: var(--sidebar-accent);
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .nav-link.active i {
        color: white;
        opacity: 1;
    }

    .nav-link.active::after {
        content: '';
        position: absolute;
        right: 10px;
        width: 6px;
        height: 6px;
        background: white;
        border-radius: 50%;
        box-shadow: 0 0 10px white;
    }

    .sidebar-footer {
        padding: 20px 16px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        background: rgba(0, 0, 0, 0.1);
    }

    .logout-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f87171;
        text-decoration: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        background: rgba(239, 68, 68, 0.08);
        transition: var(--transition);
        border: 1px solid rgba(239, 68, 68, 0.1);
    }

    .logout-btn i {
        margin-right: 10px;
        font-size: 16px;
    }

    .logout-btn:hover {
        background: #ef4444;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(239, 68, 68, 0.3);
    }

    /* Badge Style */
    .badge {
        background: rgba(255, 255, 255, 0.1);
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 10px;
        margin-left: auto;
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <i class="fas <?php echo $ICON_DASHBOARD; ?>"></i>
        </div>
        <h2><?php echo $SITE_NAME; ?></h2>
        <small>Property Admin</small>
    </div>

    <div class="sidebar-content">
        <div class="menu-group">
            <p class="menu-label">Analytics</p>
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas <?php echo $ICON_DASHBOARD; ?>"></i> Overview
            </a>
        </div>

        <div class="menu-group">
            <p class="menu-label">Management</p>
            <a href="manage_rooms.php"
                class="nav-link <?php echo ($current_page == 'manage_rooms.php' || $current_page == 'room_details.php' || $current_page == 'add_room.php') ? 'active' : ''; ?>">
                <i class="fas <?php echo $ICON_ROOMS; ?>"></i> Rooms
            </a>
            <a href="manage_residents.php"
                class="nav-link <?php echo ($current_page == 'manage_residents.php') ? 'active' : ''; ?>">
                <i class="fas <?php echo $ICON_RESIDENTS; ?>"></i> Residents
            </a>
            <a href="manage_inquiries.php"
                class="nav-link <?php echo ($current_page == 'manage_inquiries.php') ? 'active' : ''; ?>">
                <i class="fas <?php echo $ICON_INQUIRIES; ?>"></i> Messages
            </a>
        </div>

        <div class="menu-group">
            <p class="menu-label">Financials</p>
            <a href="manage_rents.php"
                class="nav-link <?php echo ($current_page == 'manage_rents.php') ? 'active' : ''; ?>">
                <i class="fas <?php echo $ICON_RENT; ?>"></i> Rent Payments
            </a>
            <a href="manage_expenses.php"
                class="nav-link <?php echo ($current_page == 'manage_expenses.php' || $current_page == 'expenses.php') ? 'active' : ''; ?>">
                <i class="fas <?php echo $ICON_EXPENSES; ?>"></i> Expenses
            </a>
        </div>

        <div class="menu-group">
            <p class="menu-label">Global</p>
            <a href="settings.php" class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
                <i class="fas <?php echo $ICON_SETTINGS; ?>"></i> Settings
            </a>
        </div>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-power-off"></i> Sign Out
        </a>
    </div>
</div>