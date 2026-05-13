<?php 
session_start();
if (!isset($_SESSION['current_household_no'])) {
    header("Location: add_household.php?error=session_expired");
    exit();
}
$hh_no = $_SESSION['current_household_no'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Household Profiling - Add Members</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --accent-blue: #2563eb; 
            --accent-blue-hover: #1d4ed8;
            --page-bg: #f3f4f6; 
            --card-bg: #ffffff;
            --text-gray: #64748b;
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--page-bg); 
            margin: 0; 
            padding: 40px 20px; 
            display: flex;
            justify-content: center;
        }

        .main-container { 
            width: 100%;
            max-width: 1100px; 
            background: var(--card-bg); 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .content-body { padding: 40px; }

        .btn-add-member, .btn-upload-small, .btn-prev, .btn-save {
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            outline: none;
        }

        .btn-add-member:active, .btn-upload-small:active, .btn-prev:active, .btn-save:active {
            transform: scale(0.96);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 20px;
        }

        .btn-add-member {
            background: #ffffff;
            border: 2px solid #000;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 12px;
            color: #000;
        }

        .btn-add-member:hover {
            background: #000;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .member-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid #e5e7eb;
        }

        .member-title {
            font-weight: 800;
            font-size: 14px;
            margin-bottom: 25px;
            color: var(--accent-blue);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 4px solid var(--accent-blue);
            padding-left: 15px;
        }

        .layout-grid { 
            display: grid; 
            grid-template-columns: 200px 1fr; 
            gap: 30px; 
        }

        .photo-wrap { display: flex; flex-direction: column; gap: 12px; align-items: center; }
        
        .capture-box {
            width: 180px;
            height: 220px;
            background: #ffffff;
            border: 2px dashed #d1d5db;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #4b5563;
            overflow: hidden;
            transition: var(--transition);
        }

        .capture-box:hover {
            border-color: var(--accent-blue);
            background: #f8fafc;
        }

        .capture-box video, .capture-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-upload-small {
            width: 180px;
            background: var(--accent-blue);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
        }

        .btn-upload-small:hover {
            background: var(--accent-blue-hover);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }

        .input-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px; 
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        
        .form-group label, .benefits-section h5 { 
            font-size: 13px; 
            font-weight: 800; 
            color: #374151; 
            text-transform: uppercase;
            margin: 0;
        }
        
        .form-group input, .form-group select { 
            width: 100%;
            background: #ffffff; 
            border: 1px solid #d1d5db; 
            padding: 12px; 
            border-radius: 10px; 
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            color: #000;
            transition: var(--transition);
        }

        .form-group input.age-input {
            background: #ffffff;
            cursor: default;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border: 2px solid var(--accent-blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* Adjusted width for dual column rows if needed */
        .col-span-2 { grid-column: span 2; }

        .benefits-section { 
            margin-top: 30px; 
            padding-top: 20px;
            border-top: 1px solid #f3f4f6;
        }

        .benefits-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 15px; 
            margin-top: 15px;
        }
        
        .check-item { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            font-size: 12px; 
            font-weight: 800; 
            color: #374151; 
            text-transform: uppercase; 
            cursor: pointer;
            transition: var(--transition);
        }

        .check-item:hover { color: var(--accent-blue); }

        .check-item input { 
            width: 18px; 
            height: 18px; 
            accent-color: var(--accent-blue);
        }

        .footer-nav {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding: 30px 40px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }

        .btn-prev {
            background: white;
            border: 2px solid #d1d5db;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 16px;
            text-decoration: none;
            color: #4b5563;
        }

        .btn-prev:hover {
            border-color: #000;
            color: #000;
            background: #f3f4f6;
        }

        .btn-save {
            background: var(--accent-blue);
            color: white;
            border: none;
            padding: 12px 50px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 16px;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.4);
        }

        .btn-save:hover {
            background: var(--accent-blue-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(37, 99, 235, 0.3);
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="content-body">
        <div class="section-header">
            <div>
                <h1 style="margin:0; font-size:22px; font-weight:800;">Residents Profile</h1>
                <p style="margin:5px 0 0; font-size:14px; color: var(--text-gray);">Step 2: Add all individuals residing in Household #<?php echo $hh_no; ?></p>
            </div>
            <button type="button" class="btn-add-member" onclick="addMember()">
                <i class="fa-solid fa-user-plus"></i> Add Another Member
            </button>
        </div>

        <form action="process_members.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="household_no" value="<?php echo $hh_no; ?>">
            <div id="members-container"></div>
            <div class="footer-nav">
                <a href="add_household.php" class="btn-prev">
                    <i class="fa-solid fa-arrow-left"></i> Previous
                </a>
                <button type="submit" class="btn-save">Save All Records</button>
            </div>
        </form>
    </div>
</div>

<script>
    let mIdx = 0;

    function addMember() {
        const container = document.getElementById('members-container');
        const card = document.createElement('div');
        card.className = 'member-card';
        card.innerHTML = `
            <div class="member-title">Member Information — Entry #${mIdx + 1}</div>
            <div class="layout-grid">
                <div class="photo-wrap">
                    <div class="capture-box" id="preview-${mIdx}" onclick="startCamera(this, ${mIdx})">
                        <i class="fa-solid fa-camera" style="font-size:32px; margin-bottom:10px; color: #64748b;"></i>
                        <span style="font-size:11px; font-weight:800; text-transform:uppercase;">Click to Capture</span>
                    </div>
                    <label class="btn-upload-small">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Upload Photo
                        <input type="file" accept="image/*" style="display:none" onchange="handleFileUpload(this, ${mIdx})">
                    </label>
                    <input type="hidden" name="members[${mIdx}][photo]" id="photo-data-${mIdx}">
                </div>

                <div class="inputs-column">
                    <div class="input-grid">
                        <div class="form-group"><label>Last Name *</label><input type="text" name="members[${mIdx}][last_name]" required></div>
                        <div class="form-group"><label>First Name *</label><input type="text" name="members[${mIdx}][first_name]" required></div>
                        <div class="form-group"><label>Middle Name</label><input type="text" name="members[${mIdx}][middle_name]"></div>
                        
                        <div class="form-group"><label>Suffix Name</label><input type="text" name="members[${mIdx}][suffix_name]" placeholder="e.g. Jr., Sr., III"></div>
                        <div class="form-group"><label>Gender *</label>
                            <select name="members[${mIdx}][gender]" required>
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>
                        <div class="form-group"><label>Date of Birth *</label><input type="date" name="members[${mIdx}][dob]" required onchange="calcAge(this, ${mIdx})"></div>
                        
                        <div class="form-group"><label>Age</label><input type="number" name="members[${mIdx}][age]" class="age-input" readonly tabindex="-1"></div>
                        <div class="form-group"><label>Relationship to Head *</label>
                            <select name="members[${mIdx}][relationship]" required>
                                <option value="" disabled>Select Relationship</option>
                                <option value="Head" ${mIdx === 0 ? 'selected' : ''}>Head of Family</option>
                                <option value="Spouse">Spouse</option>
                                <option value="Son">Son</option>
                                <option value="Daughter">Daughter</option>
                                <option value="Relative">Other Relative</option>
                                <option value="Non-relative">Non-relative</option>
                            </select>
                        </div>
                        <div class="form-group"><label>Civil Status *</label>
                            <select name="members[${mIdx}][civil_status]" required>
                                <option value="" disabled selected>Select Status</option>
                                <option>Single</option>
                                <option>Married</option>
                                <option>Widowed</option>
                                <option>Separated</option>
                            </select>
                        </div>

                        <div class="form-group"><label>Employment Status</label>
                            <select name="members[${mIdx}][employment]" required>
                                <option>Yes</option>
                                <option>No</option>
                            </select>
                        </div>
                        <div class="form-group col-span-2"><label>Educational Attainment *</label>
                            <select name="members[${mIdx}][education]" required>
                                <option value="" disabled selected>Select Level</option>
                                <option>Elementary</option>
                                <option>High School</option>
                                <option>Vocational</option>
                                <option>College </option>
                                <option>Post-Graduate</option>
                                <option>None / Child</option>
                            </select>
                        </div>
                    </div>

                    <div class="benefits-section">
                        <h5>Special Classifications</h5>
                        <div class="benefits-grid">
                            <label class="check-item"><input type="checkbox" name="members[${mIdx}][voter]" value="1"> Registered Voter</label>
                            <label class="check-item"><input type="checkbox" name="members[${mIdx}][four_ps]" value="1"> 4Ps Beneficiary</label>
                            <label class="check-item"><input type="checkbox" name="members[${mIdx}][pwd]" value="1"> PWD</label>
                            <label class="check-item"><input type="checkbox" name="members[${mIdx}][solo_parent]" value="1"> Solo Parent</label>
                            <label class="check-item"><input type="checkbox" name="members[${mIdx}][senior]" class="senior-check" value="1"> Senior Citizen</label>
                            <label class="check-item"><input type="checkbox" name="members[${mIdx}][minor]" class="minor-check" value="1"> Minor</label>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
        mIdx++;
    }

    function handleFileUpload(input, index) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewBox = document.getElementById(`preview-${index}`);
                document.getElementById(`photo-data-${index}`).value = e.target.result;
                previewBox.innerHTML = `<img src="${e.target.result}">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function calcAge(input, index) {
        const card = input.closest('.member-card');
        const ageInp = card.querySelector('.age-input');
        const seniorCheck = card.querySelector('.senior-check');
        const minorCheck = card.querySelector('.minor-check');
        
        const birth = new Date(input.value);
        const now = new Date();
        let age = now.getFullYear() - birth.getFullYear();
        if (now.getMonth() < birth.getMonth() || (now.getMonth() === birth.getMonth() && now.getDate() < birth.getDate())) age--;
        
        age = age >= 0 ? age : 0;
        ageInp.value = age;

        seniorCheck.checked = (age >= 60);
        minorCheck.checked = (age < 18);
    }

    function startCamera(div, index) {
        const video = document.createElement('video');
        div.innerHTML = ''; 
        div.appendChild(video);
        
        navigator.mediaDevices.getUserMedia({ video: true }).then(s => {
            video.srcObject = s; 
            video.play();
            div.onclick = (e) => {
                e.stopPropagation();
                const canvas = document.createElement('canvas');
                canvas.width = 400; canvas.height = 500;
                canvas.getContext('2d').drawImage(video, 0, 0, 400, 500);
                const data = canvas.toDataURL('image/jpeg');
                div.innerHTML = `<img src="${data}">`;
                document.getElementById(`photo-data-${index}`).value = data;
                s.getTracks().forEach(t => t.stop());
                div.onclick = () => startCamera(div, index);
            };
        }).catch(err => {
            alert("Camera access denied.");
            div.innerHTML = `<i class="fa-solid fa-camera-slash" style="font-size:32px;"></i>`;
        });
    }

    addMember();
</script>
</body>
</html>