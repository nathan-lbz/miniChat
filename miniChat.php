<?php
session_start(); 

require_once 'connexion.php';

if(!isset($_SESSION['pseudo']))
{
    $_SESSION['pseudo'] = '';	
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Mini Chat</title>
</head>
<body>
    <div class="container">
        <h1>Mini Chat</h1>
        <form id="formulaire" method = "POST">
            <label for="pseudo">Pseudo :</label>
            <input type="text" id="pseudo" name="pseudo" value="<?php echo htmlspecialchars($_SESSION['pseudo']); ?>" required>
            <br><br>
            <label for="message">Message :</label>
            <input type="text" id="message" name="message" required>
            <br><br>
            <input type="submit" value="Envoyer">

        </form>
            <?php
            $reponse = $bdd->query('SELECT messages_pseudo,DATE_FORMAT(messages_dateM, \'%d/%m/%Y\') AS date,DATE_FORMAT(messages_dateM, \'%Hh%imin%ss\') AS heure,messages_contenu FROM messages ORDER BY messages_dateM DESC LIMIT 0, 5'); 
            ?>
            <h2>Derniers messages :</h2>
            <div id="messages">
                <?php 
                while ($donnees = $reponse->fetch())
                {?>
                    <p><strong><?php echo htmlspecialchars($donnees['messages_pseudo']); ?></strong> 
                    [le <?php echo htmlspecialchars($donnees['date']); ?> à <?php echo htmlspecialchars($donnees['heure']); ?>] : 
                    <?php echo htmlspecialchars($donnees['messages_contenu']); ?></p>
                <?php
                }
                ?>
                <?php 
                if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])){ 
                    $_SESSION['pseudo']=strip_tags($_POST['pseudo']); 
                    $req = $bdd->prepare('INSERT INTO messages (messages_pseudo, messages_contenu, messages_dateM) VALUES (?, ?, NOW())'); 
                    $req->execute(array($_SESSION['pseudo'], $_POST['message']));
                    header('Location: miniChat.php');
                }
            ?>
            </div>

    </div>
</body>
</html>