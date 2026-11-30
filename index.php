<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="manifest" href="manifest.json">
</head>
<body>
    <header>
        <h1>Todo App</h1> 
        <button id="themeToggle" class="btn-theme" aria-label="Ganti Tema">Dark Mode</button>  
    </header>
    <div class="container">
        <?php include 'navibar.php'; ?>

        <main class='todoweb'>
            <?php include 'content.php'; ?>
        </main>
    </div> 
    <script src="script.js"></script> 
</body>
</html>