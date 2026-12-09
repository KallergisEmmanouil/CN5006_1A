<?php

/* Creates or ressumes session */
session_start();

/* Connect with the database.php file */
require_once __DIR__ . "/config/database.php";

/* Variable Initialisation */
$email = $password = "";
$emailErr = $passErr = $loginErr = "";

/* PHP Validation */
if($_SERVER["REQUEST_METHOD"] == "POST") {

    if(empty($_POST["email"])) {
        $emailErr = "Email is required!";
    } else {

        $email = trim($_POST["email"]);

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Please enter a valid email address!";
        }
    }

    if(empty($_POST["password"])) {
        $passErr = "Password is required!";
    } else {
        $password = $_POST["password"];

        if(strlen($password) < 8) {
            $passErr = "Password must be 8 or more characters!";
        }
    }
}

/* Valid credentials check */
if($_SERVER["REQUEST_METHOD"] == "POST" &&
    $emailErr == "" &&
    $passErr == "") {

    /* Prepare SQL statement */
    $stmt = $conn -> prepare(
        "SELECT user_id, username, password, role_id
         FROM users
         WHERE email = ?"
    );

    /* Search the library database for the submitted email */
    $stmt -> bind_param("s", $email);

    $stmt -> execute();

    /* Retrieve the matching user */
    $result = $stmt -> get_result();

    $user = $result -> fetch_assoc();

    /* Check if the specific user exists in the database */
    if($user) {

        /* If the user exists and their password matches the submitted password, login succeeds */
        if(password_verify($password, $user["password"])) {
            
            /* Replaces old session id with a new one to prevent Session Fixation attacks */
            session_regenerate_id(true);

            /* Assign the user's attributes to the session */
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = $user["role_id"];

            /* Redirect to the corresponding index page */
            if($_SESSION["role_id"] == 1):
                header("Location: Member/index.php");
                exit();
            elseif ($_SESSION["role_id"] == 2):
                header("Location: Librarian/index.php");
                exit();
            endif;

        } else {
            $loginErr = "Incorrect email or password!";
        }

    } else {
        $loginErr = "Incorrect email or password!";
    }

    $stmt -> close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bookworm Library</title>
    <link rel="icon" type="image/png" href="Images/BookwormLibrary.png">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

    <?php

    $basePath = "";
    include __DIR__ . "/Includes/header.php";

    ?>

    <div class="form-container">
        <?php if($loginErr != ""): ?>
            <p class="error">
                <?php echo $loginErr; ?>
            </p>
        <?php endif; ?>

        <form id="loginForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <fieldset>
            <legend>Login</legend>
                    
                <div class="form-field">

                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email" value=
                    "<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

                    <span class="error">* <?php echo $emailErr; ?> </span>

                </div>

                <div class="form-field">

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">

                    <span class="error">* <?php echo $passErr; ?> </span>

                </div>

                <button type="submit">Login</button>

            </fieldset>
        </form>
    </div>

    <?php include __DIR__ . "/Includes/footer.php"; ?>

</body>
</html>