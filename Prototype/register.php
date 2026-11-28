<?php

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

$usernameErr = $emailErr = $passErr = $roleErr = $specialCodeErr = "";
$username = $email = $password = $role = $specialCode = "";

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

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bookworm Library</title>
    <link rel="icon" type="image/png" href="Images/BookwormLibrary.png">
</head>

<body>

<form id="registerForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">

    Username: <input type="text" id="username" name="username" value="<?php echo $username;?>">
    <span class="error" id="usernameError"></span>
    <span class="error">* <?php echo $usernameErr;?></span>
    <br><br>
    
    Email: <input type="text" id="email" name="email" value="<?php echo $email;?>">
    <span class="error" id="emailError"></span>
    <span class="error">* <?php echo $emailErr;?></span>
    <br><br>

    Password: <input type="password" id="password" name="password">
    <span class="error" id="passwordError"></span>
    <span class="error">* <?php echo $passErr;?></span>
    <br><br>
    
    Role: <select id="role" name="role">
    <option value="" <?php if($role == "") echo "selected"; ?>>Select a role</option>
    <option value="Member" <?php if($role == "Member") echo "selected"; ?>>Member</option>
    <option value="Librarian" <?php if($role == "Librarian") echo "selected"; ?>>Librarian</option>
    </select>

    <span class="error" id="roleError"></span>
    <span class="error">* <?php echo $roleErr;?></span>
    <br><br>

    Special Code: <input type="password" id="specialCode" name="specialCode">
    <span class="error" id="specialCodeError"></span>
    <span class="error">* <?php echo $specialCodeErr;?></span>
    <br><br>

    <input type="submit" name = "submit" value = "Submit">

</form>

<script src="JS/register.js"></script>

</body>
</html>