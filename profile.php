<?php
require_once 'config.php';

// Ensure user is logged in
requireLogin();

$conn = getDBConnection();

// Handle profile picture removal
if (isset($_POST['remove_profile_pic'])) {
    $select_sql = "SELECT profile_pic FROM candidates WHERE id = ?";
    $select_stmt = $conn->prepare($select_sql);
    $select_stmt->bind_param("i", $_SESSION['user_id']);
    $select_stmt->execute();
    $select_stmt->bind_result($pic_path);
    $select_stmt->fetch();
    $select_stmt->close();
    if ($pic_path && file_exists($pic_path)) {
        unlink($pic_path);
    }
    $update_sql = "UPDATE candidates SET profile_pic = NULL WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("i", $_SESSION['user_id']);
    if ($update_stmt->execute()) {
        $success = 'Profile picture removed successfully!';
    } else {
        $error = 'Error removing profile picture.';
    }
}

// --- Profile Picture Upload/Change ---
if (isset($_POST['upload_profile_pic']) && isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 2 * 1024 * 1024; // 2MB
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error uploading profile picture.';
    } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed_types)) {
        $error = 'Invalid file type. Only JPG, PNG, and GIF are allowed.';
    } elseif ($file['size'] > $max_size) {
        $error = 'File size exceeds 2MB.';
    } else {
        // Remove previous profile picture if it exists
        $select_sql = "SELECT profile_pic FROM candidates WHERE id = ?";
        $select_stmt = $conn->prepare($select_sql);
        $select_stmt->bind_param("i", $_SESSION['user_id']);
        $select_stmt->execute();
        $select_stmt->bind_result($old_pic_path);
        $select_stmt->fetch();
        $select_stmt->close();
        if ($old_pic_path && file_exists($old_pic_path)) {
            unlink($old_pic_path);
        }
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $profile_pic_path = UPLOAD_DIR . 'profile_' . $_SESSION['user_id'] . '_' . uniqid() . '.' . $ext;
        if (!file_exists(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0777, true);
        }
        if (move_uploaded_file($file['tmp_name'], $profile_pic_path)) {
            $update_sql = "UPDATE candidates SET profile_pic = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $profile_pic_path, $_SESSION['user_id']);
            if ($update_stmt->execute()) {
                $success = 'Profile picture updated successfully!';
            } else {
                $error = 'Error saving profile picture to database.';
            }
        } else {
            $error = 'Error saving uploaded file.';
        }
    }
}

