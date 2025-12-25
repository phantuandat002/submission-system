
<?php
require "../config/database.php";
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $stmt=$pdo->prepare("INSERT INTO users(username,password,role) VALUES(?,?, 'student')");
    $stmt->execute([$_POST['username'], password_hash($_POST['password'],PASSWORD_DEFAULT)]);
    header("Location: login.php");
}
?>
<form method="post">
    <input name="username">
    <input name="password" type="password">
    <button>Register</button>
</form>
