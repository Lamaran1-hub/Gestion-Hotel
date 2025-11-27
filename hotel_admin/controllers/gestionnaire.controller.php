<?php

use App\modeles\ModeleClasse;


if(!empty($_POST) && empty($_GET['id'])) :
    extract(array: $_POST);
    try {
        ModeleClasse::add('gestionnaire',$_POST);
    }catch(Exception $e){
        echo $e->getMessage();die();
    }
elseif(isset($_GET['id']) && !empty($_GET['id'])) :
    $opti = explode("-",$_GET['id']);   
    if($opti[0]== "del"){
        try {
            ModeleClasse::delete($opti[1],"gestionnaire");
            header('location:'.LINK.'Gestionnaire');
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }elseif($opti[0]== "edit" && !empty($_POST)){
        try {
            extract($_POST);
            ModeleClasse::update('gestionnaire',$_POST, $opti[1]);
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }       
endif; 


$gestionnaires = [];
try{
    $hotel = ModeleClasse::getall("gestionnaire");
    foreach ($hotels as $value) {
        $object = [
            "id" => $value["id"],
            "nomHotel" => $value["nomHotel"],
            "adresseHotel" => $value["adresseHotel"],
            "emailHotel" => $value["emailHotel"],
            "descriptionHotel" => $value["descriptionHotel"],
        ];
        array_push($gestionnaire, $object);
    }    
}catch(Exception $e){
    echo $e->getMessage();die();
} 






  
