
<?php
include("../config/config.php");

// Destroy admin session
session_unset();
session_destroy();

// Return to website homepage
header("Location: ../index.php");
exit();
?>
