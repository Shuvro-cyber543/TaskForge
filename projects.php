<?php
require_once 'includes/config.php';
requireLogin();

$user = currentUser();
$projects = array_values(array_filter(loadJson(PROJECTS_FILE), fn($p) => $p['user_id'] === $user['id']));
$tasks = loadJson(TASKS_FILE);

$message = '';
$error = '';

// Handle Create / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $color = $_POST['color'] ?? '#4f46e5';

        if (strlen($title) < 3) {
            $error = 'Project title must be at least 3 characters.';
        } else {
            $allProjects = loadJson(PROJECTS_FILE);
            $allProjects[] = [
                'id' => generateId(),
                'user_id' => $user['id'],
                'title' => $title,
                'description' => $description,
                'status' => 'planning',
                'color' => $color,
                'created_at' => date('Y-m-d H:i:s')
            ];
            saveJson(PROJECTS_FILE, $allProjects);
            $message = 'Project created successfully!';
            $projects = array_values(array_filter(loadJson(PROJECTS_FILE), fn($p) => $p['user_id'] === $user['id']));
        }
    }

    if ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $allProjects = loadJson(PROJECTS_FILE);
        $allProjects = array_values(array_filter($allProjects, fn($p) => $p['id'] !== $id || $p['user_id'] !== $user['id']));
        saveJson(PROJECTS_FILE, $allProjects);

        // Also delete related tasks
        $allTasks = loadJson(TASKS_FILE);
        $allTasks = array_values(array_filter($allTasks, fn($t) => $t['project_id'] !== $id));
        saveJson(TASKS_FILE, $allTasks);

        $message = 'Project deleted.';
        $projects = array_values(array_filter(loadJson(PROJECTS_FILE), fn($p) => $p['user_id'] === $user['id']));
    }
}

$showCreate = isset($_GET['action']) && $_GET['action'] === 'create';

$pageTitle = 'Projects';
$activePage = 'projects';
require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1"><i class="bi bi-folder me-2"></i>Projects</h2>
        <p class="text-muted mb-0">Manage all your projects in one place</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="bi bi-plus-lg me-1"></i> New Project
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <?php if (empty($projects)): ?>
        <div class="col-12">
            <div class="card">
                <div class="empty-state">
                    <i class="bi bi-folder-plus"></i>
                    <p class="mt-3">You don't have any projects yet.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">Create Your First Project</button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($projects as $p):
            $pTasks = array_filter($tasks, fn($t) => $t['project_id'] === $p['id'] && $t['user_id'] === $user['id']);
            $pDone = count(array_filter($pTasks, fn($t) => $t['status'] === 'done'));
            $pTotal = count($pTasks);
            $progress = $pTotal > 0 ? round(($pDone / $pTotal) * 100) : 0;
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card project-card h-100" style="border-top-color: <?php echo htmlspecialchars($p['color']); ?>">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($p['title']); ?></h5>
                        <span class="badge badge-<?php echo $p['status']; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $p['status'])); ?>
                        </span>
                    </div>
                    <p class="card-text text-muted small flex-grow-1">
                        <?php echo htmlspecialchars($p['description'] ?: 'No description'); ?>
                    </p>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Progress</span>
                            <span><?php echo $progress; ?>%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width:<?php echo $progress; ?>%; background:<?php echo htmlspecialchars($p['color']); ?>"></div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <a href="project.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Open
                        </a>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete this project and all its tasks?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Project Title *</label>
                        <input type="text" name="title" class="form-control" required minlength="3" placeholder="e.g. Website Redesign">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Brief description of the project..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color Theme</label>
                        <input type="color" name="color" class="form-control form-control-color" value="#4f46e5">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($showCreate): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    new bootstrap.Modal(document.getElementById('createModal')).show();
});
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
