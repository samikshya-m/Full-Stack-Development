<?php
require __DIR__ . '/connect.php';

$teachers = $pdo->query('SELECT TeacherId, FirstName, LastName FROM Teacher ORDER BY FirstName')->fetchAll();

$errors = [];
$courseId = '';
$title = '';
$teacherId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = trim($_POST['course_id'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $teacherId = trim($_POST['teacher_id'] ?? '');

    if ($courseId === '' || mb_strlen($courseId) > 50) {
        $errors[] = 'Course ID is required and must be 50 characters or fewer.';
    }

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
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (CourseId, CourseTitle, TeacherId) VALUES (:course_id, :title, :teacher_id)'
            );
            $stmt->execute([
                'course_id' => $courseId,
                'title' => $title,
                'teacher_id' => $validTeacherId
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'That Course ID already exists. Please use a unique Course ID.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Could not save the course. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Course - Edu Learn</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <main class="content-section" style="max-width: 600px; margin: 2rem auto;">
        <h2>Add Course</h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <div>
                <label for="course_id">Course ID</label><br>
                <input type="text" id="course_id" name="course_id" maxlength="50" value="<?= htmlspecialchars($courseId) ?>">
            </div>
            <br>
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
                        <option value="<?= htmlspecialchars($t['TeacherId']) ?>" <?= ($teacherId === (string)$t['TeacherId']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['FirstName'] . ' ' . $t['LastName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <br>
            <button type="submit">Add</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>
