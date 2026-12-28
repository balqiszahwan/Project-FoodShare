<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Staff and Admin access only
if (
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role'] ?? '', ['staff', 'admin', 'administrator'], true)
) {
    header("Location: ../authentication/login.php");
    exit();
}

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$message = '';
$error = '';

$stmt = $pdo->prepare(
    "SELECT users.user_id, users.full_name, users.email,
            users.phone, users.address, users.profile_image,
            users.status, users.created_at, roles.role_name
     FROM users
     INNER JOIN roles ON users.role_id = roles.role_id
     WHERE users.user_id = ?"
);

$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User profile not found.");
}

// Save profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please refresh the page.";
    } else {

        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $profileImage = $user['profile_image'];

        if ($fullName === '') {
            $error = "Full name cannot be empty.";
        } elseif (strlen($fullName) > 100) {
            $error = "Full name must not exceed 100 characters.";
        } elseif (strlen($phone) > 30) {
            $error = "Phone number must not exceed 30 characters.";
        }

        // Handle profile image upload
        if (
            $error === '' &&
            isset($_FILES['profile_image']) &&
            $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
                $error = "Image upload failed.";
            } elseif ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
                $error = "Image must be smaller than 2MB.";
            } else {

                $imageInfo = getimagesize($_FILES['profile_image']['tmp_name']);

                if ($imageInfo === false) {
                    $error = "Please upload a valid image.";
                } else {

                    $allowedTypes = [
                        IMAGETYPE_JPEG => 'jpg',
                        IMAGETYPE_PNG => 'png',
                        IMAGETYPE_WEBP => 'webp'
                    ];

                    $imageType = $imageInfo[2];

                    if (!isset($allowedTypes[$imageType])) {
                        $error = "Only JPG, PNG and WEBP images are allowed.";
                    } else {

                        $extension = $allowedTypes[$imageType];
                        $newFileName = bin2hex(random_bytes(16)) . '.' . $extension;

                        $uploadDirectory = __DIR__ . '/../../uploads/profile/';

                        if (!is_dir($uploadDirectory)) {
                            $error = "Upload folder does not exist.";
                        } elseif (
                            !move_uploaded_file(
                                $_FILES['profile_image']['tmp_name'],
                                $uploadDirectory . $newFileName
                            )
                        ) {
                            $error = "Unable to save uploaded image.";
                        } else {
                            $profileImage = 'uploads/profile/' . $newFileName;
                        }
                    }
                }
            }
        }

        if ($error === '') {

            $update = $pdo->prepare(
                "UPDATE users
                 SET full_name = ?,
                     phone = ?,
                     address = ?,
                     profile_image = ?
                 WHERE user_id = ?"
            );

            $update->execute([
                $fullName,
                $phone !== '' ? $phone : null,
                $address !== '' ? $address : null,
                $profileImage,
                $_SESSION['user_id']
            ]);

            $_SESSION['full_name'] = $fullName;

            header("Location: profile.php?saved=1");
            exit();
        }
    }

    // Reload current information after an unsuccessful save
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['saved'])) {
    $message = "Profile updated successfully!";
}

$editMode = isset($_GET['edit']) || $_SERVER['REQUEST_METHOD'] === 'POST';

