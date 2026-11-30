<?php

/* Connect with the database.php file */
require_once __DIR__ . "/config/database.php";

/* Trim and remove backslashes from input */
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

/* Variable Initialisation */
$username = $email = $password = $role = $specialCode = "";
$usernameErr = $emailErr = $passErr = $roleErr = $specialCodeErr = "";
$registrationSuccess = $registrationError = "";

/* PHP Validation */
if($_SERVER["REQUEST_METHOD"] == "POST") {

    if(empty($_POST["username"])) {
        $usernameErr = "Username is required";
    } else {

        $username = test_input($_POST["username"]);

        if(!preg_match("/^[a-zA-Z-'α-ωΑ-Ωά-ώΆ-Ώ'\s]*$/u", $username)) {
            $usernameErr = "Only letters, hyphens and spaces are allowed";
        }
    }

    if(empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {

        $email = test_input($_POST["email"]);

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email address format";
        }
    }

    if(empty($_POST["password"])) {
        $passErr = "Password is required";
    } else {
        
        $password = $_POST["password"];

        if(strlen($password) < 8) {
            $passErr = "Password must be at least 8 characters";
        }
    }

    if(empty($_POST["role"])) {
        $roleErr = "Role is required";
    } else {

        $role = test_input($_POST["role"]);

        if(!in_array($role, ["Member", "Librarian"], true)) {
            $roleErr = "Invalid role";
        }
    }

    if(empty($_POST["specialCode"])) {
        $specialCodeErr = "Special code is required";
    } else {

        $specialCode = test_input($_POST["specialCode"]);

        if($role == "Member") {

            if($specialCode != "MEMB2026") {
                $specialCodeErr = "Invalid special code";
            }

        } elseif($role == "Librarian") {

            if($specialCode != "LIBR2026") {
                $specialCodeErr = "Invalid special code";
            }
        }
    }
}

/* Valid credentials check */
if($_SERVER["REQUEST_METHOD"] == "POST" &&
    $usernameErr == "" &&
    $emailErr == "" &&
    $passErr == "" &&
    $roleErr == "" &&
    $specialCodeErr == "") {

    /* Role and role_id connection */
    if($role == "Member") {
        $role_id = 1;
    } elseif ($role == "Librarian") {
        $role_id = 2;
    }

    /* Password hashing */
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    /* SQL statement preparation */
    $stmt = $conn -> prepare(
        "INSERT INTO users (username, email, password, role_id)
        VALUES (?, ?, ?, ?)"
    );

    /* Input values insertion into the users table of the library database */
    $stmt -> bind_param(
        "sssi",
        $username,
        $email,
        $hashedPassword,
        $role_id
    );

    /* PHP tries executing the insertion */
    try {

        if($stmt -> execute()) {
            $registrationSuccess = "Registration successful!";
        }

    /* If it fails, it checks whether the error is a generic one or due to a duplicate email */
    } catch (mysqli_sql_exception $e) {

        if($e -> getCode() == 1062) {
            $registrationError = "This email address is already registered.";
        } else {
            $registrationError = "Registration failed. Please try again.";
        }

    }

    $stmt -> close();
}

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

    <header class="header-content">

        <div class="container">
            <img src="Images/BookwormLibrary.png" alt="Bookworm Library logo">
            <h1>Bookworm Library</h1>
        </div>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>

    </header>

    <div class="form-container">
        <?php if($registrationSuccess != ""): ?>
            <p class="success">
                <?php echo $registrationSuccess; ?>
            </p>
        <?php endif; ?>

        <?php if($registrationError != ""): ?>
            <p class="error">
                <?php echo $registrationError; ?>
            </p>
        <?php endif; ?>

        <form id="registerForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <fieldset>
            <legend>Register</legend>

                <div class="form-field">
                    <label for="username">Username:</label>

                    <div class="input-error">
                        <input type="text" id="username" name="username" value="<?php echo $username;?>">

                        <span class="error">* <?php echo $usernameErr;?></span>
                        <span class="error" id="usernameError"></span>
                    </div>
                </div>
                    
                <div class="form-field">
                    <label for="email">Email:</label>

                    <div class="input-error">
                        <input type="text" id="email" name="email" value="<?php echo $email;?>">

                        <span class="error">* <?php echo $emailErr;?></span>
                        <span class="error" id="emailError"></span>
                    </div>
                </div>

                <div class="form-field">
                    <label for="password">Password:</label>

                    <div class="input-error">
                        <input type="password" id="password" name="password">

                        <span class="error">* <?php echo $passErr;?></span>
                        <span class="error" id="passwordError"></span>
                    </div>
                </div>
                    
                <div class="form-field">
                    <label for="role">Role:</label>

                    <div class="input-error">
                        <select id="role" name="role">
                        <option value="" <?php if($role == "") echo "selected"; ?>>Select a role</option>
                        <option value="Member" <?php if($role == "Member") echo "selected"; ?>>Member</option>
                        <option value="Librarian" <?php if($role == "Librarian") echo "selected"; ?>>Librarian</option>
                        </select>

                        <span class="error">* <?php echo $roleErr;?></span>
                        <span class="error" id="roleError"></span>
                    </div>
                </div>

                <div class="form-field">
                    <label class="specialCode">Special Code:</label>

                    <div class="input-error">
                        <input type="password" id="specialCode" name="specialCode">

                        <span class="error">* <?php echo $specialCodeErr;?></span>
                        <span class="error" id="specialCodeError"></span>
                    </div>
                </div>

                <button type="submit">Submit</button>

            </fieldset>
        </form>
    </div>

    <footer>
        <p>&copy; 2026 Bookworm Library. All rights reserved.</p>
    </footer>

<script src="JS/register.js"></script>

</body>
</html>