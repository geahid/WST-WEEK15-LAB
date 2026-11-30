<?php
function h($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$name = $_GET["name"] ?? "";
$site = $_GET["site"] ?? "";

// only let http and https links through
$scheme = strtolower(parse_url($site, PHP_URL_SCHEME) ?? "");
$siteOk = in_array($scheme, ["http", "https"], true);
?>
<h1>Same value, different places</h1>

<p>In the page body: <?= h($name) ?></p>

<p>In an attribute: <input value="<?= h($name) ?>"></p>

<p>In a link:
<?php if ($siteOk): ?>
  <a href="<?= h($site) ?>">visit</a>
<?php else: ?>
  (no link, scheme not allowed)
<?php endif; ?>
</p>

<script>
  var user = <?= json_encode($name, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  console.log("user is", user);
</script>
