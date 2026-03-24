<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

$pdo = db();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;

$errors = [];
$name = '';
$email = '';

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT id, name, email FROM students WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $existing = $stmt->fetch();

    if (!$existing) {
        redirect('students.php?msg=Student not found');
    }

    $name = (string) $existing['name'];
    $email = (string) $existing['email'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    if ($name === '') {
        $errors['name'] = 'Name is required.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email format is invalid.';
    } else {
        $dupSql = 'SELECT id FROM students WHERE email = :email';
        $params = ['email' => $email];
        if ($isEdit) {
            $dupSql .= ' AND id != :id';
            $params['id'] = $id;
        }

        $dupStmt = $pdo->prepare($dupSql);
        $dupStmt->execute($params);
        if ($dupStmt->fetch()) {
            $errors['email'] = 'Email already exists.';
        }
    }

    if (count($errors) === 0) {
        if ($isEdit) {
            $update = $pdo->prepare('UPDATE students SET name = :name, email = :email WHERE id = :id');
            $update->execute([
                'name' => $name,
                'email' => $email,
                'id' => $id,
            ]);
            redirect('students.php?msg=Student updated successfully');
        }

        $insert = $pdo->prepare('INSERT INTO students (name, email) VALUES (:name, :email)');
        $insert->execute([
            'name' => $name,
            'email' => $email,
        ]);
        redirect('students.php?msg=Student added successfully');
    }
}

$pageTitle = $isEdit ? 'Edit Student' : 'Add Student';
require_once __DIR__ . '/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3 mb-3"><?php echo e($pageTitle); ?></h1>

        <form method="post" id="studentForm" novalidate>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo e($name); ?>">
                <?php if (isset($errors['name'])): ?>
                    <div class="invalid-feedback"><?php echo e($errors['name']); ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo e($email); ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?php echo e($errors['email']); ?></div>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><?php echo $isEdit ? 'Update' : 'Save'; ?></button>
                <a href="students.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
