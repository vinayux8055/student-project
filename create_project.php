<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

require_login($BASE_URL);
$page_title = 'Create Project - CollabConnect';
$errors = [];

$projectName = '';
$description = '';
$requiredSkills = '';
$membersNeeded = '';
$category = '';
$contactEmail = $_SESSION['user_email'] ?? '';

if (is_post()) {
    $projectName = trim($_POST['project_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $requiredSkills = trim($_POST['required_skills'] ?? '');
    $membersNeeded = (int)($_POST['members_needed'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $contactEmail = trim($_POST['contact_email'] ?? '');

    if ($projectName === '') {
        $errors[] = 'Project name is required.';
    }
    if ($description === '') {
        $errors[] = 'Project description is required.';
    }
    if ($membersNeeded <= 0) {
        $errors[] = 'Members needed must be greater than zero.';
    }
    if (!filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid contact email is required.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO projects (project_name, description, required_skills, members_needed, category, contact_email, owner_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssissi', $projectName, $description, $requiredSkills, $membersNeeded, $category, $contactEmail, $_SESSION['user_id']);
        $stmt->execute();

        set_flash('success', 'Project created successfully.');
        redirect(base_url('pages/dashboard.php'));
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <h2 class="section-title">Create a project</h2>
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Project Name</label>
                        <input type="text" name="project_name" class="form-control" value="<?php echo e($projectName); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Project Description</label>
                        <textarea name="description" class="form-control" rows="4" required><?php echo e($description); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Required Skills</label>
                        <input type="text" name="required_skills" class="form-control" value="<?php echo e($requiredSkills); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Members Needed</label>
                        <input type="number" name="members_needed" class="form-control" min="1" value="<?php echo e($membersNeeded); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Project Category</label>
                        <input type="text" name="category" class="form-control" value="<?php echo e($category); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Email</label>
                        <input type="email" name="contact_email" class="form-control" value="<?php echo e($contactEmail); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Publish Project</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
