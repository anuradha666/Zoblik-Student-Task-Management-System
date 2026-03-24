<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

$pageTitle = 'Students';
$pdo = db();
$studentsStmt = $pdo->query('SELECT id, name, email, created_at FROM students ORDER BY id DESC');
$students = $studentsStmt->fetchAll();

require_once __DIR__ . '/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Students</h1>
    <a href="student_form.php" class="btn btn-primary">Add Student</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
    <div class="alert alert-success"><?php echo e($_GET['msg']); ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (count($students) === 0): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">No students found.</td></tr>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo (int) $student['id']; ?></td>
                        <td><?php echo e($student['name']); ?></td>
                        <td><?php echo e($student['email']); ?></td>
                        <td><?php echo e($student['created_at']); ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="student_form.php?id=<?php echo (int) $student['id']; ?>">Edit</a>
                            <a class="btn btn-sm btn-outline-danger js-confirm-delete" href="student_delete.php?id=<?php echo (int) $student['id']; ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
