<?php
require_once 'includes/config.php';
requireLogin();

$user = currentUser();
$id = $_GET['id'] ?? '';

$allProjects = loadJson(PROJECTS_FILE);
$project = null;
foreach ($allProjects as $p) {
    if ($p['id'] === $id && $p['user_id'] === $user['id']) {
        $project = $p;
        break;
    }
}

if (!$project) {
    header('Location: projects.php');
    exit;
}

$allTasks = loadJson(TASKS_FILE);
$tasks = array_values(array_filter($allTasks, fn($t) => $t['project_id'] === $id));

$message = '';
$error = '';

// Handle task actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_task') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $priority = $_POST['priority'] ?? 'medium';
        $due_date = $_POST['due_date'] ?? null;

        if (strlen($title) < 2) {
            $error = 'Task title is required.';
        } else {
            $allTasks[] = [
                'id' => generateId(),
                'project_id' => $id,
                'user_id' => $user['id'],
                'title' => $title,
                'description' => $description,
                'status' => 'todo',
                'priority' => $priority,
                'due_date' => $due_date ?: null,
                'created_at' => date('Y-m-d H:i:s')
            ];
            saveJson(TASKS_FILE, $allTasks);
            $message = 'Task added!';
            $tasks = array_values(array_filter(loadJson(TASKS_FILE), fn($t) => $t['project_id'] === $id));
        }
    }

    if ($action === 'update_status') {
        $taskId = $_POST['task_id'] ?? '';
        $newStatus = $_POST['status'] ?? '';
        foreach ($allTasks as &$t) {
            if ($t['id'] === $taskId && $t['user_id'] === $user['id']) {
                $t['status'] = $newStatus;
                break;
            }
        }
        saveJson(TASKS_FILE, $allTasks);
        $tasks = array_values(array_filter(loadJson(TASKS_FILE), fn($t) => $t['project_id'] === $id));
        $message = 'Status updated.';
    }

    if ($action === 'delete_task') {
        $taskId = $_POST['task_id'] ?? '';
        $allTasks = array_values(array_filter($allTasks, fn($t) => $t['id'] !== $taskId || $t['user_id'] !== $user['id']));
        saveJson(TASKS_FILE, $allTasks);
        $tasks = array_values(array_filter(loadJson(TASKS_FILE), fn($t) => $t['project_id'] === $id));
        $message = 'Task deleted.';
    }
}

$done = count(array_filter($tasks, fn($t) => $t['status'] === 'done'));
$total = count($tasks);
$progress = $total > 0 ? round(($done / $total) * 100) : 0;

$pageTitle = $project['title'];
$activePage = 'projects';
require_once 'includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="projects.php">Projects</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($project['title']); ?></li>
            </ol>
        </nav>
        <h2 class="h4 mb-1" style="color: <?php echo htmlspecialchars($project['color']); ?>">
            <?php echo htmlspecialchars($project['title']); ?>
        </h2>
        <p class="text-muted mb-0"><?php echo htmlspecialchars($project['description']); ?></p>
    </div>
    <div class="mt-2">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
            <i class="bi bi-plus-lg me-1"></i> Add Task
        </button>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="stat-value text-primary"><?php echo $total; ?></div>
                <div class="text-muted small">Total Tasks</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="stat-value text-success"><?php echo $done; ?></div>
                <div class="text-muted small">Completed</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="stat-value"><?php echo $progress; ?>%</div>
                <div class="text-muted small">Progress</div>
                <div class="progress mt-2">
                    <div class="progress-bar" style="width:<?php echo $progress; ?>%; background:<?php echo htmlspecialchars($project['color']); ?>"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Tasks</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($tasks)): ?>
            <div class="empty-state">
                <i class="bi bi-check2-square"></i>
                <p class="mt-2">No tasks in this project yet.</p>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">Add First Task</button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Task</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th width="140">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $t): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($t['title']); ?></strong>
                                <?php if ($t['description']): ?>
                                    <div class="small text-muted"><?php echo htmlspecialchars(substr($t['description'], 0, 60)); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="priority-<?php echo $t['priority']; ?>">
                                    <?php echo ucfirst($t['priority']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="task_id" value="<?php echo $t['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                                        <option value="todo" <?php echo $t['status']==='todo'?'selected':''; ?>>To Do</option>
                                        <option value="in_progress" <?php echo $t['status']==='in_progress'?'selected':''; ?>>In Progress</option>
                                        <option value="done" <?php echo $t['status']==='done'?'selected':''; ?>>Done</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <?php echo $t['due_date'] ? date('M d, Y', strtotime($t['due_date'])) : '—'; ?>
                            </td>
                            <td>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this task?');">
                                    <input type="hidden" name="action" value="delete_task">
                                    <input type="hidden" name="task_id" value="<?php echo $t['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add_task">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Task Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
