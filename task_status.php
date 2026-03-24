<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = trim((string) ($_POST['status'] ?? ''));
    $statuses = ['Pending', 'In Progress', 'Completed'];

    if ($id > 0 && in_array($status, $statuses, true)) {
        $pdo = db();
        $stmt = $pdo->prepare('UPDATE tasks SET status = :status WHERE id = :id');
        $stmt->execute([
            'status' => $status,
            'id' => $id,
        ]);
        redirect('tasks.php?msg=Task status updated');
    }
}

redirect('tasks.php?msg=Invalid status update request');
