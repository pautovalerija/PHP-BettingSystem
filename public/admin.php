<?php
session_start();

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    require_once '../src/Database.php';
    use App\Database;

    $db = Database::connect();

    if (isset($_POST['win'])) {
        $betId = (int)$_POST['bet_id'];

        $bet = $db->query(
            "SELECT * FROM bets WHERE id = $betId"
        )->fetch();

        if ($bet && $bet['status'] === 'pending') {
            $win = $bet['amount'] * $bet['coefficient'];

            $db->beginTransaction();

            $db->query("UPDATE bets SET status='win' WHERE id=$betId");
            $db->query(
                "UPDATE balances SET amount = amount + $win
                WHERE user_id = {$bet['user_id']}"
            );

            $db->commit();
        }
    }

    $bets = $db->query("SELECT * FROM bets")->fetchAll();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/admin.css">
    <title>Admin</title>
</head>
<body>
    <h3>Админка</h3>

    <?php foreach ($bets as $bet): ?>
        <div class="bet">
            Ставка #<?= $bet['id'] ?> |
            <?= $bet['amount'] ?> × <?= $bet['coefficient'] ?> |
            <?= $bet['status'] ?>

            <?php if ($bet['status'] === 'pending'): ?>
                <form method="post" style="display:inline">
                    <input type="hidden" name="bet_id" value="<?= $bet['id'] ?>">
                    <button name="win">Win</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <hr>
    <a href="index.php">← Назад к клиенту</a>
</body>
</html>

