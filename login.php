<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $users = loadJson(USERS_FILE);
    $found = null;
    foreach ($users as $u) {
        if (strtolower($u['email']) === strtolower($email)) {
            $found = $u;
            break;
        }
    }

    if ($found && password_verify($password, $found['password'])) {
        $_SESSION['user_id'] = $found['id'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TaskForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
    <div class="container">
        <div class="login-card card shadow">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-kanban text-primary" style="font-size:2.5rem;"></i>
                    <h2 class="h3 mt-2 mb-1">TaskForge</h2>
                    <p class="text-muted">Sign in to your account</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" required 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? 'suvra@taskforge.dev'); ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg" required 
                               value="demo1234">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0 text-muted small">
                        Demo Account: <code>suvra@taskforge.dev</code> / <code>demo1234</code>
                    </p>
                    <p class="mt-2 mb-0">
                        Don't have an account? <a href="register.php">Register</a>
                    </p>
                </div>
            </div>
        </div>
        <p class="text-center text-muted small mt-3">
            Created by <?php echo APP_AUTHOR; ?> • Portfolio Project
        </p>
    </div>
</body>
</html>
