<?php
session_start();
require_once '../includes/db.php';

// Only students
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];
$message = "";
$errors = [];

// Fetch all universities
$universities = $conn->query("SELECT * FROM universities ORDER BY name ASC");

// Helper: validate uploaded file
function handle_upload($file_field, $target_dir, &$errors, $allowed_types = ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document','image/jpeg','image/png']) {
    if (!isset($_FILES[$file_field]) || $_FILES[$file_field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $file = $_FILES[$file_field];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Upload error for {$file_field}.";
        return null;
    }

    if ($file['size'] > 5 * 1024 * 1024) { // 5 MB limit
        $errors[] = ucfirst($file_field) . " must be less than 5MB.";
        return null;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed_types)) {
        $errors[] = ucfirst($file_field) . " has invalid file type.";
        return null;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $target = rtrim($target_dir, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $errors[] = "Failed to move uploaded file for {$file_field}.";
        return null;
    }

    return $filename;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic required fields
    $university_id = intval($_POST['university_id'] ?? 0);
    $program_id    = intval($_POST['program_id'] ?? 0);
    $full_name     = trim($_POST['full_name'] ?? '');
    $dob           = trim($_POST['dob'] ?? null);
    $gender        = ($_POST['gender'] ?? null);
    $phone         = trim($_POST['phone'] ?? '');
    $previous_institution = trim($_POST['previous_institution'] ?? '');
    $year_of_completion   = trim($_POST['year_of_completion'] ?? null);
    $qualification        = trim($_POST['qualification'] ?? '');
    $gpa                  = trim($_POST['gpa'] ?? '');
    $intake               = trim($_POST['intake'] ?? '');
    $study_mode           = ($_POST['study_mode'] ?? null);
    $personal_statement   = trim($_POST['personal_statement'] ?? '');
    $scholarship_request  = ($_POST['scholarship_request'] ?? 'No');

    // Validate required inputs
    if ($university_id <= 0) $errors[] = "Please select a university.";
    if ($program_id <= 0) $errors[] = "Please select a program.";
    if ($full_name === '') $errors[] = "Full name is required.";
    if ($phone === '') $errors[] = "Phone number is required.";
    if ($qualification === '') $errors[] = "Qualification is required.";
    // Optional: validate date format
    if ($dob) {
        $d = DateTime::createFromFormat('Y-m-d', $dob);
        if (!$d || $d->format('Y-m-d') !== $dob) $errors[] = "Invalid date of birth format (use YYYY-MM-DD).";
    }
    // Optional: validate year_of_completion as YEAR
    if ($year_of_completion) {
        if (!preg_match('/^\d{4}$/', $year_of_completion)) $errors[] = "Year of completion must be 4 digits (YYYY).";
    }

    // Prevent duplicate application for the same university+program by same student
    $check = $conn->prepare("SELECT id FROM applications WHERE student_id=? AND university_id=? AND program_id=?");
    $check->bind_param("iii", $student_id, $university_id, $program_id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $errors[] = "You have already applied for this program.";
    }
    $check->close();

    // Handle uploads (transcript and photo)
    $transcript = handle_upload('transcript', '../uploads', $errors, ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
    $photo = handle_upload('photo', '../uploads', $errors, ['image/jpeg','image/png']);

    // If no errors, insert application
    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO applications
            (student_id, university_id, program_id, document, transcript, photo, full_name, dob, gender, phone, previous_institution, year_of_completion, qualification, gpa, intake, study_mode, personal_statement, scholarship_request)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        // Note: existing earlier code used 'document' — here we keep it to be safe. We'll set `document` = transcript filename for backward compatibility.
        $doc_for_db = $transcript ?? null;

        $stmt->bind_param(
            "iiisssssssisssssss",
            $student_id,
            $university_id,
            $program_id,
            $doc_for_db,
            $transcript,
            $photo,
            $full_name,
            $dob,
            $gender,
            $phone,
            $previous_institution,
            $year_of_completion,
            $qualification,
            $gpa,
            $intake,
            $study_mode,
            $personal_statement,
            $scholarship_request
        );

        if ($stmt->execute()) {
            // Notify university
            $notif = $conn->prepare("INSERT INTO university_notifications (university_id, message, type) VALUES (?, ?, 'application')");
            $msg = "New application received from " . substr($full_name,0,100);
            $notif->bind_param("is", $university_id, $msg);
            $notif->execute();
            $notif->close();

            $message = "Application submitted successfully!";
            // redirect to my_applications after 2 seconds
            echo "<meta http-equiv='refresh' content='2;url=my_applications.php'>";
        } else {
            $errors[] = "Database error: could not save application.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Apply for Admission</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
/* small, consistent design with your dashboard */
body { margin:0; font-family:'Poppins', Arial, sans-serif; background: linear-gradient(135deg,#3c3384,#e67e22); min-height:100vh; }
.container { max-width:800px; margin:40px auto; background:#fff; border-radius:12px; padding:28px 30px; box-shadow:0 8px 30px rgba(0,0,0,0.12); }
h2 { text-align:center; color:#3c3384; margin-bottom:14px; }
.row { display:flex; gap:12px; }
.col { flex:1; }
label { display:block; font-weight:600; color:#3c3384; margin-top:10px; }
input[type="text"], input[type="email"], input[type="date"], input[type="file"], select, textarea { width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:6px; box-sizing:border-box; }
textarea { min-height:100px; resize:vertical; }
button { margin-top:14px; width:100%; padding:12px; border:none; border-radius:8px; background:#e67e22; color:#fff; font-weight:700; cursor:pointer; }
.alert { padding:10px 12px; border-radius:8px; margin-bottom:12px; }
.success { background:#e6f6ea; color:#1b7a3a; border:1px solid #cbe8d0; }
.error { background:#fdecea; color:#8a1f1f; border:1px solid #f3c2c0; }
.small { font-size:0.9rem; color:#666; margin-top:6px; }
.back-btn { display:inline-block; text-decoration:none; background:#3c3384; color:#fff; padding:8px 14px; border-radius:8px; margin-bottom:12px; }
.program { display:flex; justify-content:space-between; align-items:center; gap:10px; }
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back</a>
    <h2><i class="fa-solid fa-file-signature"></i> Extended Application Form</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="row">
                <div class="col">
                    <label>University</label>
                    <select name="university_id" id="university" required>
                        <option value="">Select University</option>
                        <?php
                        // rewind result if needed
                        if ($universities instanceof mysqli_result) {
                            $universities->data_seek(0);
                        }
                        while ($u = $universities->fetch_assoc()): ?>
                            <option value="<?= (int)$u['id'] ?>" <?= (isset($_GET['university_id']) && (int)$_GET['university_id'] === (int)$u['id']) ? 'selected' : '' ?>><?= htmlspecialchars($u['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            <div class="col">
                <label>Program</label>
                <select name="program_id" id="program" required>
                    <option value="">Select Program</option>
                </select>
            </div>
        </div>

        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>" required>

        <div class="row">
            <div class="col">
                <label>Date of Birth</label>
                <input type="date" name="dob" placeholder="YYYY-MM-DD">
            </div>
            <div class="col">
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                    
                </select>
            </div>
        </div>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Secondary School</label>
        <input type="text" name="previous_institution">

        <div class="row">
            <div class="col">
                <label>Year of Completion</label>
                <input type="text" name="year_of_completion" placeholder="YYYY">
            </div>
            <div class="col">
                <label>Qualification (e.g. Secondary Certificate)</label>
                <input type="text" name="qualification">
            </div>
        </div>

        <label>GPA / Grade</label>
        <input type="text" name="gpa" placeholder="e.g. 3.5 or 85%">

        <div class="row">
            <div class="col">
                <label>Preferred Intake</label>
                <input type="text" name="intake" placeholder="e.g. September 2025">
            </div>
            <div class="col">
                <label>Study Mode</label>
                <select name="study_mode">
                    <option value="">Select</option>
                    <option>Morning</option>
                    <option>Afternoon</option>
                    <option>Evening</option>
                </select>
            </div>
        </div>

        <label>Personal Statement (optional)</label>
        <textarea name="personal_statement" placeholder="Why do you want to join this program?"></textarea>

        <label>Scholarship Request</label>
        <select name="scholarship_request">
            <option value="No">No</option>
            <option value="Yes">Yes</option>
        </select>

        <div class="row">
            <div class="col">
                <label>Upload Transcript (PDF/DOC)</label>
                <input type="file" name="transcript" accept=".pdf,.doc,.docx">
                <div class="small">Max 5MB. PDF, DOC, DOCX allowed.</div>
            </div>
            <div class="col">
                <label>Upload Photo (JPG/PNG)</label>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png">
                <div class="small">Image Max 5MB.</div>
            </div>
        </div>

        <button type="submit"><i class="fa-solid fa-paper-plane"></i> Submit Application</button>
    </form>
</div>

<script>
// When university changes, fetch programs via AJAX
$('#university').change(function(){
    var uni_id = $(this).val();
    if(uni_id != ''){
        $.ajax({
            url: 'fetch_programs.php',
            method: 'POST',
            data: {university_id: uni_id},
            dataType: 'json',
            success: function(data){
                var options = '<option value="">Select Program</option>';
                $.each(data, function(index, program){
                    options += '<option value="'+program.id+'">'+program.program_name+'</option>';
                });
                $('#program').html(options);
            },
            error: function(){
                $('#program').html('<option value="">Select Program</option>');
            }
        });
    } else {
        $('#program').html('<option value="">Select Program</option>');
    }
});

// If university_id passed in URL, trigger change to load programs
$(document).ready(function(){
    var pre = new URLSearchParams(window.location.search).get('university_id');
    if(pre){
        $('#university').val(pre).trigger('change');
    }
});
</script>
</body>
</html>
