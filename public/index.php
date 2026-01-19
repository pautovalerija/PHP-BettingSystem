<?php
session_start();

/* ручные подключения классов */
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/DTO/UserDTO.php';

use App\Database;
use App\DTO\UserDTO;

/* проверка авторизации */
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = Database::connect();
$userId = $_SESSION['user_id'];

/* получаем баланс */
$stmt = $db->prepare(
    "SELECT amount FROM balances WHERE user_id = ? AND currency = 'EUR'"
);
$stmt->execute([$userId]);
$balanceRow = $stmt->fetch();

$user = new UserDTO(
    $userId,
    'Test User',
    'EUR',
    $balanceRow['amount']
);

/* обработка ставки */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)$_POST['amount'];
    $coef   = (float)$_POST['coef'];

    if ($amount >= 1 && $amount <= 500 && $amount <= $user->balance) {
        $db->beginTransaction();

        $db->prepare(
            "INSERT INTO bets (user_id, amount, coefficient, status)
             VALUES (?, ?, ?, 'pending')"
        )->execute([$userId, $amount, $coef]);

        $db->prepare(
            "UPDATE balances SET amount = amount - ?
             WHERE user_id = ? AND currency = 'EUR'"
        )->execute([$amount, $userId]);

        $db->commit();

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/client.css">
    <title>Client</title>
</head>
<body>

<h3>Баланс: <?= $user->balance ?> <?= $user->currency ?></h3>

<form method="post">
    <input type="number" name="amount" min="1" max="500" required>

    <select name="coef">
        <option value="1.5">Команда 1 – Команда 2 (1.5)</option>
        <option value="2.2">Команда 3 – Команда 4 (2.2)</option>
    </select>

    <button type="submit">Сделать ставку</button>
</form>



<a href="admin.php">Перейти в админку</a> |
<a href="logout.php">Выйти</a>

</body>
</html>