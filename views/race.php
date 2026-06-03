<?php

$entries = [
    ['horse_number' => 1,  'name' => 'パパサンナイス',   'style' => 1],
    ['horse_number' => 2,  'name' => 'ラストゴッド',     'style' => 2],
    ['horse_number' => 3,  'name' => 'シャドウブレード', 'style' => 3],
    ['horse_number' => 4,  'name' => 'マシュマロチャン', 'style' => 4],
    ['horse_number' => 5,  'name' => 'タナカジロウ',     'style' => 1],
    ['horse_number' => 6,  'name' => 'カツカレー',       'style' => 4],
    ['horse_number' => 7,  'name' => 'ココアプリン',     'style' => 1],
    ['horse_number' => 8,  'name' => 'ブレイブハート',   'style' => 2],
    ['horse_number' => 9,  'name' => 'ニクマンタベタイ', 'style' => 3],
    ['horse_number' => 10, 'name' => 'サクラモチコ',     'style' => 2],
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>レース</title>
    <link rel="stylesheet" href="../css/race.css">
</head>
<body>
    <div class="container">
        <header class="race-header">
            <h1>レース</h1>
            
            <p class="race-info" style="display: none;">
                距離: <span class="race-distance">1000m</span> /
                種別: <span class="race-category">通常</span>
            </p>
        </header>

        <main class="track">
            <div class="track-start">START</div>
            <div class="track-goal">GOAL</div>

            <div class="lanes">
                <?php foreach ($entries as $horse): ?>
                    <div class="lane" data-number="<?= $horse['horse_number'] ?>">
                        <div class="horse color-<?= $horse['horse_number'] ?>">
                            <?= $horse['horse_number'] ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>

        <footer class="race-footer">
            <button id="start-button" class="btn btn-primary">
                スタート
            </button>
        </footer>
    </div>


    <script>
        const raceData = <?= json_encode($entries) ?>;
    </script>
    <script src="../js/race.js"></script>
</body>
</html>