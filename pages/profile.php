<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

require_login($BASE_URL);
$page_title = 'Profile - CollabConnect';

$userId = $_SESSION['user_id'];
$errors = [];

$stmt = $conn->prepare('SELECT name, email, skills, profile_photo, password FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$name = $user['name'] ?? '';
$email = $user['email'] ?? '';
$skills = $user['skills'] ?? '';
$profilePhoto = $user['profile_photo'] ?? '';
$currentHash = $user['password'] ?? '';

if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }

    if ($newPassword !== '') {
        if (strlen($newPassword) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        }
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'Password confirmation does not match.';
        }
    }

    if (!$errors && $email !== $user['email']) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
        $stmt->bind_param('si', $email, $userId);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already exists.';
        }
    }

    if (!empty($_FILES['profile_photo']['name'])) {
        $file = $_FILES['profile_photo'];
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file['type'], $allowed, true)) {
            $errors[] = 'Profile photo must be a JPG or PNG image.';
        } elseif ($file['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $filename = 'profile_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
            $destination = __DIR__ . '/../uploads/' . $filename;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $profilePhoto = 'uploads/' . $filename;
            } else {
                $errors[] = 'Failed to upload profile photo.';
            }
        }
    }

    if (!$errors) {
        $passwordHash = $currentHash;
        if ($newPassword !== '') {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $stmt = $conn->prepare('UPDATE users SET name = ?, email = ?, skills = ?, profile_photo = ?, password = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $name, $email, $skills, $profilePhoto, $passwordHash, $userId);
        $stmt->execute();

        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_skills'] = $skills;
        $_SESSION['user_photo'] = $profilePhoto;

        set_flash('success', 'Profile updated successfully.');
        redirect(base_url('pages/profile.php'));
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="form-card">
                <h2 class="section-title">Your profile</h2>
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo e($name); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e($email); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Skills</label>
                        <input type="text" name="skills" class="form-control" value="<?php echo e($skills); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Profile Photo</label>
                        <input type="file" name="profile_photo" class="form-control" accept="image/*">
                        <?php if ($profilePhoto): ?>
                            <div class="mt-2 text-muted">Current: <?php echo e($profilePhoto); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
