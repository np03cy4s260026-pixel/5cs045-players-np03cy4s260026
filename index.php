<?php


require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO exam_players (player_name, age, city_id) VALUES (?, ?, ?)'
    );
    $stmt->execute([trim($_POST['name']), $_POST['age'], $_POST['city_id']]);
    header('Location: index.php');
    exit;
}

$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';

$stmt = $pdo->prepare(
    'SELECT p.player_name, p.age, c.city_name
     FROM exam_players p
     JOIN exam_cities c ON c.city_id = p.city_id
     WHERE c.city_name LIKE ?
     ORDER BY c.city_id DESC'
);
$stmt->execute(["%$q%"]);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Players</h1>

    <form method="post">
        <label for="name">Player name</label>
        <input type="text" id="name" name="name" required>
        <label for="age">Age</label>
        <input type="number" id="age" name="age" required>
        <label for="city_id">City ID</label>
        <input type="number" id="city_id" name="city_id" required>
        <button type="submit">Add player</button>
    </form>

    <form method="get">
        <label for="q">Search by city</label>
        <input type="text" id="q" name="q" value="<?= e($q) ?>">
        <button type="submit">Search</button>
    </form>

    <?php if (!$rows): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table>
            <tr><th>Name</th><th>Age</th><th>City</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['player_name']) ?></td>
                    <td><?= e($r['age']) ?></td>
                    <td><?= e($r['city_name']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>