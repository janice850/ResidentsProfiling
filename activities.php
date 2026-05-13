<?php 
include('db.php');
session_start();

$allowed_roles = ['Captain', 'Admin', 'Secretary'];
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: login.php");
    exit();
}

// Fetch Activities with a count of how many residents have already received assistance
$query = "SELECT a.*, 
          (SELECT COUNT(*) FROM activity_participants ap WHERE ap.activity_id = a.id) as beneficiary_count 
          FROM activities a ORDER BY a.id DESC";
$result = mysqli_query($conn, $query);

$user_role = $_SESSION['role'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities - Profiling System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --sidebar-navy: #1e293b; 
            --accent-blue: #2563eb; 
            --accent-green: #10b981;
            --logo-orange: #ff9800; 
            --text-gray: #64748b; 
        }

        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; height: 100vh; background: #eef2f6; overflow: hidden; }
        
        /* --- SIDEBAR --- */
        .sidebar { width: 300px; background: var(--sidebar-navy); color: white; display: flex; flex-direction: column; transition: width 0.3s ease; position: relative; flex-shrink: 0; }
        .sidebar.collapsed { width: 100px; }
        .sidebar-header { padding: 25px 20px; display: flex; align-items: center; height: 100px; }
        
        .brand-group { display: flex; align-items: center; transition: opacity 0.2s; }
        .brand-logo-container { border: 3px solid var(--logo-orange); border-radius: 10px; width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .brand-logo-container i { color: var(--logo-orange); font-size: 30px; }
        .brand-text { margin-left: 15px; white-space: nowrap; }
        .brand-text b { display: block; font-size: 20px; color: white; }
        .brand-text span { color: #94a3b8; font-size: 14px; }
        
        .toggle-icon { cursor: pointer; color: #64748b; font-size: 28px; transition: 0.3s; margin-left: auto; }
        .sidebar.collapsed .brand-group { display: none; }
        .sidebar.collapsed .sidebar-header { justify-content: center; padding: 25px 0; }
        .sidebar.collapsed .toggle-icon { margin-left: 0; color: white; font-size: 32px; }

        .nav-menu { padding: 30px 15px; flex-grow: 1; }
        .nav-item { display: flex; align-items: center; padding: 18px 20px; color: #cbd5e1; text-decoration: none; border-radius: 15px; margin-bottom: 15px; font-weight: 600; transition: 0.2s; }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--accent-blue); color: white; }
        .nav-item i { font-size: 22px; min-width: 45px; text-align: center; }
        .nav-text { margin-left: 10px; }
        .sidebar.collapsed .nav-text { display: none; }
        .sidebar.collapsed .nav-item { justify-content: center; padding: 18px 0; }

        /* --- MAIN CONTAINER & TOP HEADER --- */
        .main-container { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
        .top-header { background: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; position: relative; }
        
        .user-profile-container { position: relative; }
        .user-pill { display: flex; align-items: center; background: #f8fafc; padding: 8px 15px; border-radius: 12px; border: 1px solid #e2e8f0; cursor: pointer; }
        .avatar { background: var(--accent-blue); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        
        /* --- LOGOUT DROPDOWN --- */
        .logout-dropdown { position: absolute; top: 110%; right: 0; background: white; border: 1px solid #e2e8f0; border-radius: 12px; width: 220px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); display: none; z-index: 100; overflow: hidden; }
        .logout-dropdown.show { display: block; }
        .dropdown-header { padding: 15px; text-align: center; border-bottom: 1px solid #f1f5f9; color: #64748b; font-size: 14px; }
        .dropdown-header b { display: block; color: #1e293b; margin-top: 4px; font-size: 16px; }
        .logout-btn { display: flex; align-items: center; justify-content: center; gap: 12px; padding: 20px; color: #ef4444; text-decoration: none; font-weight: 600; font-size: 16px; }

        /* --- PAGE CONTENT --- */
        .content-body { padding: 30px; }
        .panel { background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 18px 15px; border-bottom: 2px solid #f1f5f9; color: var(--text-gray); font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 18px 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #334155; }
        
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: #f1f5f9; color: var(--text-gray); display: inline-flex; align-items: center; gap: 5px; }
        .badge-success { background: #dcfce7; color: #166534; }
        
        .btn-add { background: var(--accent-blue); color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-add:hover { opacity: 0.9; transform: translateY(-1px); }
        
        .action-link { text-decoration: none; font-weight: 600; font-size: 13px; margin-right: 15px; display: inline-flex; align-items: center; gap: 4px; }
        .link-blue { color: var(--accent-blue); }
        .link-green { color: var(--accent-green); }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand-group" id="brandGroup">
            <div class="brand-logo-container"><i class="fa-solid fa-house"></i></div>
            <div class="brand-text"><b>Profiling</b><span>System</span></div>
        </div>
        <i class="fa-solid fa-xmark toggle-icon" id="toggleBtn" onclick="toggleSidebar()"></i>
    </div>
    <nav class="nav-menu">
        <a href="secretary_dashboard.php" class="nav-item"><i class="fa-solid fa-table-cells-large"></i><span class="nav-text">Dashboard</span></a>
        <a href="residents.php" class="nav-item"><i class="fa-solid fa-users"></i><span class="nav-text">Residents</span></a>
        <a href="activities.php" class="nav-item active"><i class="fa-solid fa-clock-rotate-left"></i><span class="nav-text">Activities</span></a>
        <a href="settings.php" class="nav-item"><i class="fa-solid fa-gears"></i><span class="nav-text">Settings</span></a>
    </nav>
</div>

<div class="main-container">
    <header class="top-header">
        <div>
            <h2 style="margin:0; color: #1e293b;">Barangay Activities</h2>
            <p style="margin:0; color: var(--text-gray);">Manage programs and track assistance distribution</p>
        </div>

        <div class="user-profile-container">
            <div class="user-pill" onclick="toggleLogout()">
                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                <div style="line-height: 1.2; margin-left: 15px; margin-right: 15px;">
                    <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($user_role); ?></div>
                    <div style="color:#64748b; font-size: 13px;">Authorized Personnel</div>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 12px; color: #94a3b8;"></i>
            </div>
            
            <div class="logout-dropdown" id="logoutDropdown">
                <div class="dropdown-header">Signed in as<br><b><?php echo htmlspecialchars($user_role); ?></b></div>
                <a href="logout.php" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <div class="content-body">
        <div class="panel">
            <div style="display:flex; justify-content: space-between; align-items:center;">
                <h3 style="margin:0; color: #1e293b;">Activity Monitoring</h3>
                <a href="add_activity.php" class="btn-add"><i class="fa-solid fa-plus"></i> New Activity</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Activity Details</th>
                        <th>Date</th>
                        <th>Beneficiaries</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <strong style="display:block; color: #1e293b;"><?php echo htmlspecialchars($row['activity_name'] ?? $row['title'] ?? 'N/A'); ?></strong>
                                <small style="color: var(--text-gray);"><?php echo htmlspecialchars($row['description'] ?? 'No description provided'); ?></small>
                            </td>
                            
                            <td>
                                <span style="display:inline-flex; align-items:center; gap:5px;">
                                    <i class="fa-regular fa-calendar" style="color: var(--accent-blue);"></i>
                                    <?php 
                                        $date_val = $row['activity_date'] ?? $row['date'] ?? null;
                                        echo ($date_val) ? date('M d, Y', strtotime($date_val)) : 'TBA';
                                    ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge <?php echo ($row['beneficiary_count'] > 0) ? 'badge-success' : ''; ?>">
                                    <i class="fa-solid fa-people-group"></i> <?php echo $row['beneficiary_count']; ?> Given
                                </span>
                            </td>
                            
                            <td>
                                <a href="manage_beneficiaries.php?id=<?php echo $row['id']; ?>" class="action-link link-green">
                                    <i class="fa-solid fa-clipboard-check"></i> Mark Aid
                                </a>
                                <a href="edit_activity.php?id=<?php echo $row['id']; ?>" class="action-link link-blue">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 50px; color: var(--text-gray);">No activities found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // SIDEBAR TOGGLE (Consistent with settings.php)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const icon = document.getElementById('toggleBtn');
        sidebar.classList.toggle('collapsed');
        
        if (sidebar.classList.contains('collapsed')) {
            localStorage.setItem('sidebar-collapsed', 'true');
            icon.classList.replace('fa-xmark', 'fa-bars');
        } else {
            localStorage.setItem('sidebar-collapsed', 'false');
            icon.classList.replace('fa-bars', 'fa-xmark');
        }
    }

    // Initialize sidebar state on page load
    document.addEventListener("DOMContentLoaded", function() {
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('toggleBtn').classList.replace('fa-xmark', 'fa-bars');
        }
    });

    // LOGOUT DROPDOWN
    function toggleLogout() {
        document.getElementById('logoutDropdown').classList.toggle('show');
    }

    // Close dropdown when clicking outside
    window.onclick = function(event) {
        if (!event.target.closest('.user-profile-container')) {
            const dropdown = document.getElementById('logoutDropdown');
            if (dropdown && dropdown.classList.contains('show')) {
                dropdown.classList.remove('show');
            }
        }
    }
</script>
</body>
</html>