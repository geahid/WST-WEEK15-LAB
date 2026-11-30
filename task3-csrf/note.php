<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../task2-auth/login.php");
    exit;
}

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        http_response_code(403);
        $msg = "Rejected: missing or wrong token.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO notes (user_id, body) VALUES (?, ?)");
        $stmt->execute([$_SESSION["user_id"], $_POST["body"] ?? ""]);
        $msg = "Note saved.";
    }
}

$stmt = $pdo->prepare("SELECT body FROM notes WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION["user_id"]]);
?>
<h1>Notes</h1>
<p><?= htmlspecialchars($msg) ?></p>
<form method="post">
  <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">
  <input name="body" placeholder="Write a note" maxlength="200">
  <button>Save</button>
</form>
<ul>
  <?php foreach ($stmt as $row): ?>
    <li><?= htmlspecialchars($row["body"]) ?></li>
  <?php endforeach; ?>
</ul>
<a href="../task2-auth/dashboard.php">Back</a>
