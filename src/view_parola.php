<?php
session_start();
include "connection.php";

if (!isset($_SESSION['email'])) {
    die("Please log in to view your uploads.");
}

$user_email = $_SESSION['email'];
$id = intval($_GET['id']);

// $sql = "SELECT * FROM parole WHERE id = ? AND user_email = ?";
// $stmt = $con->prepare($sql);
// $stmt->bind_param('is', $id, $user_email);
// $stmt->execute();
// $result = $stmt->get_result();
// $user = $result->fetch_assoc();
##########################################
$sql = "SELECT * FROM parole WHERE id = ? AND user_email = ?";
$stmt = $con->prepare($sql);
$stmt->execute([$id, $user_email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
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

<div class="inner">
    <?php
	if (!isset($_SESSION['email'])) {
		die("Please log in to view your uploads.");
	}
    ?>
    <table width="60%" cellpadding="10" cellspace="10">
        <tr>
            <td><strong>Username</strong></td>
            <td><strong>Email</strong></td>
            <td><strong>Password</strong></td>
        </tr>
            <tr>
                <td><?php echo htmlspecialchars($user["username"]);?></td>
                <td><?php echo htmlspecialchars($user["email"]);?></td>
                <td><?php echo htmlspecialchars($user["password"]);?></td>
            </tr>
    </table>
<br/>
<a href="parole.php">Back</a>
<br/><br/>
</div>


		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>