<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require 'auth_check.php';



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

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (CourseId, CourseTitle, TeacherId, CourseImage)
                 VALUES (:course_id, :title, :teacher_id, :image)'
            );
            $stmt->execute([
                'course_id' => $courseId,
                'title' => $title,
                'teacher_id' => $validTeacherId,
                'image' => $imageFile,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            if ($e->getCode() === '23000') {
                $errors[] = 'That Course ID already exists. Please use a unique Course ID.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'The record could not be saved. Please try again.';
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

        <form method="post" enctype="multipart/form-data">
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
            <div>
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
            </div>
            <br>
            <button type="submit">Add</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>
