<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<h1>Hello, <?= htmlspecialchars($_SESSION["username"]) ?></h1>
<a href="../task3-csrf/note.php">Post a note</a> |
<a href="logout.php">Log out</a>
