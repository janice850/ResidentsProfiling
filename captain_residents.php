<?php 
include('db.php');
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'Barangay Captain') {
    header("Location: login.php");
    exit();
}

// Fetch all households entered by Secretary
$query = "SELECT household_no, address, purok, 
          (SELECT CONCAT(first_name, ' ', last_name) FROM residents r2 WHERE r2.household_no = r1.household_no AND r2.relation = 'Head' LIMIT 1) as head_name,
          COUNT(*) as member_count 
          FROM residents r1 
          GROUP BY household_no";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Household Records | Captain</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sidebar-dark: #1a222d; --accent-blue: #2563eb; --light-bg: #f1f5f9; }
        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; background: var(--light-bg); height: 100vh; }
        
        /* Sidebar - Consistent with image_e0d3a6.png */
        .sidebar { width: 280px; background: var(--sidebar-dark); color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 25px; display: flex; align-items: center; gap: 12px; }
        .nav-item { display: flex; align-items: center; padding: 15px 25px; color: #94a3b8; text-decoration: none; transition: 0.2s; }
        .nav-item.active { background: var(--accent-blue); color: white; border-radius: 0 50px 50px 0; margin-right: 15px; }
        .nav-item i { width: 35px; font-size: 20px; }

        /* Main Content */
        .main-container { flex: 1; padding: 25px; overflow-y: auto; }
        .header { background: white; padding: 15px 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }

        /* Table Card (Based on image_e14ffe.png) */
        .content-card { background: white; border-radius: 15px; padding: 25px; border: 1px solid #e2e8f0; }
        .table-controls { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .search-bar { background: #f1f5f9; border: none; padding: 10px 20px; border-radius: 10px; width: 300px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #64748b; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 15px; font-weight: 500; }
        
        .status-active { background: #22c55e; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; }
        .view-btn { color: #64748b; cursor: pointer; font-size: 18px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fa-solid fa-house-user" style="color:#f59e0b; font-size:32px;"></i>
        <div><strong>Residents</strong><br><small>Profiling System</small></div>
    </div>
    <nav class="nav-menu">
        <a href="captain_dashboard.php" class="nav-item"><i class="fa-solid fa-table-columns"></i> Dashboard</a>
        <a href="captain_residents.php" class="nav-item active"><i class="fa-solid fa-users"></i> Residents</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-file-lines"></i> Report</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-gear"></i> Settings</a>
    </nav>
</div>

<div class="main-container">
    <header class="header">
        <div>
            <h2 style="margin:0;">Household Profiling</h2>
            <p style="color:#64748b; margin:0; font-size:14px;">View and manage household records</p>
        </div>
        <div style="display:flex; align-items:center; gap:10px;">
             <div style="background:#0066ff; color:white; width:35px; height:35px; border-radius:50%; display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-user"></i></div>
             <strong>Captain</strong>
        </div>
    </header>

    <div class="content-card">
        <div class="table-controls">
            <h3>Household Records</h3>
            <input type="text" class="search-bar" placeholder="Search households...">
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
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><strong><?php echo $row['household_no']; ?></strong></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo $row['purok']; ?></td>
                    <td><?php echo $row['head_name'] ?? 'N/A'; ?></td>
                    <td><?php echo $row['member_count']; ?></td>
                    <td><span class="status-active">Active</span></td>
                    <td><a href="view_household.php?id=<?php echo $row['household_no']; ?>" class="view-btn"><i class="fa-regular fa-eye"></i></a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>