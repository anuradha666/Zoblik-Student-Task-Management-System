<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

$pdo = db();
$pageTitle = 'Tasks';
$statuses = ['Pending', 'In Progress', 'Completed'];

$search = trim((string) ($_GET['search'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(t.title LIKE :search OR s.name LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($statusFilter !== '' && in_array($statusFilter, $statuses, true)) {
    $where[] = 't.status = :status';
    $params['status'] = $statusFilter;
}
$whereSql = count($where) > 0 ? ' WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM tasks t INNER JOIN students s ON s.id = t.student_id' . $whereSql);
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$sql = 'SELECT t.id, t.title, t.description, t.due_date, t.status, s.name AS student_name
        FROM tasks t
        INNER JOIN students s ON s.id = t.student_id'
        . $whereSql .
        ' ORDER BY t.id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$tasks = $stmt->fetchAll();

require_once __DIR__ . '/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Tasks</h1>
    <a href="task_form.php" class="btn btn-primary">Create Task</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] !== ''): ?>
    <div class="alert alert-success"><?php echo e($_GET['msg']); ?></div>
<?php endif; ?>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="get" class="row g-2">
            <div class="col-md-5">
                <input class="form-control" type="text" name="search" placeholder="Search by title/student" value="<?php echo e($search); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?php echo e($status); ?>" <?php echo $status === $statusFilter ? 'selected' : ''; ?>>
                            <?php echo e($status); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-outline-primary" type="submit">Filter</button>
                <a class="btn btn-outline-secondary" href="tasks.php">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Student</th>
                <th>Due Date</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (count($tasks) === 0): ?>
                <tr><td colspan="6" class="text-center py-4 text-muted">No tasks found.</td></tr>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?php echo (int) $task['id']; ?></td>
                        <td>
                            <strong><?php echo e($task['title']); ?></strong>
                            <div class="small text-muted"><?php echo e((string) $task['description']); ?></div>
                        </td>
                        <td><?php echo e($task['student_name']); ?></td>
                        <td><?php echo e($task['due_date']); ?></td>
                        <td>
                            <form action="task_status.php" method="post" class="d-flex gap-2">
                                <input type="hidden" name="id" value="<?php echo (int) $task['id']; ?>">
                                <select name="status" class="form-select form-select-sm">
                                    <?php foreach ($statuses as $status): ?>
                                        <option value="<?php echo e($status); ?>" <?php echo $status === $task['status'] ? 'selected' : ''; ?>>
                                            <?php echo e($status); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Update</button>
                            </form>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="task_form.php?id=<?php echo (int) $task['id']; ?>">Edit</a>
                            <a class="btn btn-sm btn-outline-danger js-confirm-delete" href="task_delete.php?id=<?php echo (int) $task['id']; ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($totalPages > 1): ?>
    <nav class="mt-3">
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
