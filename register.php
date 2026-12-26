<?php
require 'session_config.php';
require 'connect.php';
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
 
    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);
 
        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);
 
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register - Edu Learn</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
      
    <header>
        <nav>
            <h1 id="logo">Edu Learn</h1>
            <ul class="nav-option">
                <li><a href="#courses">Courses</a></li>
                <li><a href="add.php">Add Course</a></li>
                <li><a href="#materials">Materials</a></li>
                <li><a href="#tutorials">Tutorials</a></li>
                <li><a href="#announcements">Announcements</a></li>
            </ul>
            <ul class="register">
                <li><a href="login.php" class="btn-outline">Login</a></li>
                <li><a href="register.php" class="btn-primary">Sign up</a></li>
            </ul>
        </nav>
    </header>

    <main class="auth-wrapper">
        <div class="auth-card">
            <h2>Create an Account</h2>
            <p class="auth-subtitle">Join Edu - The Study Portal</p>

            <?php if ($error): ?>
                <div class="auth-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="auth-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Username" 
                        value="<?= htmlspecialchars($username) ?>" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Password" 
                        required
                    >
                </div>

                <button type="submit" class="btn-auth">Register</button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="login.php">Login here</a>
            </p>
        </div>
    </main>

</body>
</html>
    <main class="content-section" style="max-width: 600px; margin: 2rem auto;">
        <h2>Register</h2>
        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password">
            <button type="submit">Register</button>
        </form>

    </main>
</body>
</html>