// Get user data
$sql = "SELECT * FROM candidates WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Montserrat', 'Roboto', Arial, sans-serif;
            background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
            min-height: 100vh;
        }
        .profile-section {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding-top: 40px;
            background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
        }
        .profile-container {
            max-width: 420px;
            margin: 60px auto 0 auto;
            background: rgba(255,255,255,0.25);
            border-radius: 32px;
            box-shadow: 0 12px 48px 0 rgba(78,84,200,0.16), 0 1.5px 8px 0 rgba(255,127,80,0.08);
            padding: 48px 38px 38px 38px;
            text-align: center;
            backdrop-filter: blur(18px);
            border: 1.5px solid rgba(78,84,200,0.13);
            position: relative;
            overflow: visible;
        }
        .profile-avatar-upload {
            position: relative;
            display: inline-block;
            margin-bottom: 28px;
        }
        .profile-avatar-img {
            width: 124px;
            height: 124px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #4e54c8;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            box-shadow: 0 4px 32px rgba(78,84,200,0.16);
            transition: box-shadow 0.25s, border 0.25s;
        }
        .profile-avatar-actions {
            display: flex;
            flex-direction: row;
            gap: 18px;
            margin-top: 18px;
            justify-content: center;
            align-items: center;
        }
        .profile-avatar-btn.main, .profile-avatar-btn.remove {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 24px;
            font-size: 1.08rem;
            font-weight: 600;
            border: none;
            outline: none;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s, transform 0.16s;
            box-shadow: 0 2px 10px rgba(78,84,200,0.13);
        }
        .profile-avatar-btn.main {
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: #fff;
        }
        .profile-avatar-btn.main:hover {
            background: linear-gradient(135deg, #ff7f50, #ff9f50);
            transform: scale(1.04);
        }
        .profile-avatar-btn.remove {
            background: linear-gradient(135deg, #dc3545, #ff9f50);
            color: #fff;
        }
        .profile-avatar-btn.remove:hover:not([disabled]) {
            background: linear-gradient(135deg, #b71c1c, #ff7f50);
            transform: scale(1.04);
        }
        .profile-avatar-btn[disabled], .profile-avatar-btn.remove[disabled] {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .profile-card-title {
            margin-bottom: 10px;
            color: #4e54c8;
            letter-spacing: 1.5px;
            font-size: 2.3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4e54c8 30%, #8f94fb 70%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .profile-card-welcome {
            font-size: 1.15rem;
            color: #555;
            margin-bottom: 32px;
            font-weight: 500;
        }
        .profile-info-list {
            text-align: left;
            margin-bottom: 38px;
            background: rgba(255,255,255,0.5);
            border-radius: 14px;
            padding: 24px 22px 18px 22px;
            box-shadow: 0 2px 18px rgba(78,84,200,0.09);
        }
        .profile-info-list .info-row {
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 1.09rem;
        }
        .profile-info-list .info-label {
            font-weight: 600;
            color: #4e54c8;
            min-width: 110px;
        }
        .profile-info-list .info-value {
            color: #222;
            font-weight: 500;
        }
        .profile-btn-row {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-top: 22px;
        }
        .profile-btn {
            padding: 12px 28px;
            border-radius: 24px;
            font-weight: 600;
            font-size: 1.08rem;
            border: none;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: #fff;
            box-shadow: 0 2px 8px rgba(78,84,200,0.13);
            transition: background 0.2s, box-shadow 0.2s, transform 0.16s;
            cursor: pointer;
            outline: none;
        }
        .profile-btn:hover {
            background: linear-gradient(135deg, #ff7f50, #ff9f50);
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 8px 25px rgba(255, 127, 80, 0.20);
        }
        .profile-success, .profile-error {
            margin: 0 auto 18px auto;
            max-width: 330px;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(78,84,200,0.09);
        }
        .profile-success {
            color: #2e7d32;
            background: #e7ffe7;
            border: 1.5px solid #a5d6a7;
        }
        .profile-error {
            color: #c62828;
            background: #ffeaea;
            border: 1.5px solid #ef9a9a;
        }
        @media (max-width: 600px) {
            .profile-container {
                padding: 18vw 2vw 7vw 2vw;
                max-width: 96vw;
            }
            .profile-info-list {
                padding: 7vw 2vw 5vw 2vw;
            }
            .profile-avatar-img {
                width: 28vw;
                height: 28vw;
                min-width: 90px;
                min-height: 90px;
            }
        }
        .camera-icon {
            position: absolute;
            bottom: 8px;
            right: 8px;
            background: #4e54c8;
            color: #fff;
            border-radius: 50%;
            padding: 8px;
            font-size: 1.1rem;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(78,84,200,0.15);
        }
        .profile-avatar-img {
            font-size: 120px;
            color: #4e54c8;
            background: #f1f1f1;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            object-fit: cover;
            box-shadow: 0 2px 8px rgba(78,84,200,0.13);
            display: block;
            margin: 0 auto 16px auto;
        }
        .inline-form {
            display: inline;
        }
        .profile-title {
            margin-bottom: 8px;
            color: #4e54c8;
            letter-spacing: 1px;
            font-size: 2.1rem;
            font-weight: 600;
            text-align: center;
        }
        .profile-welcome {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 30px;
            text-align: center;
        }
        .profile-info-list {
            text-align: left;
            margin-bottom: 35px;
            background: rgba(255,255,255,0.5);
            border-radius: 14px;
            padding: 24px 22px 18px 22px;
            box-shadow: 0 2px 18px rgba(78,84,200,0.09);
        }
        .info-row {
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 1.09rem;
        }
        .info-label {
            font-weight: 600;
            color: #4e54c8;
            min-width: 110px;
        }
        .info-value {
            color: #222;
            font-weight: 500;
        }
        .resume-link {
            color: #ff7f50;
            text-decoration: underline;
            font-weight: 500;
            transition: color 0.2s;
        }
        .resume-link:hover {
            color: #4e54c8;
        }
        .profile-btn-row {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 24px;
        }
        .profile-btn {
            padding: 10px 30px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.08rem;
            border: none;
            outline: none;
            transition: background 0.3s, color 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(78,84,200,0.13);
            cursor: pointer;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: #fff;
            display: inline-block;
        }
        .profile-btn:hover {
            background: linear-gradient(135deg, #ff7f50, #ff9f50);
            color: #fff;
            box-shadow: 0 8px 25px rgba(255, 127, 80, 0.20);
        }
        .logout-btn {
            background: linear-gradient(135deg, #ff7f50, #ff9f50);
        }
        .logout-btn:hover {
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
        }
        /* Fade-in animation for smooth content entrance */
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Enhanced focus states for accessibility */
        .profile-avatar-btn:focus, .profile-btn:focus, .resume-link:focus, .profile-avatar-upload:focus-within {
            outline: 3px solid #4e54c8;
            outline-offset: 2px;
            box-shadow: 0 0 0 4px #8f94fb33;
        }
        .profile-avatar-btn:active, .profile-btn:active {
            transform: scale(0.97);
        }
        /* Responsive improvements for avatar and buttons */
        @media (max-width: 600px) {
            .profile-avatar-img {
                width: 108px;
                height: 108px;
            }
            .profile-btn-row {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
<div class="profile-section fade-in" id="mainProfileContent">
    <div class="profile-avatar-outer" style="display: flex; flex-direction: column; align-items: center; justify-content: flex-start; width: 100%; margin-top: 32px;">
        <?php if (isset($success)): ?>
            <div class="profile-success" tabindex="0" aria-live="polite"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="profile-error" tabindex="0" aria-live="assertive"><?php echo $error; ?></div>
        <?php endif; ?>
        <div class="profile-avatar-img-wrapper" style="position: relative; display: inline-block; margin-bottom: 12px;">
            <?php if (!empty($user['profile_pic']) && file_exists($user['profile_pic'])): ?>
                <img src="<?php echo htmlspecialchars($user['profile_pic']) . '?v=' . time(); ?>" alt="Profile picture of <?php echo htmlspecialchars($user['name']); ?>" class="profile-avatar-img" loading="lazy">
                <form action="profile.php" method="post" enctype="multipart/form-data" id="changeAvatarForm" class="inline-form avatar-overlay-btn" style="position: absolute; bottom: 10px; right: 10px; margin: 0;">
                    <input type="file" id="profilePicInput" name="profile_pic" accept="image/*" aria-label="Profile photo file input" style="display:none;" onchange="onProfilePicChange()">
                    <input type="hidden" name="upload_profile_pic" value="1">
                    <button type="button" class="profile-avatar-btn main" id="triggerFileBtn" title="Change Photo" aria-label="Change Photo" style="padding: 10px; border-radius: 50%; min-width: 0; min-height: 0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-camera"></i>
                    </button>
                    <button type="submit" id="uploadPhotoBtn" class="profile-avatar-btn main" style="display: none; padding: 10px; border-radius: 50%; min-width: 0; min-height: 0; width: 40px; height: 40px; position: absolute; top: -50px; right: 0;" title="Upload Photo" aria-label="Upload Photo">
                        <i class="fas fa-upload"></i>
                    </button>
                </form>
                <form action="profile.php" method="post" class="inline-form avatar-overlay-btn" style="position: absolute; bottom: 10px; left: 10px; margin: 0;">
                    <button type="submit" name="remove_profile_pic" class="profile-avatar-btn remove" title="Remove profile photo" aria-label="Remove profile photo" style="padding: 10px; border-radius: 50%; min-width: 0; min-height: 0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; <?php if (empty($user['profile_pic']) || !file_exists($user['profile_pic'])): ?>opacity:0.5;cursor:not-allowed;<?php endif; ?>"
                        <?php if (empty($user['profile_pic']) || !file_exists($user['profile_pic'])): ?>disabled title="No photo to remove"<?php endif; ?>>
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            <?php else: ?>
                <img src="assets/default-avatar.png" alt="Default profile avatar" class="profile-avatar-img" loading="lazy" style="margin-top: 0;">
                <form action="profile.php" method="post" enctype="multipart/form-data" id="changeAvatarForm" class="inline-form avatar-overlay-btn" style="position: absolute; bottom: 10px; right: 10px; margin: 0;">
                    <input type="file" id="profilePicInput" name="profile_pic" accept="image/*" aria-label="Profile photo file input" style="display:none;" onchange="onProfilePicChange()">
                    <input type="hidden" name="upload_profile_pic" value="1">
                    <button type="button" class="profile-avatar-btn main" id="triggerFileBtn" title="Add Photo" aria-label="Add Photo" style="padding: 10px; border-radius: 50%; min-width: 0; min-height: 0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-camera"></i>
                    </button>
                    <button type="submit" id="uploadPhotoBtn" class="profile-avatar-btn main" style="display: none; padding: 10px; border-radius: 50%; min-width: 0; min-height: 0; width: 40px; height: 40px; position: absolute; top: -50px; right: 0;" title="Upload Photo" aria-label="Upload Photo">
                        <i class="fas fa-upload"></i>
                    </button>
                </form>
            <?php endif; ?>
        </div>
        <div class="profile-social" style="margin-top: 10px;">
            <a href="https://www.linkedin.com/" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
            <a href="https://github.com/" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
            <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>" title="Email"><i class="fas fa-envelope"></i></a>
        </div>
        <div class="profile-welcome" style="margin-top: 8px; margin-bottom: 0; text-align: center;">
            Welcome, <?php echo htmlspecialchars(explode('@', $user['email'])[0]); ?>!
        </div>
    </div>
    <div class="animated-welcome" id="animatedWelcome"></div>
    <div class="profile-progress">
        <?php $fields = 0; if (!empty($user['profile_pic'])) $fields++; if (!empty($user['email'])) $fields++; if (!empty($user['resume_path'])) $fields++; $completion = intval(($fields/3)*100); ?>
        <div class="profile-progress-bar" style="width: <?php echo $completion; ?>%;"></div>
    </div>
    <div class="profile-card">
        <h2 class="profile-title" style="margin-bottom: 0;">My Profile</h2>
        <div class="profile-divider"></div>
        <div class="profile-info-list">
            <div class="info-row"><span class="info-label">Email:</span> <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span></div>
            <div class="info-row"><span class="info-label">Resume:</span> <?php if (!empty($user['resume_path'])): ?><a class="resume-link" href="<?php echo htmlspecialchars($user['resume_path']); ?>" target="_blank">View Resume</a><?php else: ?><span class="info-value">Not uploaded</span><?php endif; ?></div>
            <div class="info-row"><span class="info-label">Member Since:</span> <span class="info-value"><?php echo date('F d, Y', strtotime($user['submission_date'])); ?></span></div>
        </div>
        <div class="profile-divider"></div>
        <div class="profile-btn-row">
            <a href="main.php" class="profile-btn home-btn">Home</a>
            <a href="logout.php" class="profile-btn logout-btn">Logout</a>
        </div>
    </div>
</div>
<script>
// Modernize photo upload UI
function onProfilePicChange() {
    var input = document.getElementById('profilePicInput');
    var uploadBtn = document.getElementById('uploadPhotoBtn');
    var fileNameSpan = document.getElementById('fileName');
    var photoBtnText = document.getElementById('photoBtnText');
    if (input.files.length > 0) {
        uploadBtn.style.display = 'flex';
        uploadBtn.disabled = false;
        fileNameSpan.textContent = input.files[0].name;
        photoBtnText.textContent = 'Change Photo';
    } else {
        uploadBtn.style.display = 'none';
        uploadBtn.disabled = true;
        fileNameSpan.textContent = '';
        photoBtnText.textContent = '<?php echo (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) ? 'Change Photo' : 'Add Photo'; ?>';
    }
}
document.getElementById('triggerFileBtn').onclick = function(e) {
    e.preventDefault();
    document.getElementById('profilePicInput').click();
};
</script>
<style>
.profile-avatar-btn.main {
    background: linear-gradient(135deg, #4e54c8, #8f94fb);
    color: #fff;
    border: none;
    border-radius: 22px;
    padding: 10px 22px;
    font-size: 1.08rem;
    font-weight: 600;
    box-shadow: 0 2px 10px rgba(78,84,200,0.13);
    cursor: pointer;
    outline: none;
    transition: background 0.2s, box-shadow 0.2s, transform 0.18s;
    display: flex;
    align-items: center;
    gap: 6px;
}
.profile-avatar-btn.main:hover {
    background: linear-gradient(135deg, #ff7f50, #ff9f50);
    transform: scale(1.04);
}
.profile-avatar-btn.remove {
    background: linear-gradient(135deg, #dc3545, #ff9f50);
    color: #fff;
    border: none;
    border-radius: 22px;
    padding: 10px 22px;
    font-size: 1.08rem;
    font-weight: 600;
    box-shadow: 0 2px 10px rgba(220,53,69,0.13);
    cursor: pointer;
    outline: none;
    margin-left: 8px;
    transition: background 0.2s, box-shadow 0.2s, transform 0.18s;
    display: flex;
    align-items: center;
    gap: 6px;
}
.profile-avatar-btn.remove:hover:not([disabled]) {
    background: linear-gradient(135deg, #b71c1c, #ff7f50);
    transform: scale(1.04);
}
</style>
<script>
// Animate progress bar
window.addEventListener('DOMContentLoaded', function() {
    var bar = document.querySelector('.profile-progress-bar');
    bar.style.width = bar.style.width;
});
</script>
</body>
</html>
