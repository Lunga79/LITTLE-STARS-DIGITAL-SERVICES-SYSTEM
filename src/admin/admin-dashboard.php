
<?php
include '../config/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Little Stars - Admin Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
        }

        .header {
            background: #263b55;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h2 {
            font-size: 24px;
        }

        .header a {
            color: white;
            text-decoration: none;
            background: #dc3545;
            padding: 11px 20px;
            border-radius: 5px;
        }

        .container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 10px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .dashboard-card {
            background: white;
            padding: 35px 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .dashboard-card h3 {
            margin-bottom: 15px;
            color: #263b55;
        }

        .dashboard-card p {
            margin-bottom: 22px;
            color: #666;
        }

        .dashboard-card a {
            display: inline-block;
            background: #263b55;
            color: white;
            padding: 11px 22px;
            border-radius: 5px;
            text-decoration: none;
        }

        .dashboard-card a:hover {
            background: #3c6088;
        }
    </style>
</head>

<body>

<header class="header">
    <h2>Little Stars Admin</h2>
    <a href="admin-logout.php">LOG OUT</a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Admin Dashboard</h1>
        <p>Welcome to the Little Stars administration panel.</p>
    </div>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Gallery Management</h3>
            <p>Upload, manage and delete gallery images.</p>
            <a href="admin-gallery.php">Open Gallery</a>
        </div>

        <div class="dashboard-card">
            <h3>Careers Management</h3>
            <p>Manage career opportunities and job listings.</p>
            <a href="admin-jobs.php">Manage Careers</a>
        </div>

        <div class="dashboard-card">
            <h3>Calendar Management</h3>
            <p>Manage school events and calendar activities.</p>
            <a href="admin-calender.php">Open Calendar</a>
        </div>

    </div>

</div>

</body>
</html>
