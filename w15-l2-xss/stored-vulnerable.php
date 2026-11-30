<?php
require "../db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO comments (author, body) VALUES (?, ?)");
    $stmt->execute([$_POST["author"] ?? "", $_POST["body"] ?? ""]);
}
$rows = $pdo->query("SELECT author, body FROM comments ORDER BY id DESC")->fetchAll();
?>
<h1>Guestbook (vulnerable)</h1>
<form method="post">
  <input name="author" placeholder="Name">
  <input name="body" placeholder="Comment">
  <button>Post</button>
</form>
<?php foreach ($rows as $r): ?>
  <p><b><?= $r["author"] ?></b>: <?= $r["body"] ?></p>
<?php endforeach; ?>
