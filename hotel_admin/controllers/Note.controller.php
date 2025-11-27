<?php

use App\modeles\ModeleClasse;


if(!empty($_POST) && empty($_GET['id'])) :
    unset($_POST['avis_clientsId']);
    extract(array: $_POST);
    try {
        ModeleClasse::add('Avis_clients',$_POST);
    }catch(Exception $e){
        echo $e->getMessage();die();
    }
elseif(isset($_GET['id']) && !empty($_GET['id'])) :
    $opti = explode("-",$_GET['id']);   
    if($opti[0]== "del"){
        try {
            ModeleClasse::delete($opti[1],"Avis_clients");
            header('location:'.LINK.'Note');
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }elseif($opti[0]== "edit" && !empty($_POST)){
        try {
            unset($_POST['avis_clientsId']);
            extract($_POST);
            ModeleClasse::update('Avis_clients',$_POST, $opti[1]);
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }       
endif; 


$Avis_clients = [];
try{
    $hotel = ModeleClasse::getall("Avis_clients");
    foreach ($hotel as $value) {
        $object = [
            "id" => $value["id"],
            "Id_hotel" => $value["Id_hotel"],
            "Utilisateur_id" => $value["Utilisateur_id"],
            "Notes" => $value["Notes"],
            "Commentaire" => $value["Commentaire"],
            "Date" => $value["Date"],
        ];
        array_push($Avis_clients, $object);
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
} 






  
