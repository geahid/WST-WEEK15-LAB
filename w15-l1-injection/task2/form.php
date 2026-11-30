<?php
require "../../db.php";

$categories = ["question", "bug", "feedback"];
$errors = [];
$name = $email = $category = $body = "";
$saved = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $category = $_POST["category"] ?? "";
    $body     = trim($_POST["body"] ?? "");

    if ($name === "") $errors[] = "Name is required.";
    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "That email doesn't look right.";
    }
    if (!in_array($category, $categories, true)) $errors[] = "Pick a category from the list.";
    if ($body === "") {
        $errors[] = "Message is required.";
    } elseif (strlen($body) > 200) {
        $errors[] = "Message must be 200 characters or less.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, category, body) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $category, $body]);
        $saved = true;
        $name = $email = $category = $body = "";
    }
}
?>
<h1>Contact form</h1>

<?php if ($saved): ?><p>Message saved.</p><?php endif; ?>
<?php foreach ($errors as $e): ?><p style="color:red"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>

<form method="post" novalidate>
  <p><input name="name" placeholder="Name" value="<?= htmlspecialchars($name) ?>"></p>
  <p><input name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>"></p>
  <p>
    <select name="category">
      <option value="">-- category --</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c ?>" <?= $category === $c ? "selected" : "" ?>><?= $c ?></option>
      <?php endforeach; ?>
    </select>
  </p>
  <p><textarea name="body" placeholder="Message (max 200)"><?= htmlspecialchars($body) ?></textarea></p>
  <button>Send</button>
</form>
