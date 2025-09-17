<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./public/style.css" rel="stylesheet">
    <title>Accueil</title>
</head>
<body>
    <header>
        <?php include "./navbar.php" ?>
    </header>
    
    <main>
        <?php if (isset($_SESSION["connected"])) :?>
        <h2>Bienvenue <?= $_SESSION["firstname"] ?> !</h2>
        <?php else : ?>
        <p>Veuillez vous connecter pour accéder à vos notes.</p>
        <?php endif ?>
    </main>      
</body>
</html>

