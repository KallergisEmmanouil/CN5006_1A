<?php

/* The required role id for the Librarian page is 2 */
$required_role_id = 2;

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
    include __DIR__ . "/../Includes/headerLibrarian.php";

    ?>

    <main>

        <h1>Manage Reservations</h1>

    </main>

    <?php include __DIR__ . "/../Includes/footer.php"; ?>
    
</body>
</html>