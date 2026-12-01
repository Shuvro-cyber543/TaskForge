<?php
/**
 * TaskForge - Full Stack Project & Task Management System
 * Author: Suvra Chakraborty
 * Educational / Portfolio Project - Original Work
 */

define('APP_NAME', 'TaskForge');
define('APP_VERSION', '1.0.0');
define('APP_AUTHOR', 'Suvra Chakraborty');
define('BASE_PATH', dirname(__DIR__));
define('DATA_PATH', BASE_PATH . '/data');

// Ensure data directory exists
if (!is_dir(DATA_PATH)) {
    mkdir(DATA_PATH, 0755, true);
}

// Data files
define('USERS_FILE', DATA_PATH . '/users.json');
define('PROJECTS_FILE', DATA_PATH . '/projects.json');
define('TASKS_FILE', DATA_PATH . '/tasks.json');

session_start();

// Helper: load JSON
function loadJson($file) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
        return [];
    }
    $content = file_get_contents($file);
    return json_decode($content, true) ?: [];
}

// Helper: save JSON
function saveJson($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Auth helpers
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUser() {
    if (!isLoggedIn()) return null;
    $users = loadJson(USERS_FILE);
    foreach ($users as $u) {
        if ($u['id'] === $_SESSION['user_id']) return $u;
    }
    return null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Generate unique ID
function generateId() {
    return uniqid() . bin2hex(random_bytes(4));
}

// Seed demo data if empty
function seedDemoData() {
    $users = loadJson(USERS_FILE);
    if (empty($users)) {
        $adminId = generateId();
        $users = [
            [
                'id' => $adminId,
                'name' => 'Suvra Chakraborty',
                'email' => 'suvra@taskforge.dev',
                'password' => password_hash('demo1234', PASSWORD_DEFAULT),
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        saveJson(USERS_FILE, $users);

        // Demo projects
        $proj1 = generateId();
        $proj2 = generateId();
        $projects = [
            [
                'id' => $proj1,
                'user_id' => $adminId,
                'title' => 'Website Redesign',
                'description' => 'Complete redesign of company website with modern UI/UX and responsive layout.',
                'status' => 'in_progress',
                'color' => '#6366f1',
                'created_at' => date('Y-m-d H:i:s', strtotime('-12 days'))
            ],
            [
                'id' => $proj2,
                'user_id' => $adminId,
                'title' => 'Mobile App MVP',
                'description' => 'Build MVP of the new mobile application for iOS and Android.',
                'status' => 'planning',
                'color' => '#10b981',
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))
            ]
        ];
        saveJson(PROJECTS_FILE, $projects);

        // Demo tasks
        $tasks = [
            [
                'id' => generateId(),
                'project_id' => $proj1,
                'user_id' => $adminId,
                'title' => 'Create wireframes',
                'description' => 'Design low-fidelity wireframes for all main pages',
                'status' => 'done',
                'priority' => 'high',
                'due_date' => date('Y-m-d', strtotime('-8 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-11 days'))
            ],
            [
                'id' => generateId(),
                'project_id' => $proj1,
                'user_id' => $adminId,
                'title' => 'Implement responsive navbar',
                'description' => 'Build mobile-first navigation component',
                'status' => 'done',
                'priority' => 'medium',
                'due_date' => date('Y-m-d', strtotime('-3 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'id' => generateId(),
                'project_id' => $proj1,
                'user_id' => $adminId,
                'title' => 'Homepage hero section',
                'description' => 'Design and code the hero section with animations',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => date('Y-m-d', strtotime('+2 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))
            ],
            [
                'id' => generateId(),
                'project_id' => $proj1,
                'user_id' => $adminId,
                'title' => 'Contact form backend',
                'description' => 'PHP form handling + email notification',
                'status' => 'todo',
                'priority' => 'medium',
                'due_date' => date('Y-m-d', strtotime('+7 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
            ],
            [
                'id' => generateId(),
                'project_id' => $proj2,
                'user_id' => $adminId,
                'title' => 'Define user stories',
                'description' => 'Write detailed user stories for MVP features',
                'status' => 'done',
                'priority' => 'high',
                'due_date' => date('Y-m-d', strtotime('-1 day')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))
            ],
            [
                'id' => generateId(),
                'project_id' => $proj2,
                'user_id' => $adminId,
                'title' => 'Setup Flutter project',
                'description' => 'Initialize Flutter project structure and dependencies',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => date('Y-m-d', strtotime('+3 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
            ],
            [
                'id' => generateId(),
                'project_id' => $proj2,
                'user_id' => $adminId,
                'title' => 'Authentication screens',
                'description' => 'Login, Register and Forgot Password UI',
                'status' => 'todo',
                'priority' => 'medium',
                'due_date' => date('Y-m-d', strtotime('+10 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ]
        ];
        saveJson(TASKS_FILE, $tasks);
    }
}

seedDemoData();
?>
