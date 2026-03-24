<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

$pdo = db();
$statuses = ['Pending', 'In Progress', 'Completed'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;

$errors = [];
$studentId = 0;
$title = '';
$description = '';
$dueDate = '';
$status = 'Pending';

$studentsStmt = $pdo->query('SELECT id, name FROM students ORDER BY name ASC');
$students = $studentsStmt->fetchAll();

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT id, student_id, title, description, due_date, status FROM tasks WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $task = $stmt->fetch();

    if (!$task) {
        redirect('tasks.php?msg=Task not found');
    }

    $studentId = (int) $task['student_id'];
    $title = (string) $task['title'];
    $description = (string) $task['description'];
    $dueDate = (string) $task['due_date'];
    $status = (string) $task['status'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int) ($_POST['student_id'] ?? 0);
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $dueDate = trim((string) ($_POST['due_date'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? 'Pending'));

    if ($studentId <= 0) {
        $errors['student_id'] = 'Student is required.';
    } else {
        $studentCheck = $pdo->prepare('SELECT id FROM students WHERE id = :id');
        $studentCheck->execute(['id' => $studentId]);
        if (!$studentCheck->fetch()) {
            $errors['student_id'] = 'Selected student does not exist.';
        }
    }

    if ($title === '') {
        $errors['title'] = 'Task title is required.';
    } elseif (mb_strlen($title) < 5) {
        $errors['title'] = 'Task title must be at least 5 characters.';
    }

    if ($dueDate === '') {
        $errors['due_date'] = 'Due date is required.';
    } elseif (!isValidDate($dueDate)) {
        $errors['due_date'] = 'Due date format is invalid.';
    } else {
        $today = new DateTime('today');
        $dateValue = new DateTime($dueDate);
        if ($dateValue < $today) {
            $errors['due_date'] = 'Due date cannot be in the past.';
        }
    }

    if (!in_array($status, $statuses, true)) {
        $errors['status'] = 'Invalid status.';
    }

    if (count($errors) === 0) {
        if ($isEdit) {
            $update = $pdo->prepare(
                'UPDATE tasks
                 SET student_id = :student_id, title = :title, description = :description, due_date = :due_date, status = :status
                 WHERE id = :id'
            );
            $update->execute([
                'student_id' => $studentId,
                'title' => $title,
                'description' => $description,
                'due_date' => $dueDate,
                'status' => $status,
                'id' => $id,
            ]);
            redirect('tasks.php?msg=Task updated successfully');
        }

        $insert = $pdo->prepare(
            'INSERT INTO tasks (student_id, title, description, due_date, status)
             VALUES (:student_id, :title, :description, :due_date, :status)'
        );
        $insert->execute([
            'student_id' => $studentId,
            'title' => $title,
            'description' => $description,
            'due_date' => $dueDate,
            'status' => $status,
        ]);
        redirect('tasks.php?msg=Task created successfully');
    }
}

$pageTitle = $isEdit ? 'Edit Task' : 'Create Task';
require_once __DIR__ . '/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3 mb-3"><?php echo e($pageTitle); ?></h1>

        <?php if (count($students) === 0): ?>
            <div class="alert alert-warning">
                No students available. Please <a href="student_form.php">add a student</a> first.
            </div>
        <?php endif; ?>

        <form method="post" id="taskForm" novalidate>
            <div class="mb-3">
                <label for="student_id" class="form-label">Student</label>
                <select name="student_id" id="student_id" class="form-select <?php echo isset($errors['student_id']) ? 'is-invalid' : ''; ?>">
                    <option value="">Select student</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?php echo (int) $student['id']; ?>" <?php echo (int) $student['id'] === $studentId ? 'selected' : ''; ?>>
                            <?php echo e($student['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['student_id'])): ?>
                    <div class="invalid-feedback"><?php echo e($errors['student_id']); ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Task Title</label>
                <input type="text" name="title" id="title" class="form-control <?php echo isset($errors['title']) ? 'is-invalid' : ''; ?>" value="<?php echo e($title); ?>">
                <?php if (isset($errors['title'])): ?>
                    <div class="invalid-feedback"><?php echo e($errors['title']); ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4"><?php echo e($description); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="due_date" class="form-label">Due Date</label>
                <input type="date" name="due_date" id="due_date" class="form-control <?php echo isset($errors['due_date']) ? 'is-invalid' : ''; ?>" value="<?php echo e($dueDate); ?>">
                <?php if (isset($errors['due_date'])): ?>
                    <div class="invalid-feedback"><?php echo e($errors['due_date']); ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select <?php echo isset($errors['status']) ? 'is-invalid' : ''; ?>">
                    <?php foreach ($statuses as $statusValue): ?>
                        <option value="<?php echo e($statusValue); ?>" <?php echo $statusValue === $status ? 'selected' : ''; ?>>
                            <?php echo e($statusValue); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['status'])): ?>
                    <div class="invalid-feedback"><?php echo e($errors['status']); ?></div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" <?php echo count($students) === 0 ? 'disabled' : ''; ?>>
                    <?php echo $isEdit ? 'Update' : 'Save'; ?>
                </button>
                <a href="tasks.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
