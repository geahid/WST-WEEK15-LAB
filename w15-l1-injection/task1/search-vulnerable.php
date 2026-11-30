<?php
require "../../db.php";

$q = $_GET["q"] ?? "";
$rows = [];

if ($q !== "") {
    // string glued straight into the SQL - this is the hole
    $rows = $pdo->query("SELECT id, name, course FROM students WHERE name = '$q'")->fetchAll();
}
?>
<h1>Search students (vulnerable)</h1>
<form>
  <input name="q" value="<?= htmlspecialchars($q) ?>">
  <button>Search</button>
</form>
<?php foreach ($rows as $r): ?>
  <p><?= htmlspecialchars($r["name"]) ?> - <?= htmlspecialchars($r["course"]) ?></p>
<?php endforeach; ?>
