<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT c.CourseId, c.CourseTitle, t.FirstName, t.LastName
    FROM Course c 
    LEFT JOIN Teacher t ON c.TeacherId = t.TeacherId
    ORDER BY c.CourseId DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edu Learn - Student Learning Resource Platform</title>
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
				<li><a href="#login" class="btn-outline">Login</a></li>
				<li><a href="#signup" class="btn-primary">Sign up</a></li>
			</ul>
		</nav>
	</header>

	<section class="hero">
		<div class="slogan">
			<h2>Learn Today,<br> Lead Tomorrow <br>And Build The Future.</h2>
			<p>Access curated study materials, interactive video tutorials, and academic updates in one place.</p>
		</div>
		<figure class="hero-figure">
			<img class="welcome-img" src="image/welcome.jpg" alt="The image featuring the online study">
			<figcaption>Empowering students with open academic resources.</figcaption>
		</figure>
	</section>

	<div class="page-layout">
		<main>
			<section id="courses" class="content-section">
				<h2>Featured Courses & Modules</h2>
				<div class="card-grid">
					<?php if (!$rows): ?>
						<p>No records found.</p>
					<?php endif;?>
					<?php foreach ($rows as $row): ?>
					    <article class="card">
					        <div class="card-body">
					            <h3><?= htmlspecialchars($row['CourseTitle']) ?></h3>
						        <p>Course ID: <?= htmlspecialchars($row['CourseId']) ?></p>
								<p>Teacher: <?= htmlspecialchars(trim(($row['FirstName'] ?? '') . ' ' . ($row['LastName'] ?? ''))) ?></p>
								<div class="card-actions">
								    <a href="edit.php?id=<?= urlencode($row['CourseId']) ?>">Edit</a> |
								    <a href="delete.php?id=<?= urlencode($row['CourseId']) ?>">Delete</a>
								</div>
					        </div>
					    </article>
					<?php endforeach; ?>
				</div>
			</section>
		</main>

		<aside id="announcements">
			<section class="sidebar-box">
				<h3>Announcements</h3>
				<ul class="announcement-list">
					<li>
						<h4>Week 1 Workshop Event</h4>
						<p>Student will be taught how to deploy their site in the server.</p>
					</li>
					<li>
						<h4>Guest Lecture: UI/UX Design</h4>
						<p>Join us this Friday at 2:00 PM in Lecture Hall B.</p>
					</li>
				</ul>
				</section>
		</aside>
	</div>

	<footer>
		<div class="footer-grid">
			<div>
				<h3>Edu Learn</h3>
				<p>Supporting students with accessible, structured academic resources.</p>
			</div>
			<div>
				<h4>Navigation</h4>
				<ul>
					<li><a href="#courses">Courses</a></li>
					<li><a href="#materials">Materials</a></li>
					<li><a href="#tutorials">Tutorials</a></li>
				</ul>
			</div>
			<div>
				<h4>Contact</h4>
				<p>Email: support@edulearn.edu.np</p>
				<p>Kathmandu, Nepal</p>
			</div>
		</div>
		<p class="copyright">&copy; 2026 Edu Learn. All rights reserved.</p>
	</footer>



</body>
</html>