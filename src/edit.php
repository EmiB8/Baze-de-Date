<?php session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}
include 'connection.php';

if(!isset($_POST["submit"])){
    // $sql = "SELECT * FROM images WHERE ID='{$_GET['id']}'";
    // $result = mysqli_query($con, $sql);
    // $record = mysqli_fetch_array($result);
    ##########################################
    $sql = "SELECT * FROM images WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->execute([$_GET['id']]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    // $sql2 = "SELECT * FROM images WHERE id='{$_POST['id']}'";
    // $result2 = mysqli_query($con,$sql2);
    // $rec = mysqli_fetch_array($result2);
    ##########################################
    $sql2 = "SELECT * FROM images WHERE id = ?";
    $stmt2 = $con->prepare($sql2);
    $stmt2->execute([$_POST['id']]);
    $rec = $stmt2->fetch(PDO::FETCH_ASSOC);

    $title = $_POST['title'];
    if(isset($_POST['image'])){
        $target = "/var/www/html/images/" . basename($_FILES['image']['name']);
    } else {
        $target = $rec['image'];
    }

    // $sql1 = "UPDATE images SET title='{$title}', image='{$target}' WHERE id='{$_POST['id']}'";
    // mysqli_query($con,$sql1) or die(mysqli_error($con));
    ##########################################
    $sql1 = "UPDATE images SET title = ?, image = ? WHERE id = ?";
    $stmt1 = $con->prepare($sql1);
    $stmt1->execute([$title, $target, $_POST['id']]);

    move_uploaded_file($_FILES['image']['tmp_name'], $target);
    header('location:poze.php');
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

                <h1>Editați înregistrarea</h1>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">
                    <label>Titlu:</label><br>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($record['title']); ?>"><br>

                    <label>Image:</label><br>
                    <input type="file" name="image"><br>

                    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
                    <br>
                    <input type="submit" name="submit" value="Edit">
                </form>
                <a href="poze.php">Back</a>


		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>