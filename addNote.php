<?php
    session_start();

    include "utils/tool.php";
    include "env.php";
    include "utils/bdd.php";
    include "model/note.php";

    function addNote(): string {
        if (isset($_POST["submit"])) {
            if (!empty($_POST["title"]) && !empty($_POST["content"]) && !empty($_POST["created_at"])) {
                $title = sanitize($_POST["title"]);
                $content = sanitize($_POST["content"]);
                $created_at = sanitize($_POST["created_at"]);

                $note = [];
                $note["title"] = $title;
                $note["content"] = $content;
                $note["created_at"] = $created_at;
                newNote($note);
                return "Note créée avec succès.";
            } return "Merci de remplir tous les champs.";
        } return "";
    }

    $message = addNote();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./public/style.css" rel="stylesheet">
    <title>Nouvelle note</title>
</head>
<body>
    <header>
        <?php include "./navbar.php" ?>
    </header>
    
    <main>
        <form action="" method="post">
            <div>
                <input type="text" name="title" id="title" placeholder="Titre de la note">
                <input type="text" name="content" id="content" placeholder="Note...">
                <input type="date" name="created_at" id="date">
                <input type="submit" value="Valider" name="submit">   
            </div>
            <?= $message ?>
        </form>
    </main>  
</body>
</html>

