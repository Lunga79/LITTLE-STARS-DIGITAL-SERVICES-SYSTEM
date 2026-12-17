
<?php
require_once '../config/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

$message = "";
$error = "";

$uploadDir = __DIR__ . '/../uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* UPLOAD IMAGE */
if (isset($_POST['upload'])) {

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {

        $uploadError = $_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE;

        switch ($uploadError) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $error = "The image exceeds the server upload limit. Increase the PHP upload limit.";
                break;
            case UPLOAD_ERR_PARTIAL:
                $error = "The image upload was incomplete. Please try again.";
                break;
            case UPLOAD_ERR_NO_FILE:
                $error = "Please select an image.";
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                $error = "The server temporary folder is missing.";
                break;
            case UPLOAD_ERR_CANT_WRITE:
                $error = "The server could not write the uploaded image.";
                break;
            default:
                $error = "Image upload failed. Error code: " . $uploadError;
        }

    } else {

        $file = $_FILES['image'];
        $tmpName = $file['tmp_name'];
        $originalName = basename($file['name']);

        $imageInfo = @getimagesize($tmpName);

        if ($imageInfo === false) {
            $error = "The selected file is not a recognised image.";
        } else {

            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if ($extension === '') {
                $extension = 'img';
            }

            $newFileName = bin2hex(random_bytes(16)) . '.' . $extension;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($tmpName, $destination)) {

                $category = $conn->real_escape_string($_POST['category'] ?? '');
                $description = $conn->real_escape_string($_POST['description'] ?? '');
                $image = $conn->real_escape_string($newFileName);

                $sql = "INSERT INTO gallery (image, category, description, uploaded_at)
                        VALUES ('$image', '$category', '$description', NOW())";

                if ($conn->query($sql)) {
                    $message = "Image uploaded successfully.";
                } else {
                    unlink($destination);
                    $error = "Database error: " . $conn->error;
                }

            } else {
                $error = "Unable to save the image. Check the uploads folder permissions.";
            }
        }
    }
}

/* DELETE IMAGE */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $result = $conn->query("SELECT image FROM gallery WHERE id = $id");

    if ($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();
        $imagePath = $uploadDir . basename($row['image']);

        if ($conn->query("DELETE FROM gallery WHERE id = $id")) {

            if (is_file($imagePath)) {
                unlink($imagePath);
            }

            header("Location: admin-gallery.php");
            exit();

        } else {
            $error = "Unable to delete image.";
        }
    }
}

/* GET GALLERY IMAGES */
$gallery = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Gallery</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
body {
    margin: 0;
    padding: 20px;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

.admin-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #263b55;
    padding: 15px 25px;
    border-radius: 8px;
    margin-bottom: 25px;
}

.admin-navigation a {
    display: inline-block;
    color: white;
    text-decoration: none;
    padding: 11px 20px;
    border-radius: 5px;
    font-weight: bold;
}

.admin-navigation .dashboard-link {
    background: #3c6088;
}

.admin-navigation .logout-link {
    background: #dc3545;
}

.admin-navigation a:hover {
    opacity: 0.85;
}

.container {
    width: 95%;
    max-width: 1400px;
    margin: auto;
}

.upload-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.upload-box input,
.upload-box select,
.upload-box textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-sizing: border-box;
}

.upload-box button {
    background: #176b45;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 5px;
    cursor: pointer;
}

.message {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 5px;
}

.success {
    background: #e2f5e9;
    color: #176b45;
}

.error {
    background: #ffe5e5;
    color: #a00000;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.gallery-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.gallery-card img {
    width: 100%;
    height: 400px;
    object-fit: contain;
    background: #eee;
    display: block;
}

.gallery-info {
    padding: 15px;
}

.delete-btn {
    display: inline-block;
    background: #c62828;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    margin-top: 10px;
}

@media (max-width: 600px) {
    .gallery-grid {
        grid-template-columns: 1fr;
    }

    .gallery-card img {
        height: 300px;
    }

    .admin-navigation {
        gap: 10px;
        padding: 12px;
    }

    .admin-navigation a {
        padding: 10px;
        font-size: 12px;
    }
}
</style>
</head>

<body>

<!-- ADMIN NAVIGATION -->
<nav class="admin-navigation">
    <a href="admin-dashboard.php" class="dashboard-link">
        ADMIN DASHBOARD
    </a>

    <a href="admin-logout.php" class="logout-link">
        LOG OUT
    </a>
</nav>

<div class="container">

<h1>Manage Gallery</h1>

<?php if ($message): ?>
    <div class="message success">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="message error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="upload-box">

    <h2>Upload New Image</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="file"
               name="image"
               accept="image/*"
               required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Classroom">Classroom</option>
            <option value="Activities">Activities</option>
            <option value="Events">Events</option>
            <option value="Outdoor">Outdoor</option>
            <option value="Other">Other</option>
        </select>

        <textarea name="description"
                  placeholder="Image description"></textarea>

        <button type="submit" name="upload">Upload Image</button>

    </form>

</div>

<h2>Gallery Images</h2>

<div class="gallery-grid">

<?php if ($gallery && $gallery->num_rows > 0): ?>

    <?php while ($row = $gallery->fetch_assoc()): ?>

        <div class="gallery-card">

            <img
                src="../uploads/<?= rawurlencode($row['image']) ?>"
                alt="<?= htmlspecialchars($row['description']) ?>"
                loading="lazy"
            >

            <div class="gallery-info">

                <h3><?= htmlspecialchars($row['category']) ?></h3>

                <p><?= htmlspecialchars($row['description']) ?></p>

                <a
                    class="delete-btn"
                    href="admin-gallery.php?delete=<?= (int)$row['id'] ?>"
                    onclick="return confirm('Are you sure you want to delete this image?');"
                >
                    Delete Image
                </a>

            </div>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No images have been uploaded yet.</p>

<?php endif; ?>

</div>

</div>

</body>
</html>
