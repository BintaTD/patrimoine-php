<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrimoine</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>
    <h1>Patrimoine</h1>
    <hr>
    <div class="Ycontainer">
        <div class="Ymain">
            <?php echo $zonePrincipale; ?>
        </div>
        <div class="Ysidebar">
            <p>
                
                <a href="index.php?action=afficher">Affichage des Patrimoines</a>
                <a href="index.php?action=saisir">Saisie d'un Patrimoine</a>
                <a href="index.php?action=propos">A propos</a>
               
                
            </p>
        </div>
    </div>
    <hr>
</body>
</html>
