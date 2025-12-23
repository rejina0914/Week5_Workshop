<?php
require 'includes/header.php';

function uploadPortfolioFile($file) {
    $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    // Check upload error
    if ($file['error'] !== 0) {
        throw new Exception("File upload error.");
    }
    // Check file size
    if ($file['size'] > $maxSize) {
        throw new Exception("File size must be less than 2MB.");
    }
    // Get file extension
    $fileName = $file['name'];
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validate file extension
    if (!in_array($extension, $allowedTypes)) {
        throw new Exception("Only PDF, JPG, and PNG files are allowed.");
    }
    // Rename file
    $newName = "portfolio_" . time() . "." . $extension;
    // Upload directory
    $uploadDir = __DIR__ . "/uploads/";
    
    // Create directory if not exists
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            throw new Exception("Failed to create upload directory.");
        }
    }
    // Move file
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        throw new Exception("Failed to upload file.");
    }

    return $newName;
}
//Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        uploadPortfolioFile($_FILES['portfolio']);
        echo "<p style='color:green;'>File uploaded successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: {$e->getMessage()}</p>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    Upload Portfolio (PDF/JPG/PNG):<br><br>
    <input type="file" name="portfolio"><br><br>
    <button type="submit">Upload</button>
</form>

<?php
require 'includes/footer.php';
?>