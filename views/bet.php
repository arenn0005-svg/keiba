<?php
$entries = [
    ['horse_number' => 1,  'name' => 'パパサンナイス', 'style' => 1, 'odds' => 5.2],
    ['horse_number' => 2,  'name' => 'ラストゴッド',   'style' => 2, 'odds' => 3.1],
    ['horse_number' => 3,  'name' => 'シャドウブレード', 'style' => 3, 'odds' => 4.5],
    ['horse_number' => 4,  'name' => 'マシュマロチャン', 'style' => 4, 'odds' => 12.0],
    ['horse_number' => 5,  'name' => 'タナカジロウ',   'style' => 1, 'odds' => 6.8],
    ['horse_number' => 6,  'name' => 'カツカレー',     'style' => 4, 'odds' => 8.5],
    ['horse_number' => 7,  'name' => 'ココアプリン',   'style' => 1, 'odds' => 15.0],
    ['horse_number' => 8,  'name' => 'ブレイブハート', 'style' => 2, 'odds' => 2.8],
    ['horse_number' => 9,  'name' => 'ニクマンタベタイ', 'style' => 3, 'odds' => 25.0],
    ['horse_number' => 10, 'name' => 'サクラモチコ',   'style' => 2, 'odds' => 3.5],
]
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>出走馬</title>
    <link rel="stylesheet" href="../css/bet.css">
</head>
<body>
    <div class="container">
        <header class="bet-header">
            <h1>出走馬</h1>
        </header>

        <main class="entry-list">
            <?php foreach($entries as $horse):?>
                <div class="horse-card" data-number="<? $horse['horse_number'] ?>">
                    <span class= "horse-number color-<?= $horse['horse_number'] ?>">
                        <?= $horse['horse_number']?>
                    </span>
                    <span class="horse-name"><?= htmlspecialchars($horse['name']) ?></span>

                    <span class="horse-style" style="diplay: none;">
                        <?= $horse['odds'] ?>倍
                    </span>
                </div>
            <?php endforeach; ?>
        </main>

        <footer class="bet-footer">
            <a href="../controllers/race_controller.php" class="btn btn-primary">
                レース開始
            </a>
            <a href="../views/title.php" class="btn btn-secondary">
                タイトルに戻る
            </a>
        </footer>
    </div>
</body>
</html>