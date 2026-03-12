<?php session_start(); ?>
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

                                        <?php
                        include "connection.php";
                        require_once 'insert_trigger.php';

                        if (!isset($_SESSION['email'])) {
                            die("Please log in to view your uploads.");
                        }

                        $user_email = $_SESSION['email'];

                        // $sql = "SELECT * FROM parole ";
                        // if(isset($_POST["search"])){
                        //     $search_term = mysqli_real_escape_string($con,$_POST["search_box"]);
                        //     $sql .= "WHERE username='{$search_term}'";
                        // }
                        // $query = mysqli_query($con,$sql) or die(mysqli_error($con));
                        ##########################################
                        $sql1 = "DROP PROCEDURE IF EXISTS SearchParola";
                        $sql2 = "CREATE PROCEDURE SearchParola(IN p_username VARCHAR(100), IN p_user_email VARCHAR(100))
                        BEGIN
                            SELECT * FROM parole WHERE username = p_username AND user_email = p_user_email;
                        END";

                        $stmt1 = $con->prepare($sql1);
                        $stmt2 = $con->prepare($sql2);
                        $stmt1->execute();
                        $stmt2->execute();

                        $search_term = $_POST["search_box"] ?? '';
                        $sql = "CALL SearchParola('$search_term', '$user_email')";
                        $query = $con->query($sql);
                        ?>

                    <form name="search_form" method="post" action="search_parola.php">
                        Search: <input type="text" name="search_box" value="">
                        <input type="submit" name="search" value="Search the table">
                        <input type="reset" value="Reset">
                    </form>
                    <table width="60%" cellpadding="10" cellspacing="10">
                        <tr>
                            <td><strong>Username</strong></td>
                            <td><strong>Email</strong></td>
                            <td><strong>Password</strong></td>
                            <td><strong>Actions</strong></td>

                        </tr>
                    
                        <?php while ($row = $query->fetch(PDO::FETCH_ASSOC)):
  ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row["username"]); ?></td>
                                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                <td>**************</td>
                                <td>
                                    <a href="view_parola.php?id=<?php echo $row["id"]; ?>">View |</a>
                                    <a href="edit_parole.php?id=<?php echo $row["id"]; ?>">Edit |</a>
                                    <a href="delete_parole.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                    <a href="parole.php">Back</a>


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