<?php
    session_start();

    include "utils/tool.php";
    include "env.php";
    include "utils/bdd.php";
    include "model/note.php";

    $notes = getAllNote($_SESSION["idUser"]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./public/style.css" rel="stylesheet">
    <title>Vos notes</title>
</head>
<body>
    <header>
        <?php include "./navbar.php" ?>
    </header>
          
    <main>
        <table>
            <thead>
                <th>Titre</th>
                <th>Contenu</th>
                <th>Date</th>
            </thead>
            <?php foreach ($notes as $note):?>
                <tr>
                    <td><?= $note["title"] ?></td>  
                    <td><?= $note["content"] ?></td>  
                    <td><?= $note["created_at"] ?></td>
                </tr>
            <?php endforeach ?>
        </table>

    </main>
</body>
</html>

