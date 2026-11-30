<?php
// uploads go next to htdocs, not inside it, so no URL can reach them
$folder = dirname($_SERVER["DOCUMENT_ROOT"]) . "/wst-uploads";
if (!is_dir($folder)) mkdir($folder);

$allowed = ["image/jpeg" => "jpg", "image/png" => "png"];
$maxSize = 2 * 1024 * 1024;
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $f = $_FILES["pic"] ?? null;

    if (!$f || $f["error"] !== UPLOAD_ERR_OK) {
        $msg = "Upload failed.";
    } elseif ($f["size"] > $maxSize) {
        $msg = "File is too big (2 MB max).";
    } else {
        // look at the real bytes, not what the browser claims
        $type = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f["tmp_name"]);

        if (!isset($allowed[$type])) {
            $msg = "Only JPEG and PNG images are allowed.";
        } else {
            $newName = bin2hex(random_bytes(8)) . "." . $allowed[$type];
            move_uploaded_file($f["tmp_name"], "$folder/$newName");
            $msg = "Saved as $newName";
        }
    }
}
?>
<h1>Upload a picture</h1>
<p><?= htmlspecialchars($msg) ?></p>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="pic">
  <button>Upload</button>
</form>
