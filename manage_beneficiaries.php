<?php
include('db.php');
session_start();

// Restriction: Only Secretary, Admin, or Captain
$allowed_roles = ['Captain', 'Admin', 'Secretary'];
if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: login.php");
    exit();
}

$activity_id = mysqli_real_escape_string($conn, $_GET['id']);
$user_role = $_SESSION['role'];

// --- HANDLE ACTION: MARK HOUSEHOLD AS GIVEN ---
if (isset($_POST['mark_household_given'])) {
    $hh_no = mysqli_real_escape_string($conn, $_POST['household_no']);
    $act_name = mysqli_real_escape_string($conn, $_POST['act_name']);

    // Check if this household already received for this specific activity
    $check = mysqli_query($conn, "SELECT * FROM activity_participants WHERE activity_id='$activity_id' AND household_no='$hh_no'");
    
    if (mysqli_num_rows($check) == 0) {
        $save_query = "INSERT INTO activity_participants (activity_id, household_no) VALUES ('$activity_id', '$hh_no')";
        
        if (mysqli_query($conn, $save_query)) {
            // Log the action for the dashboard
            $action_desc = "Secretary marked Household #$hh_no as beneficiary for $act_name";
            mysqli_query($conn, "INSERT INTO logs (user_role, action) VALUES ('$user_role', '$action_desc')");

            header("Location: manage_beneficiaries.php?id=$activity_id&success=1");
            exit();
        }
    }
}

// Fetch Activity Details
$act_query = mysqli_query($conn, "SELECT activity_name FROM activities WHERE id='$activity_id'");
$act_data = mysqli_fetch_assoc($act_query);

// --- FILTERS ---
$purok_filter = $_GET['purok'] ?? 'All';
$cat_filter = $_GET['category'] ?? 'All';
$where_clause = "1=1"; 

if ($purok_filter !== 'All') {
    $where_clause .= " AND r.purok = '" . mysqli_real_escape_string($conn, $purok_filter) . "'";
}

// Filter logic for categories
if ($cat_filter == 'Senior') $where_clause .= " AND r.age >= 60";
elseif ($cat_filter == '4PS') $where_clause .= " AND r.is_4ps = 1";

// --- THE FIXED SQL QUERY ---
// We join 'residents' (r) with 'activity_participants' (p) using 'household_no'
$sql = "SELECT r.*, p.id AS received 
        FROM residents r 
        LEFT JOIN activity_participants p ON r.household_no = p.household_no AND p.activity_id = '$activity_id'
        WHERE $where_clause
        GROUP BY r.household_no 
        ORDER BY r.purok ASC, r.last_name ASC";
$households = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Household Distribution</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-navy: #1e293b; --accent-blue: #2563eb; --logo-orange: #ff9800; --text-gray: #64748b; }
        body { font-family: 'Inter', sans-serif; margin: 0; display: flex; height: 100vh; background: #eef2f6; overflow: hidden; }
        .main-container { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
        .top-header { background: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .content-body { padding: 30px; }
        .panel { background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #f1f5f9; color: var(--text-gray); font-size: 11px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; }
        .received { background: #dcfce7; color: #166534; }
        .pending { background: #fee2e2; color: #991b1b; }
        .btn-mark { background: var(--accent-blue); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 800; cursor: pointer; }
    </style>
</head>
<body>

<div class="main-container">
    <header class="top-header">
        <div>
            <h2 style="margin:0;">Household Distribution</h2>
            <p style="margin:0; color: var(--text-gray);">Tracking for: <b><?php echo htmlspecialchars($act_data['activity_name']); ?></b></p>
        </div>
    </header>

    <div class="content-body">
        <div class="panel">
            <table>
                <thead>
                    <tr>
                        <th>HH No.</th>
                        <th>Representative</th>
                        <th>Purok</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($households)): ?>
                    <tr>
                        <td><b>#<?php echo $row['household_no']; ?></b></td>
                        <td><?php echo htmlspecialchars($row['last_name'] . ", " . $row['first_name']); ?></td>
                        <td><?php echo $row['purok']; ?></td>
                        <td>
                            <?php if($row['received']): ?>
                                <span class="status-badge received">CLAIMED</span>
                            <?php else: ?>
                                <span class="status-badge pending">PENDING</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(!$row['received']): ?>
                                <form method="POST">
                                    <input type="hidden" name="household_no" value="<?php echo $row['household_no']; ?>">
                                    <input type="hidden" name="act_name" value="<?php echo $act_data['activity_name']; ?>">
                                    <button type="submit" name="mark_household_given" class="btn-mark">Mark Given</button>
                                </form>
                            <?php else: ?>
                                <button class="btn-mark" style="background:#e2e8f0; color:#94a3b8;" disabled>Saved</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>