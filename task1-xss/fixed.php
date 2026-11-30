<?php
$msg = $_GET["msg"] ?? "";
echo "Message: " . htmlspecialchars($msg, ENT_QUOTES, "UTF-8");
