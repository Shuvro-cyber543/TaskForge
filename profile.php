<?php
require_once 'includes/config.php';
requireLogin();

$user = currentUser();
$projects = array_filter(loadJson(PROJECTS_FILE), fn($p) => $p['user_id'] === $user['id']);
$tasks = array_filter(loadJson(TASKS_FILE), fn($t) => $t['user_id'] === $user['id']);

$pageTitle = 'Profile';
$activePage = '';
require_once 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                <div class="mb-3">
                    <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                </div>
                <h3 class="mb-1"><?php echo htmlspecialchars($user['name']); ?></h3>
                <p class="text-muted mb-2"><?php echo htmlspecialchars($user['email']); ?></p>
                <span class="badge bg-primary"><?php echo ucfirst($user['role']); ?></span>
                <p class="small text-muted mt-3 mb-0">
                    Member since <?php echo date('F Y', strtotime($user['created_at'])); ?>
                </p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="stat-value text-primary"><?php echo count($projects); ?></div>
                        <div class="text-muted small">Projects</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="stat-value text-success"><?php echo count($tasks); ?></div>
                        <div class="text-muted small">Total Tasks</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="stat-value text-warning">
                            <?php echo count(array_filter($tasks, fn($t) => $t['status'] === 'done')); ?>
                        </div>
                        <div class="text-muted small">Completed</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="mb-3">About TaskForge</h5>
                <p class="text-muted mb-0">
                    This is an educational full-stack portfolio project created by <strong><?php echo APP_AUTHOR; ?></strong>. 
                    It demonstrates user authentication, CRUD operations, dashboard analytics, and modern UI design using PHP + JSON storage + Bootstrap.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
