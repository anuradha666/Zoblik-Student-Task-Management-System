<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

$pageTitle = 'Dashboard';
require_once __DIR__ . '/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3 mb-3">Student Task Management System</h1>
        <p class="text-muted mb-4">Manage students, assign tasks, and track progress.</p>
        <div class="d-flex gap-2">
            <a href="students.php" class="btn btn-primary">Manage Students</a>
            <a href="tasks.php" class="btn btn-outline-primary">Manage Tasks</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
