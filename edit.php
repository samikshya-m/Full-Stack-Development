<?php
require __DIR__ . '/connect.php';

$id = trim($_GET['id'] ?? '');
if ($id === '' || mb_strlen($id) > 50) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseId, CourseTitle, TeacherId FROM Course WHERE CourseId = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$teachers = $pdo->query('SELECT TeacherId, FirstName, LastName FROM Teacher ORDER BY FirstName')->fetchAll();

$title = $record['CourseTitle'];
$teacherId = $record['TeacherId'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $teacherId = trim($_POST['teacher_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 50) {
        $errors[] = 'Course title is required and must be 50 characters or fewer.';
    }

    $validTeacherId = null;
    if ($teacherId !== '') {
        if (mb_strlen($teacherId) > 10) {
            $errors[] = 'Invalid teacher ID.';
        } else {
            $check = $pdo->prepare('SELECT 1 FROM Teacher WHERE TeacherId = :id');
            $check->execute(['id' => $teacherId]);
            if (!$check->fetch()) {
                $errors[] = 'Selected teacher does not exist.';
            } else {
                $validTeacherId = $teacherId;
            }
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Course SET CourseTitle = :title, TeacherId = :teacher_id WHERE CourseId = :id'
        );
        $stmt->execute([
            'title' => $title,
            'teacher_id' => $validTeacherId,
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Course - Edu Learn</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <main class="content-section" style="max-width: 600px; margin: 2rem auto;">
        <h2>Edit Course (<?= htmlspecialchars($record['CourseId']) ?>)</h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <div>
                <label for="title">Course Title</label><br>
                <input type="text" id="title" name="title" maxlength="50" value="<?= htmlspecialchars($title) ?>">
            </div>
            <br>
            <div>
                <label for="teacher_id">Teacher</label><br>
                <select id="teacher_id" name="teacher_id">
                    <option value="">-- Select a Teacher --</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= htmlspecialchars($t['TeacherId']) ?>" <?= ((string)$teacherId === (string)$t['TeacherId']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['FirstName'] . ' ' . $t['LastName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <br>
            <button type="submit">Save changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>
