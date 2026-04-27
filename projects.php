<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$page_title = 'Projects - CollabConnect';
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = 'SELECT p.id, p.project_name, p.description, p.required_skills, p.members_needed, p.category, p.contact_email, u.name AS owner_name FROM projects p JOIN users u ON u.id = p.owner_id';

if ($q !== '' && $category !== '') {
    $sql .= ' WHERE (p.project_name LIKE ? OR p.required_skills LIKE ? OR p.description LIKE ?) AND p.category = ?';
} elseif ($q !== '') {
    $sql .= ' WHERE (p.project_name LIKE ? OR p.required_skills LIKE ? OR p.description LIKE ?)';
} elseif ($category !== '') {
    $sql .= ' WHERE p.category = ?';
}

$sql .= ' ORDER BY p.created_at DESC';
$stmt = $conn->prepare($sql);

if ($q !== '' && $category !== '') {
    $like = '%' . $q . '%';
    $stmt->bind_param('ssss', $like, $like, $like, $category);
} elseif ($q !== '') {
    $like = '%' . $q . '%';
    $stmt->bind_param('sss', $like, $like, $like);
} elseif ($category !== '') {
    $stmt->bind_param('s', $category);
}

$stmt->execute();
$projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
    <h2 class="section-title">Explore projects</h2>
    <form method="get" class="row g-3 align-items-end mb-4">
        <div class="col-md-6">
            <label class="form-label">Search by skill or keyword</label>
            <input type="text" name="q" class="form-control" value="<?php echo e($q); ?>" placeholder="Python, UI/UX, mobile app">
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?php echo e($category); ?>" placeholder="AI, Web, Mobile">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <div class="row g-4">
        <?php foreach ($projects as $project): ?>
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <h5><?php echo e($project['project_name']); ?></h5>
                    <div class="project-meta">Owner: <?php echo e($project['owner_name']); ?></div>
                    <p class="text-muted mt-2"><?php echo e($project['description']); ?></p>
                    <div class="mb-2">
                        <span class="badge-skill"><?php echo e($project['category']); ?></span>
                    </div>
                    <div class="project-meta">Skills: <?php echo e($project['required_skills']); ?></div>
                    <div class="project-meta">Members needed: <?php echo e($project['members_needed']); ?></div>
                    <form method="post" action="<?php echo base_url('join_project.php'); ?>" class="mt-3">
                        <input type="hidden" name="project_id" value="<?php echo e($project['id']); ?>">
                        <button type="submit" class="btn btn-outline-dark w-100">Join Project</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$projects): ?>
            <p class="text-muted">No projects found yet. Try a different search.</p>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
