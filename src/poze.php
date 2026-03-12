<?php
session_start();
include "connection.php";

if (!isset($_SESSION['email'])) {
    die("Please log in to view your uploads.");
}

$user_email = $_SESSION['email'];

// $sql = "SELECT * FROM images WHERE user_email = '$user_email'";
// $query = mysqli_query($con, $sql) or die(mysqli_error($con));
##########################################
$sql = "SELECT * FROM images WHERE user_email = ?";
$stmt = $con->prepare($sql);
$stmt->execute([$user_email]);
$query = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
    <style>
        body {
            padding-left: 15px;
        }
    </style>
</head>
<body class="is-preload">
    <div id="wrapper">
        <header id="header">
            <div class="inner">
                <a href="index.php" class="logo">
                    <span class="symbol"><img src="images/logo.svg" alt="" /></span><span class="title">BACKUP WIZARD</span>
                </a>
                <nav>
                    <ul>
                        <li><a href="#menu">Menu</a></li>
                    </ul>
                </nav>
                <div class="account-icon">
                    <?php if (isset($_SESSION['email'])): ?>
                        <a href="profile.php" title="Your Account">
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

        <nav id="menu">
            <h2>Menu</h2>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (isset($_SESSION['email'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>

        <div class="inner">
            <table width="50%" cellpadding="4" cellspacing="4" rules="rows">
                <tr>
                    <th>Nume</th>
                    <th>Imagine</th>
                    <th colspan="3" align="center">Actions</th>
                </tr>
                <?php
                // while ($row = mysqli_fetch_array($query)) {
                while ($row = array_shift($query)) { 
                ?>
                    <tr style="border-bottom: 1px solid black;">
                        <td><?php echo $row['title']; ?></td>
                        <td><img src="<?php echo $row['image']; ?>" width="100" height="100"></td>
                        <td>
                            <?php echo "<a href=\"view.php?id=".$row['id']."\">View |</a>
                            <a href=\"edit.php?id=".$row['id']."\">Edit |</a>
                            <a href=\"delete.php?id=".$row['id']."\" onclick=\"return confirm('Are you sure?')\">Delete</a>"; ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <br><br>
            <a href="upload.php">Upload another image</a><br>
            <a href="index.php">Back</a>
        </div>
    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
