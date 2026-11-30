<?php
require "../../db.php";

$q = $_GET["q"] ?? "";
$rows = [];

if ($q !== "") {
    $stmt = $pdo->prepare("SELECT id, name, course FROM students WHERE name = ?");
    $stmt->execute([$q]);
    $rows = $stmt->fetchAll();
}
?>
<h1>Search students (fixed)</h1>
<form>
  <input name="q" value="<?= htmlspecialchars($q) ?>">
  <button>Search</button>
</form>
<?php foreach ($rows as $r): ?>
  <p><?= htmlspecialchars($r["name"]) ?> - <?= htmlspecialchars($r["course"]) ?></p>
<?php endforeach; ?>
<?php if ($q !== "" && !$rows): ?><p>No results.</p><?php endif; ?>
