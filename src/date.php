<?php
session_start();
require_once 'connection.php';
require_once 'classes/NoteManager.php';
require_once 'classes/Highlighter.php';
require_once 'insert_trigger.php';

if (!isset($_SESSION['email'])) {
    die("Trebuie să fii autentificat pentru a accesa această pagină.");
}

$noteManager = new NoteManager($con);
$highlighter = new Highlighter($con);
$email = $_SESSION['email'];
$editNote = null;

if (isset($_GET['toggle_important'])) {
    $noteId = intval($_GET['toggle_important']);
    $highlighter->toggleImportant($noteId);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['add_note'])) {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    //$noteManager->addNote($title, $content, $email);

    $sql1 = "DROP PROCEDURE IF EXISTS AddNotita";
    $sql2 = "CREATE PROCEDURE AddNotita(
        IN p_title VARCHAR(100),
        IN p_content TEXT,
        IN p_email VARCHAR(100)
    )
    BEGIN
        INSERT INTO notite (title, content, user_email) 
        VALUES (p_title, p_content, p_email);
    END";

    $stmt1 = $con->prepare($sql1);
    $stmt2 = $con->prepare($sql2);
    $stmt1->execute();
    $stmt2->execute();


    $sql = "CALL AddNotita('$title', '$content', '$email')";
    $con->query($sql);
    header("Location: date.php"); 
    exit;
}

if (isset($_GET['edit'])) {
    $_SESSION['edit_note_id'] = intval($_GET['edit']);
    header("Location: date.php");
    exit;
}

$notes = $noteManager->getNotes($email);

if (isset($_SESSION['edit_note_id'])) {
    $id = $_SESSION['edit_note_id'];
    foreach ($notes as $note) {
        if ($note['id'] == $id) {
            $editNote = $note;
            break;
        }
    }
}


if (isset($_POST['update_note'])) {
    $id = intval($_POST['id']);
    $title = $_POST['title'] ?? '';
    $content = $_POST["content"] ?? '';
    $noteManager->updateNote($id,$title,$content);
    unset($_SESSION['edit_note_id']);
    header("Location: date.php"); 
    exit;
}


if (isset($_GET['delete'])) {
    $noteManager->deleteNote($_GET['delete']);
    header("Location: date.php");
    exit;
}

?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Notițele Mele</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
    <style>
        body{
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
                    <a href="profile.php"><?php echo htmlspecialchars($email); ?></a>
                </div>
            </div>
        </header>

        <nav id="menu">
            <h2>Menu</h2>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

        <div class="inner">
    <?php if ($editNote): ?>
        <h2>Editează Notița</h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $editNote['id']; ?>">
            <input type="text" name="title" value="<?php echo htmlspecialchars($editNote['title']); ?>" required><br><br>
            <textarea name="content" rows="5" required><?php echo htmlspecialchars($editNote['content']); ?></textarea><br><br>
            <input type="submit" name="update_note" value="Salvează modificările">
            <a href="date.php">Renunță</a>
        </form>
    <?php else: ?>
        <h2>Adaugă o Notiță</h2>
        <form method="post">
            <input type="text" name="title" placeholder="Titlu" required><br><br>
            <textarea name="content" placeholder="Conținutul notiței" rows="5" required></textarea><br><br>
            <input type="submit" name="add_note" value="Salvează Notița">
        </form>
    <?php endif; ?>
    <h2>Notițele Tale</h2>
    <?php if (empty($notes)): ?>
        <p>Nu ai notițe salvate.</p>
    <?php else: ?>
        <ul>
        <?php foreach ($notes as $note): ?>
    <li>
        <strong>
            <?php echo htmlspecialchars($note['title']); ?>
            <?php if ($highlighter->isImportant($note['id'])): ?>
                <span style="color:red;">★</span>
            <?php endif; ?>
        </strong><br>
        <?php echo nl2br(htmlspecialchars($note['content'])); ?><br>
        <a href="?edit=<?php echo $note['id']; ?>">Editează</a> |
        <a href="?delete=<?php echo $note['id']; ?>" onclick="return confirm('Ești sigur?')">Șterge</a> |
        <a href="?toggle_important=<?php echo $note['id']; ?>">
            <?php echo $highlighter->isImportant($note['id']) ? "Demarchează" : "Marchează ca importantă"; ?>
        </a>
    </li><br>
<?php endforeach; ?>

        </ul>
    <?php endif; ?>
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
								
							</section>
							<ul class="copyright">
								<li>&copy; Untitled. All rights reserved</li>
							</ul>
						</div>
					</footer>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
