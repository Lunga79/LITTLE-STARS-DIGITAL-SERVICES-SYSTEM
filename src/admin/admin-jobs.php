
<?php
include("../config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

$message = "";
$editJob = null;

// UPDATE EXISTING JOB
if (isset($_POST['update_job'])) {
    $id = intval($_POST['job_id']);
    $title = trim($_POST['title']);
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE jobs SET title = ?, description = ? WHERE id = ?");
    $stmt->bind_param("ssi", $title, $description, $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: admin-jobs.php?updated=1");
        exit();
    }

    $message = "Unable to update job.";
    $stmt->close();
}

// POST NEW JOB
if (isset($_POST['post_job'])) {
    $title = trim($_POST['title']);
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO jobs(title, description) VALUES(?, ?)");
    $stmt->bind_param("ss", $title, $description);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: admin-jobs.php?posted=1");
        exit();
    }

    $message = "Unable to post job.";
    $stmt->close();
}

// DELETE JOB
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin-jobs.php?deleted=1");
    exit();
}

// LOAD JOB FOR EDITING
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);

    $stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultEdit = $stmt->get_result();
    $editJob = $resultEdit->fetch_assoc();

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .job-description {
            white-space: pre-wrap;
            line-height: 1.7;
            overflow-wrap: break-word;
            margin: 10px 0;
        }

        .job-actions {
            display: flex;
            gap: 15px;
            margin: 10px 0;
        }

        .edit-link {
            color: #0877c9;
            font-weight: bold;
        }

        .delete-link {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h1><?php echo $editJob ? "Edit Job" : "Post New Job"; ?></h1>
</header>

<nav>
    <a href="admin-dashboard.php">ADMIN DASHBOARD</a>
    <a href="admin-logout.php">LOG OUT</a>
</nav>

<?php if (isset($_GET['updated'])): ?>
    <p>Job updated successfully!</p>
<?php endif; ?>

<?php if (isset($_GET['posted'])): ?>
    <p>Job posted successfully!</p>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <p>Job deleted successfully!</p>
<?php endif; ?>

<?php if ($message !== ""): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST">

    <?php if ($editJob): ?>
        <input type="hidden" name="job_id"
               value="<?php echo (int)$editJob['id']; ?>">
    <?php endif; ?>

    <input
        type="text"
        name="title"
        placeholder="Job Title"
        value="<?php echo htmlspecialchars($editJob['title'] ?? ''); ?>"
        required
    >
    <br><br>

    <textarea
        name="description"
        placeholder="Job Description"
        rows="10"
        required
    ><?php echo htmlspecialchars($editJob['description'] ?? ''); ?></textarea>
    <br><br>

    <?php if ($editJob): ?>
        <button type="submit" name="update_job">Update Job</button>
        <a href="admin-jobs.php">Cancel</a>
    <?php else: ?>
        <button type="submit" name="post_job">Post Job</button>
    <?php endif; ?>

</form>

<hr>

<h3>Available Jobs</h3>

<?php
$result = $conn->query("SELECT * FROM jobs ORDER BY id DESC");

while ($row = $result->fetch_assoc()) {
    echo "<div class='job-item'>";

    echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";

    echo "<div class='job-description'>";
    echo htmlspecialchars($row['description']);
    echo "</div>";

    echo "<div class='job-actions'>";

    echo "<a class='edit-link' href='admin-jobs.php?edit=" .
         (int)$row['id'] . "'>Edit</a>";

    echo "<a class='delete-link' href='admin-jobs.php?delete=" .
         (int)$row['id'] . "'
         onclick=\"return confirm('Are you sure you want to delete this job?');\">
         Delete</a>";

    echo "</div>";

    echo "</div><hr>";
}
?>

</body>
</html>
