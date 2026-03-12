<?php
session_start();
$a = rand(1, 30);
$b = rand(1, 10);
$_SESSION['captcha_result'] = $a + $b;
?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
		<style>
    .remember-container {
        display: block;
        margin-top: 1em;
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

						</div>
					</header>

				<!-- Menu -->
					<nav id="menu">
						<h2>Menu</h2>
						<ul>
						<li><a href="index.php">Home</a></li>
							<li><a href="login.php">Login</a></li>
							<li><a href="contact.php">Contact</a></li>
						</ul>
					</nav>

                <!-- SIGN IN FORM -->
                    <div class="center-box">
                        <form method="post" action="check_login.php">
                            <h2>Loghează-te</h2>
                        <div class="fields">
                            <div class="field email">
                                <input type="text" name="email" id="email" placeholder="Email"
								value="<?php if(isset($_COOKIE['email'])) echo $_COOKIE['email']; ?>" required>

                            </div>
                        <div class="field password">
                            <input type="password" name="password" id="password" placeholder="Password" 
							value="<?php if(isset($_COOKIE['password'])) echo $_COOKIE['password']; ?>" required>
                        </div>
                        </div>
                        <p>No account? Register <a href="register.php">here</a></p>
						<div class="field captcha">
							<label for="captcha">Cât face <?php echo "$a + $b"; ?>?</label>
								<input type="number" name="captcha_answer" id="captcha" required>
						</div>
						<div class="remember-container">
							<input type="checkbox" id="remember_me" name="remember_me"
							<?php if(isset($_COOKIE['email'])) echo "checked"; ?>>
							<label for="remember_me">Remember Me</label>
						</div>

                        <ul class="actions">
                            <li><input type="submit" value="Sign In" class="primary" /></li>
                        </ul>
                        </form>
                    </div>
		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>

