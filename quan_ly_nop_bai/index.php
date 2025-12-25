
<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: auth/login.php");
else echo "Welcome ".$_SESSION['user']['role'];
?>
