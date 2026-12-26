<?php
// Définition des genres pour les variables




function controlerDate(string $valeur): bool {
    if (preg_match("/^(\d{1,2})[\/|\-|\.](\d{1,2})[\/|\-|\.](\d\d)(\d\d)?$/", $valeur, $regs)) {
        $jour = ($regs[1] < 10) ? "0" . $regs[1] : $regs[1];
        $mois = ($regs[2] < 10) ? "0" . $regs[2] : $regs[2];
        if ($regs[4]) {
            $an = $regs[3] . $regs[4];
        } else {
            return false;
        }
        return checkdate((int)$mois, (int)$jour, (int)$an);
    } else {
        return false;
    }
}

// Fonction de connexion à la base de données
function connecter(): ?PDO
{
    require_once('../../../www-prod/config.php');


    // Options de connexion
    $options = [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ];

    // Connexion à la base de données
    try {
        $dsn = DB_HOST . DB_NAME;
        $connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $connection;
    } catch (PDOException $e) {
        echo "Connexion à MySQL impossible : ", $e->getMessage();
        //exit(); // Arrêter l'exécution du script en cas d'échec de connexion
        return null;
    }
}

// Enregistrement d'une image téléversée : type vérifié côté serveur,
// nom de fichier régénéré (aucun nom fourni par l'utilisateur n'est conservé).
function enregistrerImage(array $fichier): ?string {
    if (($fichier['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $types = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    $mime = mime_content_type($fichier['tmp_name']);
    if (!isset($types[$mime])) {
        return null;
    }
    $chemin = 'images/' . bin2hex(random_bytes(16)) . '.' . $types[$mime];
    return move_uploaded_file($fichier['tmp_name'], $chemin) ? $chemin : null;
}

class Patrimoine
{
    // A créer

        private int $idP;
        private string $nom;
        private string $genre;
        private string $region;
        private string $ethnie;
        private string $presentation;
        private string $dateN;
        private string $imageP;
        

        public function __construct(int $idP, string $nom, string $genre, string $region, string $ethnie, string $presentation, string $dateN,string $imageP){
            $this->idP=$idP;
            $this->nom=$nom;
            $this->genre=$genre;
            $this->region=$region;
            $this->ethnie=$ethnie;
            $this->presentation=$presentation;
            $this->dateN=$dateN;
            $this->imageP=$imageP;
        }

        public function __toString(): string {
            return "Patrimoine [Nom: {$this->nom}, Date de naissance: {$this->dateN}, ID: {$this->idP}]";
        }
    
        
        public function enregistrer():bool {
            $connexion = connecter();
            if(!$connexion){
                return false;
            }
            
            try{
                $requete="INSERT INTO Patrimoine(nom, genre, region, ethnie, presentation, dateN, imageP) VALUES (:nom, :genre, :region, :ethnie, :presentation, :dateN, :imageP)";
                $stmt=$connexion->prepare($requete);
                $data=[
                    ':nom' => $this->nom,
                    ':genre' => $this->genre,
                    ':region' => $this->region,
                    ':ethnie' => $this->ethnie,
                    ':presentation' => $this->presentation,
                    ':dateN' => date("Y-m-d", strtotime($this->dateN)),
                    ':imageP' => $this->imageP
                ];
                $resultat=$stmt->execute($data);
                if($resultat){
                    $this->idP=$connexion->lastInsertId();
                }
                return $resultat;
            }
            catch(PDOException $e){
                error_log("Erreur lors de l'enregistrement: " . $e->getMessage());
                return false;
            }
            finally{
                $connexion=null;
            }
        }

        public function modifier(): bool{
            $connexion = connecter();
            if(!$connexion){
                return false;
            }
            $requete="UPDATE Patrimoine   SET nom =:nom, genre = :genre, region = :region, ethnie = :ethnie, presentation = :presentation, dateN =:dateNE, imageP=:imageP WHERE idP =:idP";
            $stmt=$connexion->prepare($requete);
            $data=array(
                ':nom' => $this->nom,
                ':genre' => $this->genre,
                ':region' => $this->region,
                ':ethnie' => $this->ethnie,
                ':presentation' => $this->presentation,
                ':dateNE' => date("Y-m-d", strtotime($this->dateN)),
                ':imageP' => $this->imageP,
                ':idP' => $this->idP
            );
            $resultat=$stmt->execute($data);
            
            return $resultat;
        }

        public function supprimer(): bool {
            $connexion= connecter();
            if(!$connexion){
                return false;
            }
            $requete="DELETE FROM Patrimoine WHERE idP = :idPl";
            $stmt =$connexion->prepare($requete);
            $data=array(
                ':idPl' =>$this->idP,
            );
            $resultat=$stmt->execute($data);
            return $resultat;
        }
}

?>



