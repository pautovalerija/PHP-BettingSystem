<?php
session_start();
require_once '../src/Database.php';

use App\Database;

if ($_POST) {
    $db = Database::connect();

    $stmt = $db->prepare(
        "SELECT * FROM users WHERE login = ? AND password = ?"
    );
    $stmt->execute([$_POST['login'], $_POST['password']]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <title>login</title>
</head>
<body>
    <form method="post">
        <input name="login" placeholder="login">
        <input name="password" placeholder="password">
        <button>Login</button>
    </form>
</body>
</html>
