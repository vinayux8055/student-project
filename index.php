<?php
$page_title = 'CollabConnect - Find Teammates';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div class="hero-card">
                    <span class="badge text-bg-light mb-3">Collaboration made simple</span>
                    <h1>Find teammates who match your project goals.</h1>
                    <p>CollabConnect helps students and builders connect around shared skills, clear project needs, and a focused workflow.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a class="btn btn-primary" href="<?php echo base_url('pages/register.php'); ?>">Get Started</a>
                        <a class="btn btn-outline-dark" href="<?php echo base_url('projects.php'); ?>">Browse Projects</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="feature-card">
                    <h5>Live Snapshot</h5>
                    <p class="text-muted">Post a project and instantly reach the right builders.</p>
                    <div class="mt-3">
                        <div class="badge-skill">UI/UX</div>
                        <div class="badge-skill">PHP</div>
                        <div class="badge-skill">React</div>
                        <div class="badge-skill">Python</div>
                        <div class="badge-skill">MySQL</div>
                    </div>
                    <div class="mt-4">
                        <div class="project-meta">Current trend</div>
                        <strong>AI Study Buddy</strong>
                        <p class="text-muted">Looking for NLP + frontend</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="section-title">Why students use CollabConnect</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <h5>Skill-first matching</h5>
                <p class="text-muted">Search by skills, technologies, and categories to find the right fit fast.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <h5>Transparent requests</h5>
                <p class="text-muted">Join requests include a profile snapshot so owners can decide quickly.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card">
                <h5>Focused dashboards</h5>
                <p class="text-muted">Track created and joined projects in one place with status updates.</p>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="feature-card">
                <h5>Build projects that ship</h5>
                <p class="text-muted">Keep your project requirements clear and attract teammates who actually want to build.</p>
                <a class="btn btn-primary mt-3" href="<?php echo base_url('create_project.php'); ?>">Post a Project</a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="feature-card">
                <h5>Join teams that excite you</h5>
                <p class="text-muted">Apply with one click and send your skill summary directly to the owner.</p>
                <a class="btn btn-outline-dark mt-3" href="<?php echo base_url('projects.php'); ?>">Find a Team</a>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
