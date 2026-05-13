<?php
include('db.php');
session_start();

// Restriction: Only Secretary can access
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'Secretary') {
    header("Location: login.php");
    exit();
}

/** SYSTEM CALCULATED DATA **/

// 1. Get the filter from the URL (Classification)
$filter = $_GET['category'] ?? 'All';
$where_clause = "1=1";

// 2. Apply dynamic filtering based on classification
if ($filter !== 'All') {
    $cat = mysqli_real_escape_string($conn, $filter);
    if ($cat == 'Senior Citizen') $where_clause = "age >= 60";
    elseif ($cat == 'Minor')      $where_clause = "age <= 17";
    elseif ($cat == 'Voters')     $where_clause = "is_voter = 1";
    elseif ($cat == 'Solo Parent')$where_clause = "is_solo = 1";
    elseif ($cat == '4ps')         $where_clause = "is_4ps = 1";
    elseif ($cat == 'PWD')         $where_clause = "is_pwd = 1";
}

// Total Residents (Filtered by selection)
$total_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents WHERE $where_clause"))['count'] ?? 0;
$total_house = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM households WHERE status = 'Active'"))['count'] ?? 0;

// Age Group Calculations (Filtered by selection)
$child_c  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents WHERE age <= 12 AND $where_clause"))['count'] ?? 0;
$teen_c   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents WHERE age BETWEEN 13 AND 19 AND $where_clause"))['count'] ?? 0;
$adult_c  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents WHERE age BETWEEN 20 AND 59 AND $where_clause"))['count'] ?? 0;
$senior_c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM residents WHERE age >= 60 AND $where_clause"))['count'] ?? 0;

// Dynamic Logs check
$activities_query = mysqli_query($conn, "SELECT action, created_at FROM logs ORDER BY created_at DESC LIMIT 5");

