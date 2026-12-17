
<?php
include '../config/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

$error = "";
$editEvent = null;

// ADD NEW EVENT
if (isset($_POST['add'])) {

    $title = trim($_POST['title']);
    $date = $_POST['date'];
    $desc = $_POST['description'];

    $stmt = $conn->prepare(
        "INSERT INTO calendar (event_title, event_date, description)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $title, $date, $desc);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: admin-calender.php?success=1");
        exit();
    } else {
        $error = "Unable to add event: " . $conn->error;
        $stmt->close();
    }
}

// UPDATE EXISTING EVENT
if (isset($_POST['update'])) {

    $id = intval($_POST['event_id']);
    $title = trim($_POST['title']);
    $date = $_POST['date'];
    $desc = $_POST['description'];

    $stmt = $conn->prepare(
        "UPDATE calendar
         SET event_title = ?, event_date = ?, description = ?
         WHERE id = ?"
    );

    $stmt->bind_param("sssi", $title, $date, $desc, $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: admin-calender.php?updated=1");
        exit();
    } else {
        $error = "Unable to update event: " . $conn->error;
        $stmt->close();
    }
}

// DELETE EVENT
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM calendar WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin-calender.php?deleted=1");
    exit();
}

// LOAD EVENT FOR EDITING
if (isset($_GET['edit'])) {

    $id = intval($_GET['edit']);

    $stmt = $conn->prepare(
        "SELECT * FROM calendar WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultEdit = $stmt->get_result();
    $editEvent = $resultEdit->fetch_assoc();

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Calendar Events</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .admin-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #263b55;
            padding: 15px 25px;
            margin-bottom: 25px;
        }

        .admin-navigation a {
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        .dashboard-link {
            background: #3c6088;
        }

        .logout-link {
            background: #dc3545;
        }

        .container {
            width: 95%;
            max-width: 1100px;
            margin: auto;
        }

        .event-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .event-form input,
        .event-form textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .event-form textarea {
            min-height: 180px;
            resize: vertical;
        }

        .event-form button {
            background: #176b45;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
        }

        .event-item {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .event-description {
            white-space: pre-wrap;
            line-height: 1.7;
            overflow-wrap: break-word;
            margin-top: 10px;
        }

        .edit-btn {
            display: inline-block;
            background: #176b9b;
            color: white;
            padding: 9px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
            margin-right: 10px;
        }

        .delete-btn {
            display: inline-block;
            background: #c62828;
            color: white;
            padding: 9px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
        }

        .cancel-btn {
            display: inline-block;
            margin-left: 10px;
            color: #333;
        }

        .success {
            background: #e2f5e9;
            color: #176b45;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .error {
            background: #ffe5e5;
            color: #a00000;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        @media(max-width: 600px) {
            .admin-navigation {
                padding: 12px;
                gap: 10px;
            }

            .admin-navigation a {
                padding: 10px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<nav class="admin-navigation">
    <a href="admin-dashboard.php" class="dashboard-link">
        ADMIN DASHBOARD
    </a>

    <a href="admin-logout.php" class="logout-link">
        LOG OUT
    </a>
</nav>

<div class="container">

    <header>
        <h1>
            <?= $editEvent ? "Edit Calendar Event" : "Add Calendar Event" ?>
        </h1>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">Event added successfully!</div>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <div class="success">Event updated successfully!</div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="success">Event deleted successfully!</div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="event-form">

        <form method="POST">

            <?php if ($editEvent): ?>
                <input
                    type="hidden"
                    name="event_id"
                    value="<?= (int)$editEvent['id'] ?>"
                >
            <?php endif; ?>

            <input
                type="text"
                name="title"
                placeholder="Event Title"
                value="<?= htmlspecialchars($editEvent['event_title'] ?? '') ?>"
                required
            >

            <input
                type="date"
                name="date"
                value="<?= htmlspecialchars($editEvent['event_date'] ?? '') ?>"
                required
            >

            <textarea
                name="description"
                placeholder="Event Description"
                rows="10"
            ><?= htmlspecialchars($editEvent['description'] ?? '') ?></textarea>

            <?php if ($editEvent): ?>

                <button type="submit" name="update">
                    Update Event
                </button>

                <a href="admin-calender.php" class="cancel-btn">
                    Cancel
                </a>

            <?php else: ?>

                <button type="submit" name="add">
                    Post Event
                </button>

            <?php endif; ?>

        </form>

    </div>

    <hr>

    <h2>Posted Events</h2>

    <div class="event-list">

        <?php
        $result = $conn->query(
            "SELECT * FROM calendar ORDER BY event_date DESC"
        );

        if ($result && $result->num_rows > 0):

            while ($row = $result->fetch_assoc()):
        ?>

            <div class="event-item">

                <strong>Title:</strong>
                <?= htmlspecialchars($row['event_title']) ?>

                <br>

                <strong>Date:</strong>
                <?= htmlspecialchars($row['event_date']) ?>

                <br>

                <strong>Description:</strong>

                <div class="event-description"><?= htmlspecialchars($row['description']) ?></div>

                <a
                    class="edit-btn"
                    href="admin-calender.php?edit=<?= (int)$row['id'] ?>"
                >
                    Edit Event
                </a>

                <a
                    class="delete-btn"
                    href="admin-calender.php?delete=<?= (int)$row['id'] ?>"
                    onclick="return confirm('Are you sure you want to delete this event?');"
                >
                    Delete Event
                </a>

            </div>

        <?php
            endwhile;

        else:
        ?>

            <p>No calendar events have been posted yet.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
