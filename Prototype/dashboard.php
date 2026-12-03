<?php

/* Connect with the authentication.php file */
include __DIR__ . "/Includes/authentication.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bookworm Library</title>
    <link rel="icon" type="image/png" href="Images/BookwormLibrary.png">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <?php include __DIR__ . "/Includes/header.php"; ?>

    <main>

        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <p>You are successfully logged in!</p>

        <?php

        if($_SESSION["role_id"] == 1) {
            echo "<p>You are logged in as a Member.</p>";
        } elseif ($_SESSION["role_id"] == 2) {
            echo "<p>You are logged in as a Librarian.</p>";
        }

        ?>

        <?php if($_SESSION["role_id"] == 1): ?>
            <a href="Member/index.php">Go to Member Area</a>
        <?php elseif ($_SESSION["role_id"] == 2): ?>
            <a href="Librarian/index.php">Go to Librarian Area</a>
        <?php endif; ?>

        <a href="logout.php">Log Out</a>

    </main>

    <?php include __DIR__ . "/Includes/footer.php"; ?>
    
</body>
</html>