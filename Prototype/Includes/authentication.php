<?php

/* Creates or ressumes session */
session_start();

/* Checks if a user id exists in the session */
if(!isset($_SESSION["user_id"])) {

    /* If there isn't, redirects to the login page */
    header("Location: ../login.php");
    exit();

}

/* If the required role id and the session role id don't match, the user gets an error */
if(isset($required_role_id) && $_SESSION["role_id"] != $required_role_id) {
    die("Forbidden Action");
}

?>