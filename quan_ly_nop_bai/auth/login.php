
<?php
session_start();
require "../config/database.php";
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $stmt=$pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $u=$stmt->fetch();
    if ($u && password_verify($_POST['password'],$u['password'])) {
        $_SESSION['user']=$u;
        header("Location: ../index.php");
    }
}
?>
<form method="post">
    <input name="username">
    <input name="password" type="password">
    <button>Login</button>
</form>
