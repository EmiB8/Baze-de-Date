<?php session_start();

include "connection.php";

// Dacă nu e logat, verificăm tokenul remember_me
if (!isset($_SESSION['email']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    // $query = "SELECT email FROM date_utilizatori WHERE remember_token=? LIMIT 1";
    // $stmt = mysqli_prepare($con, $query);
    // mysqli_stmt_bind_param($stmt, "s", $token);
    // mysqli_stmt_execute($stmt);
    // $result = mysqli_stmt_get_result($stmt);
    // if (mysqli_num_rows($result) == 1) {
    //     $row = mysqli_fetch_assoc($result);
    //     $_SESSION['email'] = $row['email'];
    // }
    ##########################################
    $query = "SELECT email FROM date_utilizatori WHERE remember_token=? LIMIT 1";
    $stmt = $con->prepare($query);
    $stmt->execute([$token]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) == 1) {
        $_SESSION['email'] = $result[0]['email'];
    }
} ?>
<!DOCTYPE HTML>
<html>
	<head>
		<title>BACKUP WIZARD</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
		<div id="fb-root"></div>
		<script async defer crossorigin="anonymous" src="https://connect.facebook.net/ro_RO/sdk.js#xfbml=1&version=v22.0"></script>



		
	</head>
	<body class="is-preload">
		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Header -->
				<header id="header">
    <div class="inner">
        <!-- Logo -->
        <a href="index.php" class="logo">
            <span class="symbol"><img src="images/logo.svg" alt="" /></span><span class="title">BACKUP WIZARD</span>
        </a>

        <!-- Nav -->
        <nav>
            <ul>
                <li><a href="#menu">Menu</a></li>
            </ul>
        </nav>

        <!-- Account/Logout Icon in Top Right -->
        <div class="account-icon">
            <?php if (isset($_SESSION['email'])): ?>
                <a title="Your Account">
                    <!-- <img src="images/account-icon.png" alt="Account" /> -->
                    <span class="username"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                </a>
            <?php else: ?>
                <a href="login.php" title="Login">
                    <span>Login</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>


				<!-- Menu -->
				<nav id="menu">
					<h2>Menu</h2>
					<ul>
						<li><a href="index.php">Home</a></li>
						<?php if (isset($_SESSION['email'])): ?>
							<li><a href="logout.php">Logout</a></li>
						<?php else: ?>
						<?php endif; ?>
						<li><a href="contact.php">Contact</a></li>
					</ul>
				</nav>



				<!-- Main -->
					<div id="main">
						<div class="inner">
							<header>
								<h1>Acesta este BACKUP MASTER, cel mai bun site pentru a vă asigura că nu vă veți pierde datele/pozele.</h1>
							</header>
							<section class="tiles">
								<article class="style1">
									<span class="image">
										<img src="images/pic01.jpg" alt="" />
									</span>
									<a href="poze.php">
										<h2>Backup poze</h2>
										<div class="content">
											<p>Aici vă puteți încărca pozele.</p>
										</div>
									</a>
								</article>
								<article class="style2">
									<span class="image">
										<img src="images/pic02.jpg" alt="" />
									</span>
									<a href="date.php">
										<h2>Backup date</h2>
										<div class="content">
											<p>Aici puteți încărca notițe.</p>
										</div>
									</a>
								</article>
								<article class="style3">
									<span class="image">
										<img src="images/pic03.jpg" alt="" />
									</span>
									<a href="parole.php">
										<h2>Manager Parole</h2>
										<div class="content">
											<p>Acesta este un manager de parole și date de securitate.</p>
										</div>
									</a>
								</article>
							</section>
						</div>
					</div>

				<!-- Footer -->
					<footer id="footer">
						<div class="inner">
							<section>
								<h2>Follow</h2>
								<ul class="icons">
									<li><a href="#" class="icon brands style2 fa-twitter"><span class="label">Twitter</span></a></li>
									<li><a href="#" class="icon brands style2 fa-facebook-f"><span class="label">Facebook</span></a></li>
									<li><a href="#" class="icon brands style2 fa-instagram"><span class="label">Instagram</span></a></li>
									<li><a href="#" class="icon brands style2 fa-dribbble"><span class="label">Dribbble</span></a></li>
									<li><a href="#" class="icon brands style2 fa-github"><span class="label">GitHub</span></a></li>
									<li><a href="#" class="icon brands style2 fa-500px"><span class="label">500px</span></a></li>
									<li><a href="#" class="icon solid style2 fa-phone"><span class="label">Phone</span></a></li>
									<li><a href="#" class="icon solid style2 fa-envelope"><span class="label">Email</span></a></li>
								</ul>
								<!-- Facebook Share & Like Buttons -->

								<!-- acesta este butonul de like dar aparent nu se vede -->
								 <div class="fb-like" data-href="https://developers.facebook.com/docs/plugins/" data-width="" data-layout="" data-action="" data-size="" data-share="false"></div>


								<div class="fb-share-button" data-href="https://developers.facebook.com/docs/plugins/" data-layout="" data-size="">
									<a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fdevelopers.facebook.com%2Fdocs%2Fplugins%2F&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">Distribuie</a>
								</div>
								<div class="map-container">
								<iframe id="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2712.157189962592!2d27.56892907653837!3d47.174358871153395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40cafb61af5ef507%3A0x95f1e37c73c23e74!2sUniversitatea%20%E2%80%9EAlexandru%20Ioan%20Cuza%E2%80%9D!5e0!3m2!1sro!2sro!4v1745312056103!5m2!1sro!2sro" 
									width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
								</div>


								<audio controls>
								<source src="audio/Tory Lanez - The Color Violet [Official Audio].mp3" type="audio/mpeg">
								</audio>



								<video width="320" height="240" controls>
								<source src="video/10 Second Timer.mp4" type="video/mp4">
								</video>

							<div>
								Canvas și un Script de trasare diagonala
								<br>
								<canvas id="myCanvas" width="200" height="100" style="border:1px solid #001000;"></canvas>
							<script>
							var c = document.getElementById("myCanvas");
							var ctx = c.getContext("2d");
							ctx.moveTo(0, 0);
							ctx.lineTo(200, 100);
							ctx.stroke();
							</script>
							</div>


							<div>
								Canvas si Script Cerc
								<br>
								<canvas id="myCanvas1" width="200" height="100" style="border:1px solid #001000;"></canvas>
								<script>
								var c = document.getElementById("myCanvas1");
								var ctx = c.getContext("2d");
								ctx.beginPath();
								ctx.arc(95, 50, 40, 0, 2 * Math.PI);
								ctx.stroke();
								</script>
							</div>
							</section>
							<ul class="copyright">
								<li>&copy; Untitled. All rights reserved</li>
							</ul>
						</div>
					</footer>

			</div>

		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>