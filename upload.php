<?php
require_once 'includes/header.php';

$message = '';
function uploadPortfolioFile($file) {
    $allowed = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload error.");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File exceeds 2MB limit.");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!array_key_exists($ext, $allowed)) {
        throw new Exception("Only PDF, JPG, PNG files are allowed.");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if ($mime !== $allowed[$ext]) {
        throw new Exception("Invalid file type.");
    }

    $newName = uniqid('portfolio_') . '_' . time() . '.' . $ext;
    $destination = 'uploads/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Failed to save uploaded file.");
    }

    return $newName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['portfolio'])) {
    try {
        $savedName = uploadPortfolioFile($_FILES['portfolio']);
        $message = '<p class="success">Portfolio file uploaded successfully: ' . htmlspecialchars($savedName) . '</p>';
    } catch (Exception $e) {
        $message = '<p class="error">Upload failed: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
}
?>

<h2>Upload Portfolio File</h2>
<?= $message ?>

<form method="post" enctype="multipart/form-data">
    <p>
        <label>Choose file (PDF, JPG, PNG - max 2MB):<br>
            <input type="file" name="portfolio" accept=".pdf,.jpg,.jpeg,.png" required>
        </label>
    </p>
    <p><button type="submit">Upload File</button></p>
</form>

<?php require_once 'includes/footer.php'; ?>