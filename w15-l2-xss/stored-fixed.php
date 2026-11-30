<?php
require "../db.php";

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // stored as typed, escaping happens when it is printed
    $stmt = $pdo->prepare("INSERT INTO comments (author, body) VALUES (?, ?)");
    $stmt->execute([$_POST["author"] ?? "", $_POST["body"] ?? ""]);
}
$rows = $pdo->query("SELECT author, body FROM comments ORDER BY id DESC")->fetchAll();
?>
<h1>Guestbook (fixed)</h1>
<form method="post">
  <input name="author" placeholder="Name">
  <input name="body" placeholder="Comment">
  <button>Post</button>
</form>
<?php foreach ($rows as $r): ?>
  <p><b><?= h($r["author"]) ?></b>: <?= h($r["body"]) ?></p>
<?php endforeach; ?>
