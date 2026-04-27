<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

require_login($BASE_URL);
$page_title = 'Dashboard - CollabConnect';

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare('SELECT id, project_name, required_skills, members_needed, category, created_at FROM projects WHERE owner_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$createdProjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conn->prepare('SELECT p.id, p.project_name, p.category, jr.status, jr.created_at FROM join_requests jr JOIN projects p ON p.id = jr.project_id WHERE jr.user_id = ? ORDER BY jr.created_at DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$joinedProjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conn->prepare('SELECT p.id, p.project_name, p.required_skills, p.category, u.name AS owner_name FROM projects p JOIN users u ON u.id = p.owner_id WHERE p.owner_id != ? ORDER BY p.created_at DESC LIMIT 6');
$stmt->bind_param('i', $userId);
$stmt->execute();
$availableProjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5">
    <h2 class="section-title">Dashboard</h2>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="feature-card">
                <h5>Projects you created</h5>
                <p class="text-muted"><?php echo count($createdProjects); ?> active projects</p>
                <a class="btn btn-outline-dark btn-sm" href="<?php echo base_url('create_project.php'); ?>">Create new</a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="feature-card">
                <h5>Projects you joined</h5>
                <p class="text-muted"><?php echo count($joinedProjects); ?> requests sent</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="feature-card">
                <h5>Explore new teams</h5>
                <p class="text-muted"><?php echo count($availableProjects); ?> fresh projects</p>
                <a class="btn btn-outline-dark btn-sm" href="<?php echo base_url('projects.php'); ?>">Browse all</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-lg-6">
            <div class="form-card">
                <h4 class="mb-3">Your projects</h4>
                <?php if ($createdProjects): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($createdProjects as $project): ?>
                            <li class="list-group-item">
                                <strong><?php echo e($project['project_name']); ?></strong>
                                <div class="project-meta">Skills: <?php echo e($project['required_skills']); ?> | Category: <?php echo e($project['category']); ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">You have not created any projects yet.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-card">
                <h4 class="mb-3">Join requests</h4>
                <?php if ($joinedProjects): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($joinedProjects as $join): ?>
                            <li class="list-group-item">
                                <strong><?php echo e($join['project_name']); ?></strong>
                                <div class="project-meta">Status: <?php echo e(ucfirst($join['status'])); ?> | Category: <?php echo e($join['category']); ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">No join requests yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h3 class="section-title">Fresh projects</h3>
        <div class="row g-4">
            <?php foreach ($availableProjects as $project): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <h5><?php echo e($project['project_name']); ?></h5>
                        <div class="project-meta">Owner: <?php echo e($project['owner_name']); ?></div>
                        <div class="mt-2">
                            <span class="badge-skill"><?php echo e($project['category']); ?></span>
                        </div>
                        <div class="mt-3">
                            <a class="btn btn-outline-dark btn-sm" href="<?php echo base_url('projects.php'); ?>">View details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$availableProjects): ?>
                <p class="text-muted">No projects available yet.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
