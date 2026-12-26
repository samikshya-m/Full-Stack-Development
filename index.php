<?php
require 'session_config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {    $where[] = 'c.TeacherId = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c LEFT JOIN Teacher t ON c.TeacherId = t.TeacherId';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseId, c.CourseTitle, c.CourseImage, t.FirstName, t.LastName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseId DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Fetch teachers for the filter dropdown
$teachers = $pdo->query('SELECT TeacherId, FirstName, LastName FROM Teacher ORDER BY FirstName')->fetchAll();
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
                 <?php if (isset($_SESSION['user_id'])): ?>
                <a class="btn-primary" href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="active">Register</a>
            <?php endif; ?>           </ul>
		</nav>
	</header>

	<section class="hero">
		<div class="slogan">
			<h2>Learn Today,<br> Lead Tomorrow <br>And Build The Future.</h2>
			<p>Access curated study materials, interactive video tutorials, and academic updates in one place.</p>
		</div>
		<figure class="hero-figure">
			<img class="welcome-img" src="uploads/head.webp" alt="The image featuring the online study">
			<figcaption>Empowering students with open academic resources.</figcaption>
		</figure>
	</section>

	<div class="page-layout">
		<main>
			<section id="courses" class="content-section">
				<h2>Featured Courses & Modules</h2>

				<form method="get" action="index.php" class="search-form">
				    <input type="search" name="q" placeholder="Search courses..." value="<?= htmlspecialchars($search) ?>">
				    <select name="filter">
				        <option value="">All Teachers</option>
				        <?php foreach ($teachers as $t): ?>
				            <option value="<?= htmlspecialchars($t['TeacherId']) ?>" <?= ($filter === (string)$t['TeacherId']) ? 'selected' : '' ?>>
				                <?= htmlspecialchars($t['FirstName'] . ' ' . $t['LastName']) ?>
				            </option>
				        <?php endforeach; ?>
				    </select>
				    <button type="submit">Search</button>
				    <a href="index.php">Reset</a>
				</form>


				<div class="card-grid">
					<?php if (!$rows): ?>
						<p>No records found.</p>
					<?php endif; ?>
					<?php foreach ($rows as $row): ?>
						<article class="card">
							<?php if (!empty($row['CourseImage'])): ?>
								<img src="uploads/<?= rawurlencode($row['CourseImage']) ?>" alt="">
							<?php endif; ?>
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

				<div class="pagination">
				    <?php
				    for ($i = 1; $i <= $totalPages; $i++) {
				        $linkParams = ['page' => $i];
				        if ($search !== '') {
				            $linkParams['q'] = $search;
				        }
				        if ($filter !== '') {
				            $linkParams['filter'] = $filter;
				        }
				        $url = 'index.php?' . http_build_query($linkParams);
				        echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
				    }
				    ?>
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
