<?php
include('db.php');
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'Barangay Captain') {
    header("Location: login.php");
    exit();
}

$total_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents"))['count'] ?: 0;
$total_house = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM households"))['count'] ?: 0;
$total_seniors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents WHERE age >= 60"))['count'] ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Captain Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        :root { --sidebar-navy: #1e293b; --accent-blue: #2563eb; --logo-orange: #ff9800; }
        
        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; background: #eef2f6; height: 100vh; overflow: hidden; }
        
        /* Sidebar Styling */
        .sidebar { width: 280px; background: var(--sidebar-navy); color: white; display: flex; flex-direction: column; transition: width 0.3s ease; height: 100vh; }
        .sidebar.collapsed { width: 85px; }
        
        .sidebar-header { padding: 20px 15px; display: flex; align-items: center; gap: 10px; height: 50px; }
        .sidebar.collapsed .sidebar-header { justify-content: center; }
        
        .brand-text { white-space: nowrap; }
        .brand-text b { display: block; font-size: 18px; }
        .brand-text span { font-size: 12px; color: #94a3b8; }
        
        /* Centering the toggle icon when collapsed */
        .toggle-container { margin-left: auto; display: flex; justify-content: center; align-items: center; }
        .sidebar.collapsed .toggle-container { margin-left: 0; width: 100%; }
        .toggle-icon { cursor: pointer; color: white; font-size: 20px; }
        
        .sidebar.collapsed .brand-text, .sidebar.collapsed .brand-logo-container { display: none; }
        
        .nav-menu { padding: 0 15px; }
        .nav-item { display: flex; align-items: center; padding: 15px; color: #cbd5e1; text-decoration: none; border-radius: 12px; margin-bottom: 5px; font-weight: 500; }
        .nav-item i { font-size: 20px; min-width: 35px; }
        .nav-item.active { background: var(--accent-blue); color: white; }
        .sidebar.collapsed .nav-text { display: none; }
        
        /* Main Container */
        .main-container { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
        .top-header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        
        /* Filter Section */
        .filter-section { background: white; padding: 15px 25px; display: flex; flex-direction: column; gap: 10px; border-bottom: 1px solid #e2e8f0; }
        .controls { display: flex; gap: 10px; align-items: center; }
        input, select { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: 'Inter', sans-serif; }
        
        .user-pill { display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 8px 16px; border: 1px solid #e2e8f0; border-radius: 12px; background: #ffffff; }
        .avatar-circle { width: 40px; height: 40px; background: var(--accent-blue); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .logout-dropdown { display: none; position: absolute; top: 80px; right: 30px; background: white; border: 1px solid #e2e8f0; border-radius: 8px; width: 180px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); z-index: 100; }
        .logout-dropdown.show { display: block; }
        .logout-btn { padding: 12px; color: #ef4444; text-decoration: none; display: block; text-align: center; font-weight: bold; }
        
        .content-body { padding: 25px; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand-logo-container"><i class="fa-solid fa-house" style="color:var(--logo-orange)"></i></div>
        <div class="brand-text"><b>Residents</b><span>Profiling System</span></div>
        <div class="toggle-container">
            <i class="fa-solid fa-xmark toggle-icon" id="toggleBtn" onclick="toggleSidebar()"></i>
        </div>
    </div>
    <nav class="nav-menu">
        <a href="#" class="nav-item active"><i class="fa-solid fa-table-cells-large"></i><span class="nav-text">Dashboard</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-users"></i><span class="nav-text">Residents</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-file-lines"></i><span class="nav-text">Report</span></a>
        <a href="#" class="nav-item"><i class="fa-solid fa-gears"></i><span class="nav-text">Settings</span></a>
    </nav>
</div>

<div class="main-container">
    <header class="top-header">
        <div>
            <h2 style="margin:0; font-size: 20px;">Dashboard</h2>
            <small style="color:#64748b;">Date of Survey: <?php echo date('F j, Y'); ?></small>
        </div>
        
        <div class="user-pill" onclick="toggleLogout()">
            <div class="avatar-circle"><i class="fa-solid fa-user"></i></div>
            <div><b>Captain</b><div style="font-size: 12px; color: #64748b;">Barangay Captain</div></div>
            <i class="fa-solid fa-chevron-down" style="color:#64748b; font-size: 12px; margin-left: 5px;"></i>
        </div>
        
        <div class="logout-dropdown" id="logoutDropdown">
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </header>

    <div class="filter-section">
        <div class="controls">
            <input type="text" placeholder="Search residents...">
            <select>
                <option>Category</option>
                <option>Purok</option>
                <option>4Ps Members</option>
                <option>PWD</option>
            </select>
            <a href="#" style="background:#dc2626; color:white; padding:8px 15px; border-radius:6px; text-decoration:none; font-size:14px;">Export PDF</a>
        </div>
    </div>

    <div class="content-body">
        <div class="stats-grid">
            <div class="stat-card"><p>Total Residents</p><h2><?php echo number_format($total_res); ?></h2></div>
            <div class="stat-card"><p>Total Households</p><h2><?php echo number_format($total_house); ?></h2></div>
            <div class="stat-card"><p>Senior Citizens</p><h2><?php echo number_format($total_seniors); ?></h2></div>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const icon = document.getElementById('toggleBtn');
        sidebar.classList.toggle('collapsed');
        icon.classList.toggle('fa-xmark');
        icon.classList.toggle('fa-bars');
    }
    function toggleLogout() {
        document.getElementById('logoutDropdown').classList.toggle('show');
    }
</script>
</body>
</html>