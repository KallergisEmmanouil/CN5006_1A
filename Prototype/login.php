<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bookworm Library</title>
    <link rel="icon" type="image/png" href="Images/BookwormLibrary.png">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <?php include __DIR__ . "/Includes/header.php"; ?>

    <div class="form-container">
        <form id="registerForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <fieldset>
            <legend>Login</legend>
                    
                <div class="form-field">

                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email">

                </div>

                <div class="form-field">

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">

                </div>

                <button type="submit">Login</button>

            </fieldset>
        </form>
    </div>

    <?php include __DIR__ . "/Includes/footer.php"; ?>

</body>
</html>