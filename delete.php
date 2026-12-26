<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require 'auth_check.php';

$id = trim($_GET['id'] ?? '');
if ($id === '' || mb_strlen($id) > 50) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseId, CourseTitle, CourseImage FROM Course WHERE CourseId = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseId = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['CourseImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may be linked to other records.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Delete Course - Edu Learn</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <main class="content-section" style="max-width: 600px; margin: 2rem auto;">
        <h2>Delete Course</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete <strong><?= htmlspecialchars($record['CourseTitle']) ?></strong> (<?= htmlspecialchars($record['CourseId']) ?>)?</p>

        <form method="post">
            <button type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>