$initials = strtoupper(substr($user['full_name'], 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | FoodShare</title>

    <link rel="stylesheet" href="../../css/staff-dashboard.css">

    <style>
        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 850px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-bottom: 30px;
        }

        .profile-picture {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e5eee9;
        }

        .profile-placeholder {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: #183d32;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: bold;
        }

        .profile-header h2 {
            margin: 0 0 7px;
            color: #183d32;
        }

        .profile-header p {
            color: #777;
            margin: 4px 0;
        }

        .profile-section-title {
            color: #183d32;
            margin-bottom: 20px;
        }

        .profile-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .info-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }

        .info-group p {
            margin: 0;
            padding: 12px;
            background: #f5f7f6;
            border-radius: 7px;
            min-height: 20px;
            overflow-wrap: anywhere;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
            font: inherit;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 90px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .readonly {
            background: #f1f3f2;
            color: #666;
        }

        .profile-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .profile-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .edit-button,
        .save-button,
        .cancel-button {
            display: inline-block;
            padding: 12px 24px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        .edit-button,
        .save-button {
            background: #183d32;
            color: white;
        }

        .cancel-button {
            background: #e9eeeb;
            color: #333;
        }

        .message {
            padding: 12px;
            background: #e5f5e9;
            color: #216b35;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            padding: 12px;
            background: #fde8e8;
            color: #a12626;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .profile-info,
            .profile-form {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .profile-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <?php include __DIR__ . '/../administration/sidebar.php'; ?>

    <main class="main-content">

        <h1>My Profile</h1>
        <p>Manage your personal account information.</p>

        <div class="profile-card">

            <?php if ($message): ?>
                <div class="message">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="profile-header">

                <?php if (!empty($user['profile_image'])): ?>
                    <img
                        class="profile-picture"
                        src="../../<?= htmlspecialchars($user['profile_image']) ?>"
                        alt="Profile Picture"
                    >
                <?php else: ?>
                    <div class="profile-placeholder">
                        <?= htmlspecialchars($initials) ?>
                    </div>
                <?php endif; ?>

                <div>
                    <h2><?= htmlspecialchars($user['full_name']) ?></h2>
                    <p><?= htmlspecialchars($user['email']) ?></p>
                    <p><?= htmlspecialchars(ucfirst($user['role_name'])) ?> Account</p>
                </div>

            </div>

            <hr>

            <?php if (!$editMode): ?>

                <h2 class="profile-section-title">Personal Information</h2>

                <div class="profile-info">

                    <div class="info-group">
                        <label>Full Name</label>
                        <p><?= htmlspecialchars($user['full_name']) ?></p>
                    </div>

                    <div class="info-group">
                        <label>Email Address</label>
                        <p><?= htmlspecialchars($user['email']) ?></p>
                    </div>

                    <div class="info-group">
                        <label>Phone Number</label>
                        <p><?= htmlspecialchars($user['phone'] ?? 'Not provided') ?></p>
                    </div>

                    <div class="info-group">
                        <label>Role</label>
                        <p><?= htmlspecialchars(ucfirst($user['role_name'])) ?></p>
                    </div>

                    <div class="info-group">
                        <label>Address</label>
                        <p><?= htmlspecialchars($user['address'] ?? 'Not provided') ?></p>
                    </div>

                    <div class="info-group">
                        <label>Account Status</label>
                        <p><?= htmlspecialchars($user['status']) ?></p>
                    </div>

                    <div class="info-group">
                        <label>Account Created</label>
                        <p><?= htmlspecialchars($user['created_at']) ?></p>
                    </div>

                </div>

                <div class="profile-actions">
                    <a href="profile.php?edit=1" class="edit-button">
                        Edit Profile
                    </a>
                </div>

            <?php else: ?>

                <h2 class="profile-section-title">Edit Profile</h2>

                <form method="POST" enctype="multipart/form-data">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                    >

                    <div class="form-group">
                        <label>Profile Picture</label>

                        <input
                            type="file"
                            name="profile_image"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small>JPG, PNG or WEBP. Maximum 2MB.</small>
                    </div>

                    <div class="profile-form">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input
                                type="text"
                                name="full_name"
                                maxlength="100"
                                value="<?= htmlspecialchars($user['full_name']) ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input
                                type="email"
                                class="readonly"
                                value="<?= htmlspecialchars($user['email']) ?>"
                                readonly
                            >
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input
                                type="text"
                                name="phone"
                                maxlength="30"
                                value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <input
                                type="text"
                                class="readonly"
                                value="<?= htmlspecialchars(ucfirst($user['role_name'])) ?>"
                                readonly
                            >
                        </div>

                        <div class="form-group full-width">
                            <label>Address</label>
                            <textarea name="address"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>

                    </div>

                    <div class="profile-actions">
                        <button type="submit" class="save-button">
                            Save Changes
                        </button>

                        <a href="profile.php" class="cancel-button">
                            Cancel
                        </a>
                    </div>

                </form>

            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>
