<?php
    session_start();

    include "utils/tool.php";
    include "env.php";
    include "utils/bdd.php";
    include "model/user.php";

    $message = register();

    function register(): string {
        if (isset($_POST["submit"])) {
            if (!empty($_POST["firstname"]) && !empty($_POST["lastname"]) && !empty($_POST["email"]) && !empty($_POST["password"])) {
                $firstname = sanitize($_POST["firstname"]);
                $lastname = sanitize($_POST["lastname"]);
                $email = sanitize($_POST["email"]);
                $password = sanitize($_POST["password"]);
                if (!isUserByEmailExists($email)) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $user = [];
                    $user["firstname"] = $firstname;
                    $user["lastname"] = $lastname;
                    $user["email"] = $email;
                    $user["password"] = $hash;
                    addUser($user);
                    return "Le compte " . $email . " a été ajouté en BDD.";
                } else {
                    return "Ce compte existe déja.";
                }
            } else {
                return "Veuillez remplir tous les champs de formulaire.";
            }
        }
    return "";
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./public/style.css" rel="stylesheet">
    <title>Inscription</title>
</head>
<body>
    <header>
        <?php include "./navbar.php" ?>
    </header>

    <main>
        <form action="" method="post">
            <div>
                <input type="text" name="firstname" id="fname" placeholder="Prénom">
                <input type="text" name="lastname" id="lname" placeholder="Nom">
                <input type="email" name="email" id="email" placeholder="Email">
                <input type="password" name="password" id="psswd" placeholder="Mot de passe"> 
                <input type="submit" value="S'incrire" name="submit">
            </div>
            
            <?= $message ?>
        </form>
    </main>
     
</body>
</html>

