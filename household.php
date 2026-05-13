<?php 
include('db.php');
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'Secretary') {
    header("Location: login.php");
    exit();
}

/** * UPDATED QUERY
 * 1. Selecting from households.
 * 2. Using a subquery to count residents where their household_no matches.
 * 3. Using a subquery to find the name of the resident marked as 'Head'.
 */
$query = "SELECT h.*, 
          (SELECT COUNT(*) FROM residents r WHERE r.household_no = h.household_no) as member_count,
          (SELECT CONCAT(first_name, ' ', last_name) FROM residents r WHERE r.household_no = h.household_no AND r.relation = 'Head' LIMIT 1) as head_name
          FROM households h
          ORDER BY h.id DESC"; 

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Household Profiling | Secretary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sidebar-bg: #1e293b; --accent-blue: #2563eb; --text-gray: #94a3b8; --bg-light: #f1f5f9; }
        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; height: 100vh; background: var(--bg-light); }
        .sidebar { width: 260px; background: var(--sidebar-bg); color: white; }
        .nav-item { display: flex; align-items: center; padding: 15px 25px; color: var(--text-gray); text-decoration: none; }
        .nav-item.active { background: rgba(37, 99, 235, 0.2); color: #3b82f6; }
        .main-container { flex: 1; padding: 30px; overflow-y: auto; }
        .records-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; }
        .status-badge { background: #dcfce7; color: #166534; padding: 5px 12px; border-radius: 15px; font-size: 12px; }
        .add-btn { background: var(--accent-blue); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <nav style="margin-top:20px;">
        <a href="household.php" class="nav-item active"><i class="fa-solid fa-user-group"></i> <span style="margin-left:15px;">Households</span></a>
    </nav>
</div>

<div class="main-container">
    <div class="records-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3>Household Records</h3>
            <a href="add_household.php" class="add-btn">+ Add Household</a>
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
                <?php 
                if ($result && mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td><strong>".$row['household_no']."</strong></td>
                                <td>".$row['address']."</td>
                                <td>".$row['purok']."</td>
                                <td>".htmlspecialchars($row['head_name'] ?? 'Not Assigned')."</td>
                                <td>".$row['member_count']."</td>
                                <td><span class='status-badge'>".$row['status']."</span></td>
                                <td><a href='view_members.php?household_no=".$row['household_no']."'><i class='fa-regular fa-eye'></i></a></td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center;'>No records found in database.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>