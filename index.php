<?php
	require_once "functions.php";

	$modules = [
		["title" => "Web Technologies",
		 "master_at" => "Master semantic HTML5, modern CSS Grid, Flexbox, and responsive web design principles.",
		 "image" => "image/html_code.webp",
		 "alt" => "HTML and CSS code displayed on a computer monitor",
		 "week_1" => "Semantic HTML & CSS",
		 "week_2" => "JavaScript Fundamentals",
		 "category" => [
		 "Level" => "Beginner",
		 "Length" => "6"
		 ]
		],
		["title" => "Java",
		 "master_at" => "Master object oriented design and programming, four pillars of OODP and collectionframework.",
		 "image" => "image/java.jpg",
		 "alt" => "Java's structures and type",
		 "week_1" => "Introduction to OODP",
		 "week_2" => "Four Pillars of OOP",
		 "category" => [
		 "Level" => "Intermediate",
		 "Length" => "8"
		 ]
		],
		["title" => "Cloud Database",
		 "master_at" => "Master the ER Daigram, Basics of Database Structure and Cloud Computing.",
		 "image" => "image/images.jpg",
		 "alt" => "database code displayed on a computer monitor",
		 "week_1" => "Database Design and their Structures",
		 "week_2" => "ER Diagram",
		 "category" => [
		 "Level" => "Beginner",
		 "Length" => "5"
		 ]
		]
	];

	$beginnerModules = getCoursesByLevel($modules, "Beginner");
	$moduleSummaries = getCourseSummaries($modules);
	$totalWeeks = getTotalWeeks($modules);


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
					<?php foreach ($modules as $module): ?>
		 				<article class = "card">
		 					<img src ="<?= $module["image"] ?>"alt ="<?= $module["alt"]?>">
		 					<div class="card-body">
		 						<h3> <?= $module["title"]?></h3>
		 						<p><?= $module["master_at"]?></p>
		 						<ul>
		 							<li>Week 1: <?= $module["week_1"] ?></li>
		 							<li>Week 2: <?= $module["week_2"] ?></li>
		 						</ul>
		 						<a href= "#" class="card-link"> Explore Module </a>
		 					</div>
		 				</article>
	 				<?php endforeach; ?>
	 				
				</div>
			</section>

			<section class="content-section">
				<h2>Beginner Modules</h2>
				<div class="card-grid">
					<?php foreach ($beginnerModules as $module): ?>
						<article class="card">
							<img src="<?= $module["image"] ?>" alt="<?= $module["alt"] ?>">
							<div class="card-body">
								<h3><?= $module["title"] ?></h3>
								<p><?= $module["master_at"] ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="content-section">
				<h2>Modules At A Glance</h2>
				<ul>
					<?php foreach ($moduleSummaries as $summary): ?>
					<li><?= $summary ?></li>
					<?php endforeach; ?>
				</ul>
			</section>

			<section class="content-section">
				<h2>Total Study Time</h2>
				<p>Total study time: <?= $totalWeeks ?> weeks </p>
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