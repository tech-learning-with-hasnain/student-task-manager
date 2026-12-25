<?php
declare(strict_types=1);
require_once __DIR__ . '/includes.php';

session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$tasks = load_tasks();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(400);
        exit('Invalid request token. Please refresh the page and try again.');
    }

    $action = $_POST['action'] ?? '';
    $id = isset($_POST['id']) ? (string)$_POST['id'] : '';

    if ($action === 'add') {
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        if ($title === '') {
            $errors[] = 'Please enter a task title.';
        } elseif (mb_strlen($title) > 100) {
            $errors[] = 'Task title must be 100 characters or fewer.';
        } else {
            $tasks[] = [
                'id' => bin2hex(random_bytes(8)),
                'title' => $title,
                'description' => mb_substr($description, 0, 500),
                'completed' => false,
                'created_at' => date('Y-m-d H:i:s')
            ];
            save_tasks($tasks);
            header('Location: index.php?added=1');
            exit;
        }
    } elseif ($action === 'toggle' || $action === 'delete') {
        foreach ($tasks as $key => $task) {
            if (($task['id'] ?? '') === $id) {
                if ($action === 'toggle') {
                    $tasks[$key]['completed'] = !($task['completed'] ?? false);
                } else {
                    unset($tasks[$key]);
                }
                break;
            }
        }
        save_tasks(array_values($tasks));
        header('Location: index.php');
        exit;
    }
}

$tasks = load_tasks();
$total = count($tasks);
$done = count(array_filter($tasks, fn($task) => !empty($task['completed'])));
$pending = $total - $done;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A simple student task manager built with PHP, HTML and CSS.">
    <title>StudyFlow — Student Task Manager</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">S</span> StudyFlow</a>
    <span class="top-note">A calmer way to manage your study day</span>
</header>

<main class="container">
    <section class="hero">
        <div>
            <p class="eyebrow">YOUR PERSONAL STUDY SPACE</p>
            <h1>Make today <span>count.</span></h1>
            <p class="subheading">Keep your assignments, revision and small goals in one simple place.</p>
        </div>
        <div class="date-card">
            <span class="date-label">TODAY</span>
            <strong><?= e(date('d')) ?></strong>
            <span><?= e(date('F Y')) ?></span>
        </div>
    </section>

    <section class="stats" aria-label="Task summary">
        <article class="stat-card"><span class="stat-icon purple">◎</span><div><p>Total tasks</p><strong><?= $total ?></strong></div></article>
        <article class="stat-card"><span class="stat-icon orange">◷</span><div><p>Pending</p><strong><?= $pending ?></strong></div></article>
        <article class="stat-card"><span class="stat-icon green">✓</span><div><p>Completed</p><strong><?= $done ?></strong></div></article>
    </section>

    <?php if (isset($_GET['added'])): ?>
        <p class="notice" role="status">Your task was added successfully.</p>
    <?php endif; ?>
    <?php foreach ($errors as $error): ?>
        <p class="error" role="alert"><?= e($error) ?></p>
    <?php endforeach; ?>

    <section class="content-grid">
        <section class="panel">
            <div class="panel-heading">
                <div><p class="eyebrow">GET IT OUT OF YOUR HEAD</p><h2>Add a task</h2></div>
                <span class="heading-symbol">＋</span>
            </div>
            <form method="post" action="index.php" class="task-form">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="action" value="add">
                <label for="title">Task title</label>
                <input id="title" name="title" type="text" maxlength="100" placeholder="e.g. Prepare PHP presentation" required>
                <label for="description">Short note <span>(optional)</span></label>
                <textarea id="description" name="description" rows="4" maxlength="500" placeholder="Add a little detail..."></textarea>
                <button class="primary-button" type="submit">Add task <span>→</span></button>
            </form>
        </section>

        <section class="panel task-panel">
            <div class="panel-heading">
                <div><p class="eyebrow">ONE STEP AT A TIME</p><h2>Your tasks</h2></div>
                <span class="task-count"><?= $total ?> total</span>
            </div>

            <?php if (!$tasks): ?>
                <div class="empty-state">
                    <div class="empty-icon">✦</div>
                    <h3>Your list is clear</h3>
                    <p>Add your first task and make a little progress today.</p>
                </div>
            <?php else: ?>
                <div class="task-list">
                    <?php foreach ($tasks as $task): ?>
                        <article class="task-item <?= !empty($task['completed']) ? 'is-done' : '' ?>">
                            <form method="post" action="index.php" class="inline-form">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= e((string)$task['id']) ?>">
                                <button class="check-button" type="submit" aria-label="<?= !empty($task['completed']) ? 'Mark as pending' : 'Mark as completed' ?>"><?= !empty($task['completed']) ? '✓' : '' ?></button>
                            </form>
                            <div class="task-copy">
                                <h3><?= e((string)$task['title']) ?></h3>
                                <?php if (!empty($task['description'])): ?><p><?= e((string)$task['description']) ?></p><?php endif; ?>
                                <small><?= e((string)($task['created_at'] ?? '')) ?></small>
                            </div>
                            <form method="post" action="index.php" class="inline-form" onsubmit="return confirm('Delete this task?');">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e((string)$task['id']) ?>">
                                <button class="delete-button" type="submit" aria-label="Delete task">×</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </section>
    <footer>Built for focused study days. <span>StudyFlow · Open source starter project</span></footer>
</main>
</body>
</html>
