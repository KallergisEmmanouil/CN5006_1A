<?php

/* The required role id for the Member page is 1 (Member) */
$required_role_id = 1;

/* Connect with the authentication.php file */
require_once __DIR__ . "/../Includes/authentication.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member - Bookworm Library</title>
    <link rel="icon" type="image/png" href="../Images/BookwormLibrary.png">
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>

    <?php

    $basePath = "../";
    include __DIR__ . "/../Includes/header.php";

    ?>

    <main>

        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <p>You are successfully logged in, this is the Member area!</p>

        <?php

        if($_SESSION["role_id"] == 1) {
            echo "<p>You are logged in as a Member.</p>";
        } elseif ($_SESSION["role_id"] == 2) {
            echo "<p>You are logged in as a Librarian.</p>";
        }

        ?>

        <a href="../logout.php">Log Out</a>

    </main>

    <?php include __DIR__ . "/../Includes/footer.php"; ?>
    
</body>
</html>