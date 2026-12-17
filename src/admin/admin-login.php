
<?php
require_once '../config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT username, password FROM admin WHERE username = ? LIMIT 1"
    );

    if (!$stmt) {
        $error = "Database error: " . $conn->error;
    } else {

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($dbUsername, $dbPassword);

        if ($stmt->fetch()) {

            if (hash_equals((string)$dbPassword, (string)$password)) {

                session_regenerate_id(true);

                $_SESSION['admin'] = $dbUsername;

                $stmt->close();

                header("Location: admin-dashboard.php");
                exit;

            } else {
                $error = "Invalid username or password!";
            }

        } else {
            $error = "Invalid username or password!";
        }

        $stmt->close();
    }
}
?>

<style>
.container {
    width: 96%;
    height: 80%;
    background: linear-gradient(
        to top,
        rgba(0,0,0,0.8) 50%,
        rgba(0,0,0,0.8) 50%
    );
    position: absolute;
    padding: 25px;
    left: 4px;
}
</style>

<link rel="stylesheet" href="../assets/css/style.css">

<header>
    <h1>Admin Login</h1>
</header>

<div class="container">

    <form method="POST" action="admin-login.php">

        <input type="text" name="username"
               placeholder="Username" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <?php if (!empty($error)): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

</div>
