<?php
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

include "connection.php";
$user_email = $_SESSION['email'];

// $sql = "SELECT * FROM parole WHERE user_email = ?";
// $stmt = $con->prepare($sql);
// $stmt->bind_param('s', $user_email);
// $stmt->execute();
// $query = $stmt->get_result();
##########################################
$sql = "SELECT * FROM parole WHERE user_email = ?";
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
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/ro_RO/sdk.js#xfbml=1&version=v22.0"></script>
    <style>
        body {
            padding-left: 15px;
        }
    </style>
</head>
<body class="is-preload">
    <div id="wrapper">

        <!-- Header -->
        <header id="header">
            <div class="inner">
                <a href="index.php" class="logo">
                    <span class="symbol"><img src="images/logo.svg" alt="" /></span>
                    <span class="title">BACKUP WIZARD</span>
                </a>
                <nav><ul><li><a href="#menu">Menu</a></li></ul></nav>
                <div class="account-icon">
                    <a href="profile.php" title="Your Account">
                        <span class="username"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Menu -->
        <nav id="menu">
            <h2>Menu</h2>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="logout.php">Logout</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>

        <div class="inner">
            <table width="60%" cellpadding="10" cellspacing="10">
                <tr>
                    <td><strong>Username</strong></td>
                    <td><strong>Email</strong></td>
                    <td><strong>Password</strong></td>
                    <td><strong>Actions</strong></td>
                </tr>
<?php foreach ($query as $row) { ?>                <tr>
                    <td><?php echo htmlspecialchars($row["username"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td>*********</td>
                    <td>
                        <a href="view_parola.php?id=<?php echo $row['id']; ?>">View password</a> |
                        <a href="edit_parole.php?id=<?php echo $row['id']; ?>">Edit</a> |
                        <a href="delete_parole.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
            <br />
            <a href="insert.php">Insert a record</a><br /><br />
            <a href="search_parola.php">Search</a><br /><br />
            <a href="index.php">Back</a>
        </div>


    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
