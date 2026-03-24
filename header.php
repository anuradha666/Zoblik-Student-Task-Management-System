<?php

declare(strict_types=1);

if (!isset($pageTitle)) {
    $pageTitle = 'Student Task Management';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .container-main { max-width: 1050px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container container-main">
        <a class="navbar-brand" href="index.php">Task System</a>
        <div class="navbar-nav">
            <a class="nav-link" href="students.php">Students</a>
            <a class="nav-link" href="tasks.php">Tasks</a>
        </div>
    </div>
</nav>
<main class="container container-main pb-4">