function getPercent($val, $total) {
    return ($total > 0) ? round(($val / $total) * 100, 1) : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secretary Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-navy: #1e293b;
            --accent-blue: #2563eb;
            --logo-orange: #ff9800;
        }
        
        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; background: #eef2f6; height: 100vh; overflow: hidden; }
        
        /* SIDEBAR CONSISTENCY */
        .sidebar { width: 300px; background: var(--sidebar-navy); color: white; display: flex; flex-direction: column; transition: width 0.3s ease; position: relative; flex-shrink: 0; }
        .sidebar.collapsed { width: 100px; }
        .sidebar-header { padding: 25px 20px; display: flex; align-items: center; position: relative; height: 100px; justify-content: flex-start; }
        
        .brand-group { display: flex; align-items: center; transition: opacity 0.2s; }
        .brand-logo-container { border: 3px solid var(--logo-orange); border-radius: 10px; width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .brand-logo-container i { color: var(--logo-orange); font-size: 30px; }
        .brand-text { margin-left: 15px; white-space: nowrap; }
        .brand-text b { display: block; font-size: 20px; line-height: 1.1; color: white; }
        .brand-text span { color: #94a3b8; font-size: 14px; }
        .toggle-icon { cursor: pointer; color: #64748b; font-size: 28px; transition: 0.3s; margin-left: auto; }

        .sidebar.collapsed .brand-group { display: none; }
        .sidebar.collapsed .sidebar-header { justify-content: center; padding: 25px 0; }
        .sidebar.collapsed .toggle-icon { margin-left: 0; color: white; font-size: 32px; }

        .nav-menu { padding: 30px 15px; flex-grow: 1; }
        .nav-item { display: flex; align-items: center; padding: 18px 20px; color: #cbd5e1; text-decoration: none; border-radius: 15px; margin-bottom: 15px; transition: 0.2s; }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--accent-blue); color: white; }
        .nav-item i { font-size: 22px; min-width: 45px; text-align: center; }
        .nav-text { font-size: 16px; font-weight: 600; margin-left: 10px; }
        .sidebar.collapsed .nav-text { display: none; }
        .sidebar.collapsed .nav-item { justify-content: center; padding: 18px 0; }

        .main-container { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
        .top-header { background: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        
        .user-profile-container { position: relative; }
        .user-pill { display: flex; align-items: center; background: #f8fafc; padding: 8px 15px; border-radius: 12px; border: 1px solid #e2e8f0; cursor: pointer; }
        .avatar { background: var(--accent-blue); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .logout-dropdown { position: absolute; top: 110%; right: 0; background: white; border: 1px solid #e2e8f0; border-radius: 12px; width: 220px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); display: none; z-index: 100; overflow: hidden; }
        .logout-dropdown.show { display: block; }
        .dropdown-header { padding: 15px; text-align: center; border-bottom: 1px solid #f1f5f9; color: #64748b; font-size: 14px; }
        .dropdown-header b { display: block; color: #1e293b; margin-top: 4px; font-size: 16px; }
        .logout-btn { display: flex; align-items: center; justify-content: center; gap: 12px; padding: 20px; color: #ef4444; text-decoration: none; font-weight: 600; font-size: 16px; }

        .content-body { padding: 30px; }
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; position: relative; }
        .stat-card p { font-size: 14px; font-weight: 600; color: #64748b; margin: 0; }
        .stat-card h2 { font-size: 32px; margin: 10px 0 5px 0; color: #1e293b; }
        .stat-card .card-icon { position: absolute; top: 30px; right: 30px; font-size: 28px; color: #cbd5e1; }

        .dashboard-main-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 25px; }
        .panel { background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; }
        .panel h3 { font-size: 18px; margin-bottom: 5px; }
        .bar-bg { background: #e2e8f0; height: 10px; border-radius: 10px; overflow: hidden; margin: 10px 0 20px 0; }
        .bar-fill { height: 100%; transition: width 0.5s; border-radius: 10px; }
        .activity-item { border-left: 3px solid #e2e8f0; padding-left: 20px; padding-bottom: 25px; position: relative; }
        .activity-item::before { content: ""; position: absolute; left: -9px; top: 0; width: 15px; height: 15px; background: var(--accent-blue); border-radius: 50%; }
        
        .filter-select { padding: 10px; border-radius: 10px; border: 1px solid #e2e8f0; font-family: inherit; font-weight: 500; color: #1e293b; outline: none; }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand-group" id="brandGroup">
            <div class="brand-logo-container"><i class="fa-solid fa-house"></i></div>
            <div class="brand-text"><b>Residents</b><span>Profiling System</span></div>
        </div>
        <i class="fa-solid fa-xmark toggle-icon" id="toggleBtn" onclick="toggleSidebar()"></i>
    </div>
    
    <nav class="nav-menu">
        <a href="secretary_dashboard.php" class="nav-item active"><i class="fa-solid fa-table-cells-large"></i><span class="nav-text">Dashboard</span></a>
        <a href="residents.php" class="nav-item"><i class="fa-solid fa-users"></i><span class="nav-text">Residents</span></a>
        <a href="activities.php" class="nav-item"><i class="fa-solid fa-clock-rotate-left"></i><span class="nav-text">Activities</span></a>
        <a href="settings.php" class="nav-item"><i class="fa-solid fa-gears"></i><span class="nav-text">Settings</span></a>
    </nav>
</div>

<div class="main-container">
    <header class="top-header">
        <div>
            <h2 style="margin:0;">Dashboard</h2>
            <p style="margin:0; color:#64748b;">Secretary Overview</p>
        </div>

        <div style="display: flex; align-items: center; gap: 20px;">
            <form method="GET" id="filterForm">
                <select name="category" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="All" <?php if($filter == 'All') echo 'selected'; ?>>All Residents</option>
                    <option value="Senior Citizen" <?php if($filter == 'Senior Citizen') echo 'selected'; ?>>Seniors Only</option>
                    <option value="Minor" <?php if($filter == 'Minor') echo 'selected'; ?>>Minors Only</option>
                    <option value="PWD" <?php if($filter == 'PWD') echo 'selected'; ?>>PWD Only</option>
                    <option value="Voters" <?php if($filter == 'Voters') echo 'selected'; ?>>Voters Only</option>
                </select>
            </form>

            <div class="user-profile-container">
                <div class="user-pill" onclick="toggleLogout()">
                    <div class="avatar"><i class="fa-solid fa-user"></i></div>
                    <div style="line-height: 1.2; margin-left: 15px; margin-right: 15px;">
                        <div style="font-weight: 600; font-size: 15px;">Secretary</div>
                        <div style="color:#64748b; font-size: 13px;">Barangay Secretary</div>
                    </div>
                    <i class="fa-solid fa-chevron-down" style="font-size: 12px; color: #94a3b8;"></i>
                </div>
                
                <div class="logout-dropdown" id="logoutDropdown">
                    <div class="dropdown-header">Signed in as<br><b>Secretary</b></div>
                    <a href="logout.php" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="content-body">
        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Residents (<?php echo $filter; ?>)</p>
                <h2><?php echo number_format($total_res); ?></h2>
                <i class="fa-solid fa-user card-icon"></i>
            </div>
            <div class="stat-card">
                <p>Total Households</p>
                <h2><?php echo number_format($total_house); ?></h2>
                <i class="fa-solid fa-house-chimney card-icon"></i>
            </div>
        </div>

        <div class="dashboard-main-grid">
            <div class="panel">
                <h3>Population Overview</h3>
                <p style="color:#64748b; font-size: 14px; margin-bottom: 25px;">Stat breakdown for: <b><?php echo $filter; ?></b></p>
                
                <div style="display:flex; justify-content:space-between; font-size: 14px; font-weight: 600;"><span>Children (0-12)</span> <span><?php echo $child_c; ?></span></div>
                <div class="bar-bg"><div class="bar-fill" style="width: <?php echo getPercent($child_c, $total_res); ?>%; background: #4f46e5;"></div></div>

                <div style="display:flex; justify-content:space-between; font-size: 14px; font-weight: 600;"><span>Teenagers (13-19)</span> <span><?php echo $teen_c; ?></span></div>
                <div class="bar-bg"><div class="bar-fill" style="width: <?php echo getPercent($teen_c, $total_res); ?>%; background: #8b5cf6;"></div></div>

                <div style="display:flex; justify-content:space-between; font-size: 14px; font-weight: 600;"><span>Adults (20-59)</span> <span><?php echo $adult_c; ?></span></div>
                <div class="bar-bg"><div class="bar-fill" style="width: <?php echo getPercent($adult_c, $total_res); ?>%; background: #10b981;"></div></div>

                <div style="display:flex; justify-content:space-between; font-size: 14px; font-weight: 600;"><span>Seniors (60+)</span> <span><?php echo $senior_c; ?></span></div>
                <div class="bar-bg"><div class="bar-fill" style="width: <?php echo getPercent($senior_c, $total_res); ?>%; background: #f97316;"></div></div>
            </div>

            <div class="panel">
                <h3>Recent Activities</h3>
                <p style="color:#64748b; font-size: 14px; margin-bottom: 25px;">Latest system updates</p>
                <?php if($activities_query && mysqli_num_rows($activities_query) > 0): ?>
                    <?php while($log = mysqli_fetch_assoc($activities_query)): ?>
                        <div class="activity-item">
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($log['action']); ?></div>
                            <small style="color:#64748b;"><?php echo date('h:i A', strtotime($log['created_at'])); ?></small>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color:#64748b;">No recent activities found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const icon = document.getElementById('toggleBtn');
        sidebar.classList.toggle('collapsed');
        if (sidebar.classList.contains('collapsed')) {
            icon.classList.replace('fa-xmark', 'fa-bars');
            localStorage.setItem('sidebar-collapsed', 'true');
        } else {
            icon.classList.replace('fa-bars', 'fa-xmark');
            localStorage.setItem('sidebar-collapsed', 'false');
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('toggleBtn').classList.replace('fa-xmark', 'fa-bars');
        }
    });

    function toggleLogout() {
        document.getElementById('logoutDropdown').classList.toggle('show');
    }

    window.onclick = function(e) {
        if (!e.target.closest('.user-profile-container')) {
            const dropdown = document.getElementById('logoutDropdown');
            if (dropdown && dropdown.classList.contains('show')) {
                dropdown.classList.remove('show');
            }
        }
    }
</script>
</body>
</html>