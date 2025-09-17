    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>    
        </ul>                 
        <ul>
            <?php if (isset($_SESSION["connected"])) :?>
            <li><a href="showAllNote.php">Liste des notes</a></li>
            <li><a href="addNote.php">Nouvelle note</a></li>
            <li><a href="deconnexion.php">Se déconnecter</a></li>
            <?php else : ?>
            <li><a href="register.php">S'inscrire</a></li>
            <li><a href="connexion.php">Se connecter</a></li>
            <?php endif ?>
        </ul>
    </nav>