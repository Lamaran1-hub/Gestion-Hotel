<?php

use App\modeles\ModeleClasse;
    $hotels = [];
    $racine = "http://localhost/projet/hotel_admin/";
    try{
        $hotel = ModeleClasse::getall("hotels");
        foreach ($hotel as $value) {
            $object = [
                "id" => $value["id"],
                "nomHotel" => $value["nomHotel"],
                "adresseHotel" => $value["adresseHotel"],
                "emailHotel" => $value["emailHotel"],
                "descriptionHotel" => $value["descriptionHotel"],
                "photoHotel" => $value["photoHotel"],
            ];
            array_push($hotels, $object);
        }    
    }catch(Exception $e){
        echo $e->getMessage();die();
    } 
