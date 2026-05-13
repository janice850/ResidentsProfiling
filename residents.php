<?php 
include('db.php');
session_start();

// Strict Role Access
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'Secretary') {
    header("Location: login.php");
    exit();
}

$where = ["1=1"];
$show_archived = isset($_GET['show_archived']) && $_GET['show_archived'] == '1';

// --- SEARCH LOGIC ---
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "(
        households.household_no LIKE '%$search%' OR 
        households.address LIKE '%$search%' OR 
        households.purok LIKE '%$search%' OR
        EXISTS (
            SELECT 1 FROM residents 
            WHERE residents.household_no = households.household_no 
            AND (first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR middle_name LIKE '%$search%' OR CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE '%$search%')
        )
    )";
}

// Category Filtering
if (!empty($_GET['category']) && $_GET['category'] !== 'All') {
    $cat = mysqli_real_escape_string($conn, $_GET['category']);
    if ($cat == 'Senior Citizen') $where[] = "residents.is_senior = 1";
    elseif ($cat == 'Minor')      $where[] = "residents.is_minor = 1";
    elseif ($cat == 'Voters')     $where[] = "residents.is_voter = 1";
    elseif ($cat == 'Solo Parent')$where[] = "residents.is_solo = 1";
    elseif ($cat == '4ps')         $where[] = "residents.is_4ps = 1";
    elseif ($cat == 'PWD')         $where[] = "residents.is_pwd = 1";
}

if ($show_archived) {
    $where[] = "(households.status IN ('Transferred', 'Deceased', 'Archived') OR residents.status = 'Archived')";
} else {
    $where[] = "households.status = 'Active' AND residents.status != 'Archived'";
}

$where_sql = implode(" AND ", $where);

