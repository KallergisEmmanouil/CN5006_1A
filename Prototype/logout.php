<?php

/* Creates or ressumes session */
session_start();

/* Clears all session variables */
$_SESSION = [];

/* Destroys session */
session_destroy();

/* Redirects to the landing page */
header("Location: index.php");
exit();

?>