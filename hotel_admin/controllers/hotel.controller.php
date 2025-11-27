
<?php

use App\modeles\ModeleClasse;


if (!empty($_POST) && empty($_GET['id'])) :
    unset($_POST['hotelId']);
    extract($_POST);

    if (isset($_FILES['photoHotel']) && $_FILES['photoHotel']['error'] == 0) {
        // Générer un nom de fichier unique
        $unique_filename = uniqid() . '-' . basename($_FILES['photoHotel']['name']);
        $photo_path = 'images/hotels/' . $unique_filename;

        if (move_uploaded_file($_FILES['photoHotel']['tmp_name'], $photo_path)) {
            // Ajoutez le chemin de l'image au tableau $_POST
            $_POST['photoHotel'] = $photo_path;
        } else {
            echo "Erreur lors du téléchargement de l'image.";
            die();
        }
    }

    try {
        ModeleClasse::add('hotels', $_POST);
    } catch (Exception $e) {
        echo $e->getMessage();
        die();
    }
elseif (isset($_GET['id']) && !empty($_GET['id'])) :
    $opti = explode("-", $_GET['id']);   
    if ($opti[0] == "del") {
        try {
            ModeleClasse::delete($opti[1], "hotels");
            header('location:' . LINK . 'hotel');
        } catch (Exception $e) {
            echo $e->getMessage();
            die();
        }
    } elseif ($opti[0] == "edit" && !empty($_POST)) {
        try {
            extract($_POST);

            if (isset($_FILES['photoHotel']) && $_FILES['photoHotel']['error'] == 0) {
                // Générer un nom de fichier unique pour l'image modifiée
                $unique_filename = uniqid() . '-' . basename($_FILES['photoHotel']['name']);
                $photo_path = 'images/hotels/' . $unique_filename;

                if (move_uploaded_file($_FILES['photoHotel']['tmp_name'], $photo_path)) {
                    // Ajoutez le chemin de l'image au tableau $_POST
                    $_POST['photoHotel'] = $photo_path;
                } else {
                    echo "Erreur lors du téléchargement de l'image.";
                    die();
                }
            }

            if (empty($photo_path)) {
                unset($_POST["photoHotel"]);
            }
            unset($_POST['hotelId']);
            ModeleClasse::update('hotels', $_POST, $opti[1]);
            header('location:' . LINK . 'hotel');
        } catch (Exception $e) {
            echo $e->getMessage();
            die();
        }
    }       
endif;


$hotels = [];
try{
    $hotel = ModeleClasse::getall("hotels");
    
    if($_SESSION["userRole"] == "gestionnaire") {
        foreach ($hotel as $value) {
            if($value["gestionnaire_id"] == $_SESSION["userId"]){
                $object = [
                    "id" => $value["id"],
                    "nomHotel" => $value["nomHotel"],
                    "adresseHotel" => $value["adresseHotel"],
                    "emailHotel" => $value["emailHotel"],
                    "descriptionHotel" => $value["descriptionHotel"],
                ];
                array_push($hotels, $object);
            }
        }
    }
    else if($_SESSION["userRole"] == "admin"){
        foreach ($hotel as $value) {
            $object = [
                "id" => $value["id"],
                "nomHotel" => $value["nomHotel"],
                "adresseHotel" => $value["adresseHotel"],
                "emailHotel" => $value["emailHotel"],
                "descriptionHotel" => $value["descriptionHotel"],
            ];
            array_push($hotels, $object);
        }    
    }
        
}catch(Exception $e){
    echo $e->getMessage();die();
} 

$utilisateurs = [];
try{
    $utilisateur = ModeleClasse::getall("utilisateur");
    foreach ($utilisateur as $value) {
        if($value["role"] == "gestionnaire") : 
            $object = [
                "id" => $value["id"],
                "nom" => $value["nom"],
                "prenom" => $value["prenom"],
            ];
            array_push($utilisateurs, $object);
        endif;    
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
} 


  
