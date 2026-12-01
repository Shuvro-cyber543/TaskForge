<?php
require_once 'includes/config.php';
requireLogin();

$user = currentUser();
$tasks = array_values(array_filter(loadJson(TASKS_FILE), fn($t) => $t['user_id'] === $user['id']));
$projects = loadJson(PROJECTS_FILE);

// Map project titles
$projectMap = [];
foreach ($projects as $p) {
    $projectMap[$p['id']] = $p['title'];
}

$pageTitle = 'All Tasks';
$activePage = 'tasks';
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1"><i class="bi bi-check2-square me-2"></i>All Tasks</h2>
        <p class="text-muted mb-0">Overview of every task across your projects</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($tasks)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p class="mt-2">No tasks found. Create a project and add tasks.</p>
                <a href="projects.php" class="btn btn-primary">Go to Projects</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_reverse($tasks) as $t): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($t['title']); ?></strong>
                            </td>
                            <td>
                                <a href="project.php?id=<?php echo $t['project_id']; ?>">
                                    <?php echo htmlspecialchars($projectMap[$t['project_id']] ?? 'Unknown'); ?>
                                </a>
                            </td>
                            <td>
                                <span class="priority-<?php echo $t['priority']; ?>">
                                    <?php echo ucfirst($t['priority']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $t['status']; ?>">
                                    <?php echo str_replace('_', ' ', ucfirst($t['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $t['due_date'] ? date('M d, Y', strtotime($t['due_date'])) : '—'; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
