<?php
// フロント確認用ダミー(後でControllerから渡される $results に置き換える)
// $results は着順順に並んだ10頭の配列
$results = [
    ['finish_position' => 1,  'horse_number' => 3,  'name' => 'シャドウブレード'],
    ['finish_position' => 2,  'horse_number' => 8,  'name' => 'ブレイブハート'],
    ['finish_position' => 3,  'horse_number' => 1,  'name' => 'パパサンナイス'],
    ['finish_position' => 4,  'horse_number' => 10, 'name' => 'サクラモチコ'],
    ['finish_position' => 5,  'horse_number' => 2,  'name' => 'ラストゴッド'],
    ['finish_position' => 6,  'horse_number' => 5,  'name' => 'タナカジロウ'],
    ['finish_position' => 7,  'horse_number' => 6,  'name' => 'カツカレー'],
    ['finish_position' => 8,  'horse_number' => 4,  'name' => 'マシュマロチャン'],
    ['finish_position' => 9,  'horse_number' => 7,  'name' => 'ココアプリン'],
    ['finish_position' => 10, 'horse_number' => 9,  'name' => 'ニクマンタベタイ'],
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>レース結果</title>
    <link rel="stylesheet" href="../css/result.css">
</head>
<body>
    <div class="container">
        <header class="result-header">
            <h1>レース結果</h1>
        </header>

        <main class="result-list">
            <?php foreach ($results as $horse): ?>
                <div class="result-card rank-<?= $horse"
        </main>
</body>
</html>