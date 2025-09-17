<?php

function newNote(array $note) {
    try {
        $title = $note["title"];
        $content = $note["content"];
        $created_at = $note["created_at"];
        $idUsers = $_SESSION["idUser"];

        $request = "INSERT INTO note(title, content, created_at, id_users) VALUE (?,?,?,?);";

        $req = connectBDD()->prepare($request);

        $req->bindParam(1, $title, PDO::PARAM_STR);
        $req->bindParam(2, $content, PDO::PARAM_STR);
        $req->bindParam(3, $created_at, PDO::PARAM_STR);
        $req->bindParam(4, $idUsers, PDO::PARAM_INT);

        $req->execute();

    } catch (\Exception $e) {
        throw new Exception($e->getMessage());
    }
    
}

function getAllNote(int $idUsers):array {
    try {
        $request = "SELECT n.title, n.content, n.created_at FROM note AS n INNER JOIN users ON n.id_users = users.id_users WHERE n.id_users = ? ORDER BY n.created_at";

        $req = connectBDD()->prepare($request);
        $req->bindParam(1, $idUsers, PDO::PARAM_INT);
        $req->execute();

        return $req->fetchAll(\PDO::FETCH_ASSOC);  

    } catch (\Exception $e) {
        throw new Exception($e->getMessage());
    }
}

