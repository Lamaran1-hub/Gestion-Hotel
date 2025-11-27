<?php

use App\modeles\ModeleClasse;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifiez si un fichier a été téléchargé
    if (isset($_FILES['photo_url']) && $_FILES['photo_url']['error'] == 0) {
        // Générer un nom de fichier unique
        $unique_filename = uniqid() . '-' . basename($_FILES['photo_url']['name']);
        $photo_path = 'images/chambres/' . $unique_filename;
        
        if (move_uploaded_file($_FILES['photo_url']['tmp_name'], $photo_path)) {
            // Ajoutez le chemin de l'image au tableau $_POST
            $_POST['photo_url'] = $photo_path;
        } else {
            echo "Erreur lors du téléchargement de l'image.";
            die();
        }
    }

    if (empty($_GET['id'])) {
        unset($_POST['chambreId']);
        try {
            ModeleClasse::add('chambre', $_POST);
        } catch (Exception $e) {
            echo $e->getMessage();
            die();
        }
    } elseif (isset($_GET['id']) && !empty($_GET['id'])) {
        $opti = explode("-", $_GET['id']);
        if ($opti[0] == "edit" && !empty($_POST)) {
            try {
                extract($_POST);
                if (empty($photo_path)) {
                    unset($_POST["photo_url"]);
                }
                unset($_POST['chambreId']);
                ModeleClasse::update('chambre', $_POST, $opti[1]);
                header('Location: ' . LINK . 'chambre');
            } catch (Exception $e) {
                echo $e->getMessage();
                die();
            }
        }
    }
}

// Récupérer les chambres avec les photos en binaire
$chambres = [];
try {
    $chambre = ModeleClasse::getall("chambre");
    foreach ($chambre as $value) {
        try {
            $hotel1 = ModeleClasse::getone($value["hotel_id"], "hotels");
        } catch (Exception $e) {
            echo $e->getMessage();
            die();
        }
        $object = [
            "id" => $value["id"],
            "hotel_name" => $hotel1["nomHotel"],
            "prix_par_nuit" => $value["prix_par_nuit"],
            "capacite" => $value["capacite"],
            "etat" => $value["etat"],
            "description" => $value["description"],
            "photo" => base64_encode($value["photo_url"]) // Assurez-vous que la photo est encodée en base64
        ];
        array_push($chambres, $object);
    }
} catch (Exception $e) {
    echo $e->getMessage();
    die();
}

$hotels = [];
try{
    $hotel = ModeleClasse::getall("hotels");
    foreach ($hotel as $value) {
        $object = [
            "id" => $value["id"],
            "nomHotel" => $value["nomHotel"],
            
        ];
        array_push($hotels, $object);
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
    
} 

