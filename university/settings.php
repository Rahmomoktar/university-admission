<?php
session_start();
require_once '../includes/db.php';

// Only university users can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'university') {
    header('Location: ../login.php');
    exit;
}

$university_id = $_SESSION['user_id'];
$message = '';

// Fetch university info (including optional image)

$stmt = $conn->prepare('SELECT name, description, location, image FROM universities WHERE id = ?');
$stmt->bind_param('i', $university_id);
$stmt->execute();
$stmt->bind_result($name, $description, $location, $image);
$stmt->fetch();
$stmt->close();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['name'] ?? '');
    $new_description = trim($_POST['description'] ?? '');
    $new_location = trim($_POST['location'] ?? '');

    // Handle image upload if provided
    $uploaded_image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);
        if (!array_key_exists($mime, $allowed)) {
            $message = 'Unsupported image type. Allowed: jpg, png, gif, webp.';
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $message = 'Image too large. Max 2MB.';
        } else {
            // ensure uploads directory exists
            $uploadDir = __DIR__ . '/../uploads/universities/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = $allowed[$mime];
            $filename = $university_id . '_' . time() . '.' . $ext;
            $target = $uploadDir . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $uploaded_image = $filename;
                // Optionally remove old image file (non-destructive: only if new uploaded)
                if (!empty($image) && file_exists($uploadDir . $image)) {
                    @unlink($uploadDir . $image);
                }
            } else {
                $message = 'Failed to move uploaded file.';
            }
        }
    }

    if (empty($message)) {
        if ($uploaded_image) {
            $stmt = $conn->prepare('UPDATE universities SET name = ?, description = ?, location = ?, image = ? WHERE id = ?');
            $stmt->bind_param('ssssi', $new_name, $new_description, $new_location, $uploaded_image, $university_id);
        } else {
            $stmt = $conn->prepare('UPDATE universities SET name = ?, description = ?, location = ? WHERE id = ?');
            $stmt->bind_param('sssi', $new_name, $new_description, $new_location, $university_id);
        }
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: ../welcome.php');
            exit;
        } else {
            $message = 'Error updating profile.';
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit University Profile</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    min-height: 100vh;
    margin: 0;
}
.container {
    max-width: 600px;
    margin: 48px auto;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.18);
    padding: 48px 38px 38px 38px;
    position: relative;
}
.header-row {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 18px;
}
.header-row i {
    font-size: 36px;
    color: #e67e22;
}
h2 {
    color: #3c3384;
    margin-bottom: 0;
    font-size: 2rem;
}
.back-link {
    display: inline-block;
    margin-bottom: 18px;
    color: #3c3384;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}
.back-link:hover {
    color: #e67e22;
}
form {
    background: #f9f9f9;
    border-radius: 10px;
    padding: 24px 20px 18px 20px;
    margin-bottom: 32px;
    box-shadow: 0 2px 8px rgba(60,51,132,0.08);
    display: flex;
    flex-direction: column;
    gap: 18px;
}
label {
    font-weight: 600;
    color: #3c3384;
    margin-bottom: 6px;
}
input[type="text"], textarea {
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1.08rem;
    background: #fff;
    transition: border 0.2s;
}
input[type="text"]:focus, textarea:focus {
    border-color: #3c3384;
    outline: none;
}
textarea {
    min-height: 80px;
    resize: vertical;
}
button {
    background: linear-gradient(90deg, #e67e22 60%, #3c3384 100%);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 12px 28px;
    font-size: 1.08rem;
    cursor: pointer;
    transition: background 0.2s;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(60,51,132,0.08);
}
button:hover {
    background: linear-gradient(90deg, #3c3384 60%, #e67e22 100%);
}
.message {
    color: #3c3384;
    font-weight: 600;
    margin-bottom: 12px;
    text-align: center;
}
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <div class="header-row">
        <i class="fa-solid fa-cogs"></i>
        <h2>Edit University Profile</h2>
    </div>
    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
    <label for="name">University Name</label>
    <input type="text" name="name" id="name" value="<?= htmlspecialchars($name) ?>" required>
    <label for="description">Description</label>
    <textarea name="description" id="description" placeholder="Describe your university..."><?= htmlspecialchars($description) ?></textarea>
    <label for="location">Location</label>
    <input type="text" name="location" id="location" value="<?= htmlspecialchars($location) ?>" placeholder="Enter location">
    <label for="image">Cover Image (optional, max 2MB)</label>
    <?php if (!empty($image) && file_exists(__DIR__ . '/../uploads/universities/' . $image)): ?>
        <div style="margin-bottom:8px;"><img src="../uploads/universities/<?= htmlspecialchars($image) ?>" alt="Current image" style="max-width:180px;border-radius:8px;display:block;" /></div>
    <?php endif; ?>
    <input type="file" name="image" id="image" accept="image/*">
    <button type="submit"><i class="fa-solid fa-save"></i> Save Changes</button>
    </form>
</div>
</body>
</html>
