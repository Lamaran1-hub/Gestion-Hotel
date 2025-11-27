<?php

use App\modeles\ModeleClasse;

if(!empty($_POST) && empty($_GET['id'])) :
    unset($_POST['id']);
    extract(array: $_POST);
    try {
        ModeleClasse::add('paiement',$_POST);
    }catch(Exception $e){
        echo $e->getMessage();die();
    }
elseif(isset($_GET['id']) && !empty($_GET['id'])) :
    $opti = explode("-",$_GET['id']);   
    if($opti[0]== "del"){
        try {
            ModeleClasse::delete($opti[1],"paiement");
            header('location:'.LINK.'Paiement');
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }elseif($opti[0]== "edit" && !empty($_POST)){
        try {
            extract($_POST);
            unset($_POST['id']);
            ModeleClasse::update('paiement',$_POST, $opti[1]);
            header('location:'.LINK.'Paiement');
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }       
endif; 


$reservations = [];
try{
    $reservation = ModeleClasse::getall("reservation");
    foreach ($reservation as $value) {
        $object = [
            "id" => $value["id"],
            "utilisateur_id" => $value["clients_id"],
            "hotel_id" => $value["hotel_id"],
            "chambre_id" => $value["chambre_id"],
            "date_debut" => $value["date_debut"],
            "date_fin" => $value["date_fin"],
            "etat" => $value["etat"],
            "prix_total" => $value["prix_total"],
        ];
        array_push($reservations, $object);
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
} 




$paiements = [];
try{
    $paiement = ModeleClasse::getall("paiement");
    foreach ($paiement as $value) {
        $object = [
            "id" => $value["id"],
            "reservation_id" => $value["reservation_id"],
            "montant" => $value["montant"],
            "mode_paiement" => $value["mode_paiement"],
            "date_paiement" => $value["date_paiement"],
            "etat" => $value["etat"],
        ];
        array_push($paiements, $object);
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
} 






  
