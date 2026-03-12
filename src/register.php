<?php session_start(); ?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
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
							<li ><a href="index.php">Home</a></li>
							<li><a href="contact.php">Contact</a></li>
						</ul>
					</nav>
                <div class="inner">
                    <div class="center-box">
                        <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
                            <h2>Înregistrează-te</h2>
                        <div class="fields">
                            <div class="field">
                                <input type="text" name="email" id="email" placeholder="Email" />
                            </div>
                        <div class="field">
                            <input type="text" name="password" id="password" placeholder="Password" />
                        </div>
                        <ul class="actions">
                            <li><input type="submit" name="submit" value="Register" class="primary" /></li>
                        </ul>
                        </form>
                    </div>
                    </div>

				<!-- Footer -->
					<footer id="footer">
						<div class="inner">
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
<?php
include "connection.php";
if(isset($_POST['submit'])){
    $email = $_POST["email"];
    $password = $_POST["password"];

    // $sql = "INSERT INTO date_utilizatori (email,password) VALUES ('{$_POST["email"]}','{$_POST["password"]}')";
    // $query = mysqli_query($con,$sql) or die(mysqli_error($con));
    ##########################################
    $sql = "INSERT INTO date_utilizatori (email, password) VALUES (?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->execute([$email, $password]);
    echo "Înregistrarea a fost adaugata cu succes!";
}
?>