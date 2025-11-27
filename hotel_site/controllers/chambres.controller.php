<?php

use App\modeles\ModeleClasse;

if(!empty($_GET["id"]) ){
    $chambres = [];
    $racine = "http://localhost/projet/hotel_admin/";
    try{
        $chambre = ModeleClasse::getall("chambre");
        foreach ($chambre as $value) {
            if($_GET['id']== $value["hotel_id"]){
                try{
                    $hotel1 = ModeleClasse::getone($value["hotel_id"],"hotels");
                }catch(Exception $e){
                    echo $e->getMessage();die();
                }
                $object = [
                    "id" => $value["id"],
                    "hotel_name" => $hotel1["nomHotel"],
                    "prix_par_nuit" => $value["prix_par_nuit"],
                    "capacite" => $value["capacite"],
                    "etat" => $value["etat"],
                    "description" => $value["description"],
                    "photo" => $value["photo_url"],
                ];
                array_push($chambres, $object);
            }    
        }    
    }catch(Exception $e){
        echo $e->getMessage();die();
    } 
}