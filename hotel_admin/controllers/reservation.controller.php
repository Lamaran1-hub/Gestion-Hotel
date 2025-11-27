<?php

use App\modeles\ModeleClasse;


if(!empty($_POST) && empty($_GET['id'])) :
    unset($_POST['reservationId']);
    extract(array: $_POST);
    try {
        ModeleClasse::add('reservation',$_POST);
        $tab['etat'] = "occupe";
        ModeleClasse::update("chambre", $tab,$chambre_id);
    }catch(Exception $e){
        echo $e->getMessage();die();
    }
elseif(isset($_GET['id']) && !empty($_GET['id'])) :
    $opti = explode("-",$_GET['id']);   
    if($opti[0]== "del"){
        try {
            ModeleClasse::delete($opti[1],"reservation");
            header('location:'.LINK.'reservation');
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }elseif($opti[0]== "edit" && !empty($_POST)){
        try {
            extract($_POST);
            unset($_POST['reservationId']);
            ModeleClasse::update('reservation',$_POST, $opti[1]);
            header('location:'.LINK.'reservation');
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

$chambres = [];
try{
    $chambre = ModeleClasse::getall("chambre");
    foreach ($chambre as $value) {
        if($value["etat"] == "libre") :
            $hotel2 = ModeleClasse::getone($value["hotel_id"],"hotels");
            $object = [
                "id" => $value["id"],
                "nomHotel" => $hotel2["nomHotel"],
                
            ];
            array_push($chambres, $object);
        endif;
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
} 

$clients = [];
try{
    $client = ModeleClasse::getall("utilisateur");
    foreach ($client as $value) {
        if($value["role"] == "client") : 
            $object = [
                "id" => $value["id"],
                "telephone" => $value["telephone"],
                "nom" => $value["nom"],
                "prenom" => $value["prenom"],
            ];
            array_push($clients, $object);
        endif;    
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
} 







  
