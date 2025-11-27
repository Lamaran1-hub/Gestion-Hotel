<?php

use App\modeles\ModeleClasse;

if(!empty($_GET["id"])){
    $hotel_detail = "";
    try{
        $hotel = ModeleClasse::getone( $_GET["id"],"hotels");
        $object = [
            "id" => $hotel["id"],
            "nomHotel" => $hotel["nomHotel"],
            "adresseHotel" => $hotel["adresseHotel"],
            "emailHotel" => $hotel["emailHotel"],
            "descriptionHotel" => $hotel["descriptionHotel"],
            "photoHotel" => $hotel["photoHotel"],
        ];
        $hotel_detail = $object;
    }catch(Exception $e){
        echo $e->getMessage();die();
    } 
}
