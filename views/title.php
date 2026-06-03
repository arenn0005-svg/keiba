<?php
// タイトル画面(現時点ではPHP処理なし)
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>競馬ゲーム</title>
    <link rel="stylesheet" href="../css/title.css">
</head>
<body>
    <div class="container">
        <header class="title-header">
            <h1 class="game-title">
                <span class="title-main">ダービー</span>
            </h1>
        </header>

        <main class="menu">
            <a href="../controllers/bet_controller.php" class="btn btn-primary">
                レースに行く
            </a>
            <a href="../controllers/history_controller.php" class="btn btn-secondary">
                レース履歴
            </a>
        </main>

        <footer class="title-footer" style = "display: none;">
            <p>所持金: ¥10,000</p>
        </footer>
    </div>
</body>
</html>