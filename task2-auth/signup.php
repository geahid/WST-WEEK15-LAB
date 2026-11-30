<?php
require "../db.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["username"] ?? "");
    $pass = $_POST["password"] ?? "";

    if ($user === "" || strlen($pass) < 8) {
        $msg = "Username is required and the password needs 8+ characters.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
            $stmt->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);
            $msg = "Account created. You can log in now.";
        } catch (PDOException $e) {
            $msg = ($e->getCode() == 23000) ? "That username is taken." : "Something went wrong.";
        }
    }
}
?>
<h1>Sign up</h1>
<p><?= htmlspecialchars($msg) ?></p>
<form method="post">
  <input name="username" placeholder="Username">
  <input name="password" type="password" placeholder="Password">
  <button>Sign up</button>
</form>
<a href="login.php">Log in</a>
