<?php
require_once 'includes/config.php';
requireLogin();

$user = currentUser();
$projects = array_filter(loadJson(PROJECTS_FILE), fn($p) => $p['user_id'] === $user['id']);
$tasks = array_filter(loadJson(TASKS_FILE), fn($t) => $t['user_id'] === $user['id']);

$totalProjects = count($projects);
$totalTasks = count($tasks);
$doneTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'done'));
$inProgress = count(array_filter($tasks, fn($t) => $t['status'] === 'in_progress'));
$todoTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'todo'));
$completionRate = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;

// Recent tasks
$recentTasks = array_slice(array_reverse($tasks), 0, 5);

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require_once 'includes/header.php';
?>

<div class="hero-banner mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-1">Welcome back, <?php echo htmlspecialchars(explode(' ', $user['name'])[0]); ?>! 👋</h1>
            <p class="mb-0 opacity-75">Here's what's happening with your projects today.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="projects.php?action=create" class="btn btn-light">
                <i class="bi bi-plus-lg me-1"></i> New Project
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">Total Projects</p>
                <div class="stat-value text-primary"><?php echo $totalProjects; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card success h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">Completed Tasks</p>
                <div class="stat-value text-success"><?php echo $doneTasks; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card warning h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">In Progress</p>
                <div class="stat-value text-warning"><?php echo $inProgress; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card danger h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">To Do</p>
                <div class="stat-value text-danger"><?php echo $todoTasks; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Task Status</h5>
            </div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-task me-2"></i>Recent Tasks</h5>
                <a href="tasks.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentTasks)): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p class="mt-2 mb-0">No tasks yet. Create a project to get started!</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentTasks as $task): ?>
                            <div class="list-group-item task-item priority-<?php echo $task['priority']; ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?php echo htmlspecialchars($task['title']); ?></strong>
                                        <div class="small text-muted">
                                            Due: <?php echo $task['due_date'] ? date('M d, Y', strtotime($task['due_date'])) : '—'; ?>
                                        </div>
                                    </div>
                                    <span class="badge badge-<?php echo $task['status']; ?>">
                                        <?php echo str_replace('_', ' ', ucfirst($task['status'])); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Projects Overview -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-folder me-2"></i>Your Projects</h5>
        <a href="projects.php" class="btn btn-sm btn-primary">Manage Projects</a>
    </div>
    <div class="card-body">
        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <i class="bi bi-folder-plus"></i>
                <p class="mt-2">No projects yet.</p>
                <a href="projects.php?action=create" class="btn btn-primary">Create First Project</a>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($projects as $p): 
                    $pTasks = array_filter($tasks, fn($t) => $t['project_id'] === $p['id']);
                    $pDone = count(array_filter($pTasks, fn($t) => $t['status'] === 'done'));
                    $pTotal = count($pTasks);
                    $progress = $pTotal > 0 ? round(($pDone / $pTotal) * 100) : 0;
                ?>
                <div class="col-md-6">
                    <div class="card project-card h-100" style="border-top-color: <?php echo htmlspecialchars($p['color']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h5>
                            <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($p['description'], 0, 90)); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-<?php echo $p['status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $p['status'])); ?>
                                </span>
                                <small class="text-muted"><?php echo $pDone; ?>/<?php echo $pTotal; ?> tasks</small>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar" style="width: <?php echo $progress; ?>%; background: <?php echo htmlspecialchars($p['color']); ?>"></div>
                            </div>
                            <a href="project.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary">Open Project</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['To Do', 'In Progress', 'Done'],
        datasets: [{
            data: [<?php echo $todoTasks; ?>, <?php echo $inProgress; ?>, <?php echo $doneTasks; ?>],
            backgroundColor: ['#64748b', '#3b82f6', '#10b981'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
