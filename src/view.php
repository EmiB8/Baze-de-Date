<?php session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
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
        /* Add padding to the left side of the page */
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

<?php
include "connection.php";
// $sql = "SELECT * FROM images WHERE id='{$_GET['id']}'";
// $query = mysqli_query($con,$sql) or die(mysqli_error($con));
// $row = mysqli_fetch_array($query);
##########################################
$sql = "SELECT * FROM images WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->execute([$_GET['id']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Nume: ".$row['title']."<br>";
echo "Imagine:<br> <img src='" . $row['image'] . "' width='150' height='200'><br>";
?>
                <br>
                <a href="poze.php">Back</a>   
            

		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>