$query = "SELECT households.*, 
          COUNT(DISTINCT residents.id) as total_members,
          (SELECT CONCAT(last_name, ', ', first_name, ', ', middle_name) 
           FROM residents 
           WHERE residents.household_no = households.household_no 
           AND relationship = 'head' 
           LIMIT 1) as head_of_family
          FROM households 
          LEFT JOIN residents ON households.household_no = residents.household_no
          WHERE $where_sql 
          GROUP BY households.id 
          ORDER BY households.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Residents - Profiling System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --sidebar-navy: #1e293b; 
            --accent-blue: #2563eb; 
            --logo-orange: #ff9800;
            --text-gray: #64748b;
        }

        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; height: 100vh; background: #eef2f6; overflow: hidden; }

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
        .nav-item { display: flex; align-items: center; padding: 18px 20px; color: #cbd5e1; text-decoration: none; border-radius: 15px; margin-bottom: 15px; font-weight: 600; }
        .nav-item.active { background: var(--accent-blue); color: white; }
        .nav-item i { font-size: 24px; min-width: 50px; text-align: center; }
        .nav-text { margin-left: 15px; }
        
        .sidebar.collapsed .nav-text { display: none; }
        .sidebar.collapsed .nav-item { justify-content: center; padding: 18px 0; }

        .main-container { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
        .top-header { background: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        
        /* LOGOUT DROPDOWN CONSISTENCY */
        .user-profile-container { position: relative; }
        .user-pill { display: flex; align-items: center; background: #f8fafc; padding: 8px 15px; border-radius: 12px; border: 1px solid #e2e8f0; cursor: pointer; }
        .avatar { background: var(--accent-blue); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .logout-dropdown { position: absolute; top: 110%; right: 0; background: white; border: 1px solid #e2e8f0; border-radius: 12px; width: 220px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); display: none; z-index: 100; overflow: hidden; }
        .logout-dropdown.show { display: block; }
        .dropdown-header { padding: 15px; text-align: center; border-bottom: 1px solid #f1f5f9; color: #64748b; font-size: 14px; }
        .dropdown-header b { display: block; color: #1e293b; margin-top: 4px; font-size: 16px; }
        .logout-btn { display: flex; align-items: center; justify-content: center; gap: 12px; padding: 20px; color: #ef4444; text-decoration: none; font-weight: 600; font-size: 16px; }

        .content-body { padding: 30px; }
        .panel { background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; }
        .controls { display: flex; justify-content: space-between; margin-bottom: 25px; align-items: center; }
        .search-input, .category-select { padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 15px; outline: none; }
        .search-input:focus { border-color: var(--accent-blue); }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 18px 15px; border-bottom: 2px solid #f1f5f9; text-transform: uppercase; font-size: 12px; color: var(--text-gray); letter-spacing: 0.5px; }
        td { padding: 18px 15px; border-bottom: 1px solid #f1f5f9; font-size: 15px; color: #334155; }

        .status-pill { padding: 6px 14px; border-radius: 20px; background: #dcfce7; color: #166534; font-size: 12px; font-weight: 600; }
        .status-archived { background: #fee2e2; color: #991b1b; }
        
        .btn-add { background: var(--accent-blue); color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: 0.2s; }
        .btn-add:hover { opacity: 0.9; }
        .action-link { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; text-decoration: none; color: var(--accent-blue); background: #eff6ff; }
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
        <a href="secretary_dashboard.php" class="nav-item"><i class="fa-solid fa-table-cells-large"></i><span class="nav-text">Dashboard</span></a>
        <a href="residents.php" class="nav-item active"><i class="fa-solid fa-users"></i><span class="nav-text">Residents</span></a>
         <a href="activities.php" class="nav-item"><i class="fa-solid fa-clock-rotate-left"></i><span class="nav-text">Activities</span></a>
        <a href="settings.php" class="nav-item"><i class="fa-solid fa-gears"></i><span class="nav-text">Settings</span></a>
    </nav>
</div>

<div class="main-container">
    <header class="top-header">
        <div>
            <h2 style="margin:0;">Residents</h2>
            <p style="margin:0; color: var(--text-gray);">Manage and search household records</p>
        </div>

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
    </header>

    <div class="content-body">
        <div class="panel">
            <div class="controls">
                <form method="GET" style="display:flex; gap:12px; align-items: center;">
                    <input type="text" name="search" class="search-input" placeholder="Search name or address..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    
                    <select name="category" class="category-select" onchange="this.form.submit()">
                        <option value="All">All Categories</option>
                        <option value="Senior Citizen" <?php echo ($_GET['category'] ?? '') == 'Senior Citizen' ? 'selected' : ''; ?>>Senior Citizen</option>
                        <option value="Minor" <?php echo ($_GET['category'] ?? '') == 'Minor' ? 'selected' : ''; ?>>Minor</option>
                        <option value="Voters" <?php echo ($_GET['category'] ?? '') == 'Voters' ? 'selected' : ''; ?>>Voters</option>
                        <option value="Solo Parent" <?php echo ($_GET['category'] ?? '') == 'Solo Parent' ? 'selected' : ''; ?>>Solo Parent</option>
                        <option value="4ps" <?php echo ($_GET['category'] ?? '') == '4ps' ? 'selected' : ''; ?>>4ps</option>
                        <option value="PWD" <?php echo ($_GET['category'] ?? '') == 'PWD' ? 'selected' : ''; ?>>PWD</option>
                    </select>

                    <label style="display:flex; align-items:center; font-weight:600; color:#64748b; font-size:14px; cursor: pointer;">
                        <input type="checkbox" name="show_archived" value="1" <?php echo $show_archived ? 'checked' : ''; ?> onchange="this.form.submit()" style="margin-right: 8px;"> Show Archived
                    </label>
                </form>
                
                <a href="add_household.php" class="btn-add"><i class="fa-solid fa-plus"></i> Add Household</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Household No.</th>
                        <th>Address</th>
                        <th>Purok</th>
                        <th>Head of Family</th>
                        <th>Members</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['household_no']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['address'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($row['purok'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($row['head_of_family'] ?? 'No Head Assigned'); ?></td>
                            <td><i class="fa-solid fa-user-group" style="color: var(--text-gray); margin-right: 5px;"></i> <?php echo htmlspecialchars($row['total_members']); ?></td>
                            <td>
                                <span class="status-pill <?php echo ($row['status'] !== 'Active') ? 'status-archived' : ''; ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="household_members.php?household_no=<?php echo urlencode($row['household_no']); ?>" class="action-link" title="View Members">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center; padding: 40px; color: var(--text-gray);">No households found matching your criteria.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // CONSISTENT SIDEBAR LOGIC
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

    // STATE PERSISTENCE ON LOAD
    document.addEventListener("DOMContentLoaded", function() {
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('toggleBtn').classList.replace('fa-xmark', 'fa-bars');
        }
    });

    // CONSISTENT LOGOUT DROPDOWN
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