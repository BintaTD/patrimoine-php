<?php

include('donnees.php');
$nom = "";
$genre= "";
$region= "";
$ethnie = "";
$presentation = "";
$dateN = "";
$img="";
// Détection de l'action à effectuer

$action = isset($_GET['action']) ? trim($_GET['action']) : null;
$erreur = ["nom" => "","genre" => "", "region" => "", "ethnie" => "", "presentation" => "", "dateN" => "", "imageP"=>""];
switch ($action) {
   
    case "afficher":
        $corps = "<h1>Liste des patrimoines</h1>";
        $connection = connecter();
        $requete = "SELECT * FROM Patrimoine";

        try {
            
            // Exécution de la requête
            $query = $connection->query($requete);
            $query->setFetchMode(PDO::FETCH_OBJ);
            $corps .= "<div class='grid-container'>";
            $corps .= "<div class='item'>idP</div>";
            $corps .= "<div class='item'>Nom</div>";
            $corps .= "<div class='item'>Genre</div>";
            $corps .= "<div class='item'>Région</div>";
            $corps .= "<div class='item'>Ethnie</div>";
           
            $corps .= "<div class='item'>Date de naissance</div>";
            $corps .= "<div class='item'>Action</div>";
            $corps .="</div>";

            $corps.="<h1></h1> ";
            
            $tab=$query->fetchAll();
            foreach ($tab as $patrimoine){
               
                $corps.= "<div class='grid-container' > <span> <u><b> $patrimoine->idP </b></u></span> ";
                $corps.= "<span>  $patrimoine->nom  </span>";
                $corps.= "<span> $patrimoine->genre </span>";
                $corps.= "<span> $patrimoine->region </span>";
                $corps.= "<span> $patrimoine->ethnie </span>";
               
                $corps.= "<span> $patrimoine->dateN </span> ";
                $corps.= "<span><a href='index.php?action=modifier&idP=" .$patrimoine->idP . "'>
                <span class='glyphicon glyphicon-pencil'></span>
                </a>  
                <a href='index.php?action=supprimer&idP=" .$patrimoine->idP. "'>
                <span class='glyphicon glyphicon-trash'></span>
                </a>
                <a href='index.php?action=details&idP=" .$patrimoine->idP . "'>
                <span class='glyphicon glyphicon-book'></span>
                </a> 
                </span></div>";
            }

            }
         catch (PDOException $e) {
            echo "Erreur lors de l'exécution de la requête : ", $e->getMessage();
        } finally {
            // Fermeture de la connexion et libération de la ressource
            $query = null;
            $connection = null;
        }
        $zonePrincipale = $corps;
        break;
    
    case "delete":
        $connection =connecter();
        $idP = key_exists('idP',$_POST)? $_POST['idP']: null;

        $corps="<h1>Suppression du patrimoine ".$idP."</h1>" ;
        
        $patrimoine = new Patrimoine($idP,'','','','','','','');
        if($patrimoine->supprimer()){
            $zonePrincipale="<h1>Patrimoine supprimée avec succès </h1>";
        }
        else{
            $zonePrincipale="<h1>Erreur lors de la suppression</h1>";
        }
        
        break;
    case "update":
        $connection =connecter();
        $type = key_exists('type',$_POST)? $_POST['type']: null;
        $idP = key_exists('idP',$_GET)? $_GET['idP']: null;
        $nom = key_exists('nom',$_POST)? $_POST['nom']: null;
        $genre = key_exists('genre',$_POST)? $_POST['genre']: null;
        $region = key_exists('region',$_POST)? $_POST['region']: null;
        $ethnie = key_exists('ethnie',$_POST)? $_POST['ethnie']: null;
        $presentation= key_exists('presentation',$_POST)? $_POST['presentation']: null;
        $dateN = key_exists('dateN',$_POST)? $_POST['dateN']: null;
        if(isset($_FILES['imageP']) && $_FILES['imageP']['error'] == 0) {
            $dossier="images/";
            $fichierTemp=$_FILES["imageP"]["tmp_name"];
            $nomFichier= basename($_FILES["imageP"]["name"]);
            $chemin=$dossier . $nomFichier;
            if(move_uploaded_file($fichierTemp , $chemin)) {
                $img= $chemin;
                
            }
            else {
                $img=null;
            }
        }
        else{
            $img=null;
        }

        $patrimoine = new Patrimoine($idP, $nom, $genre, $region, $ethnie, $presentation, $dateN,$img);

        $corps="<h1>Mise à jour du patrimoine ".$idP."</h1>" ;
        $corps.= '<h2>'.$idP.' '.$nom.' '.$dateN.'</h2>';
        if($patrimoine->modifier()){
            $zonePrincipale=$corps ;
        }
        else{
            $zonePrincipale="<h1>Erreur lors de la mise a jour</h1>";
        }        
        
        break;
    case "modifier": //un id particulier
        $cible = "update";
        $idP = $_GET["idP"];
        
        $connection = connecter();
        $requete = "SELECT nom ,genre, region, ethnie, presentation,  dateN, imageP FROM Patrimoine WHERE idP= :idPL";
        $stmt = $connection->prepare($requete);
        $data = array(
            ':idPL' => $idP
        );
        $stmt->execute($data);
        $patrimoine = $stmt->fetch(PDO::FETCH_ASSOC);  
        if($patrimoine){
            $nom = $patrimoine["nom"];
            $genre = $patrimoine["genre"];
            $region = $patrimoine["region"]; 
            $ethnie = $patrimoine["ethnie"];
            $presentation = $patrimoine["presentation"]; 
            $dateN = $patrimoine["dateN"]; 
            $img= $patrimoine["imageP"]; 
            include("formulairePatrimoine.html");
            $zonePrincipale = $corps;
        }
        else{
            $zonePrincipale="<h1>Patrimoine non trouvé</h1>";
        }
        break;

    case "saisir": // Saisie via le formulaire
        $cible='saisir'; //insertion des données
        $idP="";
        if (!isset($_POST["nom"]) && !isset($_POST["dateN"]) && !isset($_POST["genre"]) && !isset($_POST["region"]) && !isset($_POST["ethnie"]) && !isset($_POST["presentation"]) && !isset($_POST["imageP"])) {
            // Affichage du formulaire
            include("formulairePatrimoine.html");
            $zonePrincipale = $corps;
        } else {
            // Traitement des données du formulaire
            // Récupération des données
            $erreur=array();
            $nom = isset($_POST['nom']) ? trim($_POST['nom']) : "";
            $dateN = isset($_POST['dateN']) ? trim($_POST['dateN']) : "";
            $genre = isset($_POST['genre']) ? trim($_POST['genre']) : "";
            $region = isset($_POST['region']) ? trim($_POST['region']) : "";
            $ethnie = isset($_POST['ethnie']) ? trim($_POST['ethnie']) : "";
            $presentation = isset($_POST['presentation']) ? trim($_POST['presentation']) : "";
            
            if(isset($_FILES['imageP']) && $_FILES['imageP']['error'] == 0) {
                $dossier="images/";
                $fichierTemp=$_FILES["imageP"]["tmp_name"];
                $nomFichier= basename($_FILES["imageP"]["name"]);
                $chemin=$dossier . $nomFichier;
                if(move_uploaded_file($fichierTemp , $chemin)) {
                    $img= $chemin;
                    
                }
                else {
                    $img=null;
                }
            }
            else{
                $img=null;
            }
            
            // Vérification des champs
            if (empty($nom)) {
                $erreur["nom"] = "il manque un nom";
            }
            else if (is_numeric($nom)) {
            $erreur["nom"] = "Le nom ne doit pas être un nombre";
            }   
            else if (is_numeric($nom[0])) {
                $erreur["nom"] = "Le nom ne doit pas commencer par un chiffre";
            }
         
            if (empty($dateN)){ 
                $erreur["dateN"] = "Il manque une date";
            }
            elseif (!controlerDate($dateN)) {
                $erreur["dateN"] = "dateN incorrect";
            }
            
            if (empty($ethnie)){ 
                $erreur["ethnie"] = "Il manque une ethnie";
            }
            if (empty($presentation)){ 
                $erreur["presentation"] = "Il manque une description";
            }
            // Comptage des erreurs
            $compteur_erreur = count($erreur);

            // Traitement en fonction du nombre d'erreurs
            if ($compteur_erreur == 0) {
                
                

                $patrimoine = new Patrimoine(0, $nom,$genre, $region, $ethnie, $presentation, $dateN,$img);
                if($patrimoine->enregistrer()){
                    $corps = "Insertion de : ". $nom . " crée le " . $dateN ."<br/>";
                
                    $zonePrincipale = $corps;
                }
                else{
                    $zonePrincipale="<h1>Erreur lors de l'enregistrement</h1>";
                }
                

            } else {
                // Affichage du formulaire avec les erreurs
                include("formulairePatrimoine.html");
                $zonePrincipale = $corps;
            }
        }
        break;

    case "details":
        $connection =connecter();
        $idP = $_GET["idP"];
        
        $requete = "SELECT * FROM Patrimoine WHERE idP= :idPL";
        $stmt = $connection->prepare($requete);
        $data = array(
            ':idPL' => $idP
        );
        $stmt->execute($data);
        $patrimoine = $stmt->fetch(PDO::FETCH_ASSOC);  
        if($patrimoine){
            $corps = "<div class='grid-detail'>";
            $corps .= "<h1>Détails du patrimoine: ". $patrimoine["nom"]."</h1>";
            $corps .= "<div class='grid-img'>";
            if(!empty($patrimoine["imageP"])){
                $corps .= "<img src='". htmlspecialchars($patrimoine["imageP"]) . "'alt ='" . htmlspecialchars($patrimoine["nom"]) . "'>";
            }
            $corps .= "</div>";

            $corps .= "<section class='detail-section'>";
            $corps .= "<h2>Description</h2>";
            $corps .= "<div class='description-content'>".$patrimoine["presentation"]."</div>";
            $corps .= "</section>";

            $corps .= "<section class='detail-section'>";
            
            $corps.= "<p> Le patrimoine <strong>" . htmlspecialchars($patrimoine["nom"])."</strong> est un élémént culturel de type <strong>". htmlspecialchars($patrimoine["genre"])."</strong>, originaire
                        de la <strong>" . htmlspecialchars($patrimoine["region"]). "</strong>. Il est associé à l'ethnie <strong>" . htmlspecialchars($patrimoine["ethnie"]) . "</strong> et a été crée le <strong>"
                        . htmlspecialchars($patrimoine["dateN"])."</strong>. </p>";
            
            
            $corps .= "</section>";
            $corps .= "</div>";
        }
        else{
            $zonePrincipale="<h1>Patrimoine non trouvé</h1>";
        }
        $zonePrincipale=$corps;
        break;


        case "propos":
            
            $corps = "<section class='propos-section'>";
            $corps .= "<h2>Information étudiante : </h2>";
            $corps .= "<ul>";
            $corps .= "<li><strong>Numéro étudiant</strong> : 22310439</li>";
            $corps .= "<li><strong>Nom</strong> : Diallo</li>";
            $corps .= "<li><strong>Prénom</strong> : Fatoumata Binta</li>";
            $corps .= "<li><strong>Groupe TP</strong> : 2B</li>";
            $corps.= "</ul>";
            $corps .= "</section>";

            $corps .= "<section class='propos-section'>";
            $corps .= "<h2>Travail réalisé : </h2>";
            $corps .= "<ul>";
            $corps .= "<li>Affichage des objets</li>";
            $corps .= "<li>Ajout d'objets</li>";
            $corps .= "<li>Suppression d'objet</li>";
            $corps .= "<li>Modification d'objet</li>";
            $corps .= "<li>Ajout d'image pour illustrer l'objet</li>";
            $corps.= "</ul>";
            $corps.= "<p>Cliquez sur le petit livre vous montrera la description de l'objet avec une image qui l'illustre et les informations comprementaires. Le nom du patrimoine et de l'ethnie doit toujours
            commencé par une majuscule.</p>";
            $corps .= "</section>";

            $zonePrincipale=$corps;
        break;

    case "supprimer": //un id particulier
        $idP=$_GET["idP"];
        $connection =connecter();
        $tab = '<form action="index.php?action=delete" method="post">
                <input type="hidden" name="type" value="' . 'confirmdelete' . '"/>
                <input type="hidden" name="idP" value="' . $idP. '"/>
    
                 <p>Etes vous sûr de vouloir supprimer cette patrimoine  ?</p>
                <p>
                    <input type="submit" value="Enregistrer" class="btn btn-danger">
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </p>
        </form>';
        
        $corps = $tab;
        $zonePrincipale=$corps ;
        $connection = null;
        break;
    default:
        $zonePrincipale = "";
        break;
    }    

// Inclusion du squelette HTML
include("squelette.php");
?>
