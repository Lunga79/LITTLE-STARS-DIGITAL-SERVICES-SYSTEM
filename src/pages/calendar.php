
<?php require_once "../config/config.php"; ?>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
    .calendar-description {
        white-space: pre-wrap;
        line-height: 1.7;
        overflow-wrap: break-word;
        margin-top: 10px;
    }

    .calendar-event {
        margin-bottom: 25px;
        padding-bottom: 15px;
    }
</style>

<header>
    <h1>School Calendar</h1>
</header>

<nav>
    <a href="../index.php">Home</a>
    <a href="calendar.php">Calendar</a>
    <a href="apply.php">Apply</a>
</nav>

<div class="container">

<?php
$res = $conn->query("SELECT * FROM calendar ORDER BY event_date ASC");

if ($res && $res->num_rows > 0) {

    while ($row = $res->fetch_assoc()) {

        echo '<div class="calendar-event">';

        echo '<h3>' . htmlspecialchars($row['event_title']) . '</h3>';

        echo '<p>Date: ' . htmlspecialchars($row['event_date']) . '</p>';

        echo '<div class="calendar-description">';
        echo htmlspecialchars($row['description']);
        echo '</div>';

        echo '<hr>';

        echo '</div>';
    }

} else {
    echo '<p>No calendar events available.</p>';
}
?>

</div>
