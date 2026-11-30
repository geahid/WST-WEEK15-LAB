<?php
header("Content-Security-Policy: default-src 'self'; script-src 'self'");
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>CSP test</title></head>
<body>
  <h1>CSP test</h1>
  <p id="a">External script has not run.</p>
  <p id="b">Inline script has not run.</p>

  <script src="app.js"></script>
  <script>document.getElementById("b").textContent = "Inline script ran.";</script>
</body>
</html>
