<?php session_start();
include 'connection.php';
require_once 'update_trigger.php';

if (!isset($_SESSION['email'])) {
    die("Please log in to view your uploads.");
}

if(!isset($_POST["submit"])){
    // $sql = "SELECT * FROM parole WHERE ID='{$_GET['id']}' and user_email = '{$_SESSION['email']}'";
    // $result = mysqli_query($con, $sql);
    // $record = mysqli_fetch_array($result);
    ##########################################
    $sql = "SELECT * FROM parole WHERE id = ? AND user_email = ?";
    $stmt = $con->prepare($sql);
    $stmt->execute([$_GET['id'], $_SESSION['email']]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    // $sql1 = "UPDATE parole SET username='{$_POST["username"]}', email='{$_POST["email"]}', password='{$_POST["password"]}' WHERE id='{$_POST['id']}'";
    // mysqli_query($con,$sql1);
    ##########################################
    $sql1 = "UPDATE parole SET username = ?, email = ?, password = ? WHERE id = ?";
    $stmt1 = $con->prepare($sql1);
    $stmt1->execute([$_POST["username"], $_POST["email"], $_POST["password"], $_POST['id']]);
    header('Location:parole.php');
}
?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
		<div id="fb-root"></div>
		<script async defer crossorigin="anonymous" src="https://connect.facebook.net/ro_RO/sdk.js#xfbml=1&version=v22.0"></script>
        <style>
        body {
            padding-left: 15px; /* Adjust this value for more/less space */
        }
        </style>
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
                <a href="profile.php" title="Your Account">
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

<h1>Editați înregistrarea</h1>
<form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
<label>Username:</label><br><input type="text" name="username" value=<?php echo $record['username'];?>><br>
    <label>Email:</label><br><input type="text" name="email" required value="<?php echo $record['email'];?>"><br>
    <label>Password:</label><br><input type="text" name="password" required value="<?php echo $record['password'];?>"><br>
    <input type="hidden" name="id" value="<?php echo $_GET['id'];?>">
    <input type="submit" name="submit" value="Edit">
</form>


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