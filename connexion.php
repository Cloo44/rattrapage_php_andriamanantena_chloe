<?php
    session_start();

    include "utils/tool.php";
    include "env.php";
    include "utils/bdd.php";
    include "model/user.php";

    function connexion() {
        if (isset($_POST["submit"])) {
            if (!empty($_POST["email"]) && !empty($_POST["password"])) {
                $email = sanitize($_POST["email"]);
                $password = sanitize($_POST["password"]);
                if (isUserByEmailExists($email)) {
                    $userConnected = findUserByEmail($email);
                    if (password_verify($password, $userConnected["password"])) {
                        $_SESSION["idUser"] = $userConnected["idUser"];
                        $_SESSION["firstname"] = $userConnected["firstname"];
                        $_SESSION["connected"] = true;

                        header('Location: index.php');
                    }
                    return "les informations de connexion sont incorrectes.";
                } 
                return "Les informations de connexion sont incorrectes.";
            } 
            return "Merci de remplir tous les champs.";
        }
    }

    $message = connexion();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./public/style.css" rel="stylesheet">
    <title>Connexion</title>
</head>
<body>
    <header>
        <?php include "./navbar.php" ?>
    </header>
    
    <form action="" method="post">
        <div>
            <input type="email" name="email" id="email" placeholder="Email">
            <input type="password" name="password" id="psswd" placeholder="Mot de passe">
            <input type="submit" value="Se connecter" name="submit">
        </div>
            
            
        <?= $message ?>
    </form>
</body>
</html>

