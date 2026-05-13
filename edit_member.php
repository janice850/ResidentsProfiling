<?php
include('db.php');
session_start();

// Security check
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'Secretary') {
    header("Location: login.php");
    exit();
}

$member_id = $_GET['id'] ?? '';
$safe_id = mysqli_real_escape_string($conn, $member_id);

$query = "SELECT * FROM residents WHERE id = '$safe_id'";
$result = mysqli_query($conn, $query);
$member = mysqli_fetch_assoc($result);

if (!$member) {
    echo "<script>alert('Member not found.'); window.history.back();</script>";
    exit();
}

// UPDATE LOGIC
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $mname = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $age   = mysqli_real_escape_string($conn, $_POST['age']);
    $sex   = mysqli_real_escape_string($conn, $_POST['sex']);
    $dob   = mysqli_real_escape_string($conn, $_POST['dob']);
    $civil_status = mysqli_real_escape_string($conn, $_POST['civil_status']);
    $employment   = mysqli_real_escape_string($conn, $_POST['employment_status']);
    $education    = mysqli_real_escape_string($conn, $_POST['education']);
    $relationship = mysqli_real_escape_string($conn, $_POST['relationship']);

    // Checkboxes mapped to your ACTUAL database columns (is_solo)
    $is_voter  = isset($_POST['is_voter']) ? 1 : 0;
    $is_4ps    = isset($_POST['is_4ps']) ? 1 : 0;
    $is_pwd    = isset($_POST['is_pwd']) ? 1 : 0;
    $is_solo   = isset($_POST['is_solo']) ? 1 : 0; 
    $is_senior = isset($_POST['is_senior']) ? 1 : 0;
    $is_minor  = isset($_POST['is_minor']) ? 1 : 0;

    $update_query = "UPDATE residents SET 
        last_name='$lname', first_name='$fname', middle_name='$mname', 
        age='$age', gender='$sex', dob='$dob', civil_status='$civil_status', 
        employment_status='$employment', education='$education', relationship='$relationship',
        is_voter='$is_voter', is_4ps='$is_4ps', is_pwd='$is_pwd', 
        is_solo='$is_solo', is_senior='$is_senior', is_minor='$is_minor'
        WHERE id='$safe_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Information Updated Successfully!'); window.location.href='household_members.php?household_no=" . $member['household_no'] . "';</script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Resident Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --border: #e2e8f0;
            --text: #1e293b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .edit-card {
            background: white;
            width: 100%;
            max-width: 850px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
        }

        .header {
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 30px;
            padding-bottom: 15px;
        }

        .header h2 { margin: 0; font-size: 24px; font-weight: 800; color: var(--text); }
        .header p { margin: 5px 0 0; color: #64748b; font-size: 14px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .span-2 { grid-column: span 2; }
        .span-1 { grid-column: span 1; }

        label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
        }

        input, select {
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background-color: #f1f5f9;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus, select:focus {
            outline: none;
            background-color: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .benefits-title {
            grid-column: span 4;
            font-size: 14px;
            font-weight: 800;
            color: var(--text);
            margin-top: 20px;
            text-transform: uppercase;
        }

        .checkbox-container {
            grid-column: span 4;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .check-item input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
        }

        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-cancel { background: #f1f5f9; color: var(--text); }
        .btn-save { background: var(--primary); color: white; }
        .btn-save:hover { background: #1d4ed8; }
    </style>
</head>
<body>

<div class="edit-card">
    <div class="header">
        <h2>Edit Household Member</h2>
        <p>Manage profile for: <strong><?php echo htmlspecialchars($member['first_name'] . " " . $member['last_name']); ?></strong></p>
    </div>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group span-1">
                <label>Last Name</label>
                <input type="text" name="last_name" value="<?php echo htmlspecialchars($member['last_name']); ?>" required>
            </div>
            <div class="form-group span-1">
                <label>First Name</label>
                <input type="text" name="first_name" value="<?php echo htmlspecialchars($member['first_name']); ?>" required>
            </div>
            <div class="form-group span-1">
                <label>Middle Name</label>
                <input type="text" name="middle_name" value="<?php echo htmlspecialchars($member['middle_name']); ?>">
            </div>
            <div class="form-group span-1">
                <label>Age</label>
                <input type="number" name="age" value="<?php echo htmlspecialchars($member['age']); ?>" required>
            </div>

            <div class="form-group span-1">
                <label>Sex</label>
                <select name="sex">
                    <option value="Male" <?php echo ($member['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($member['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>
            <div class="form-group span-1">
                <label>Birth Date</label>
                <input type="date" name="dob" value="<?php echo $member['dob']; ?>" required>
            </div>
            <div class="form-group span-2">
                <label>Civil Status</label>
                <select name="civil_status">
                    <option value="Single" <?php echo ($member['civil_status'] == 'Single') ? 'selected' : ''; ?>>Single</option>
                    <option value="Married" <?php echo ($member['civil_status'] == 'Married') ? 'selected' : ''; ?>>Married</option>
                    <option value="Widowed" <?php echo ($member['civil_status'] == 'Widowed') ? 'selected' : ''; ?>>Widowed</option>
                </select>
            </div>

            <div class="form-group span-1">
                <label>Employment</label>
                <select name="employment_status">
                    <option value="Yes" <?php echo ($member['employment_status'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                    <option value="No" <?php echo ($member['employment_status'] == 'No') ? 'selected' : ''; ?>>No</option>
                </select>
            </div>
            <div class="form-group span-2">
                <label>Education</label>
                <select name="education">
                    <option value="Elementary" <?php echo ($member['education'] == 'Elementary') ? 'selected' : ''; ?>>Elementary</option>
                    <option value="High School" <?php echo ($member['education'] == 'High School') ? 'selected' : ''; ?>>High School</option>
                    <option value="College" <?php echo ($member['education'] == 'College') ? 'selected' : ''; ?>>College</option>
                </select>
            </div>
            <div class="form-group span-1">
                <label>Relationship</label>
                <select name="relationship">
                    <option value="Head" <?php echo ($member['relationship'] == 'Head') ? 'selected' : ''; ?>>Head</option>
                    <option value="Spouse" <?php echo ($member['relationship'] == 'Spouse') ? 'selected' : ''; ?>>Spouse</option>
                    <option value="Child" <?php echo ($member['relationship'] == 'Child') ? 'selected' : ''; ?>>Child</option>
                </select>
            </div>

            <div class="benefits-title">Categories & Benefits</div>
            <div class="checkbox-container">
                <label class="check-item"><input type="checkbox" name="is_voter" <?php echo $member['is_voter'] ? 'checked' : ''; ?>> Registered Voter</label>
                <label class="check-item"><input type="checkbox" name="is_4ps" <?php echo $member['is_4ps'] ? 'checked' : ''; ?>> 4Ps Beneficiary</label>
                <label class="check-item"><input type="checkbox" name="is_pwd" <?php echo $member['is_pwd'] ? 'checked' : ''; ?>> PWD</label>
                <label class="check-item"><input type="checkbox" name="is_solo" <?php echo $member['is_solo'] ? 'checked' : ''; ?>> Solo Parent</label>
                <label class="check-item"><input type="checkbox" name="is_senior" <?php echo $member['is_senior'] ? 'checked' : ''; ?>> Senior Citizen</label>
                <label class="check-item"><input type="checkbox" name="is_minor" <?php echo $member['is_minor'] ? 'checked' : ''; ?>> Minor</label>
            </div>
        </div>

        <div class="footer">
            <button type="button" class="btn btn-cancel" onclick="window.history.back()">Cancel</button>
            <button type="submit" class="btn btn-save">Save Changes</button>
        </div>
    </form>
</div>

</body>
</html>