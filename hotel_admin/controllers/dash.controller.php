<?php

use App\modeles\ModeleClasse;
$hotels_count = 0;
$chambres_count = 0;
$clients_count = 0;
$paiements_count = 0;
$reservationss_count = 0;
try{
    if($_SESSION["userRole"] == "admin"){
        $hotels = ModeleClasse::getall("hotels");
        $chambres = ModeleClasse::getall("chambre");
        $clients = ModeleClasse::getall("utilisateur");
        $reservation = ModeleClasse::getall("reservation");
        $paiement = ModeleClasse::getall("paiement");
    
        $hotels_count = count($hotels);
        $chambres_count = count($chambres);
        $clients_count = count($clients);
        $paiement_count = count($paiement);
        $reservation_count = count($reservation);
    }else if($_SESSION["userRole"] == "gestionnaire"){
        $chambres_count = 0;
        $reservation_count = 0;
        $hotels = ModeleClasse::getallByname("gestionnaire_id","hotels",$_SESSION["userId"]);
        $hotels_count = count($hotels);
        $clients = ModeleClasse::getallByname("createdBy","utilisateur",$_SESSION["userId"]);
        $clients_count = count($clients);
        foreach($hotels as $value){
            $chambres = ModeleClasse::getallByname("hotel_id","chambre",$value["id"]);
            $chambres_count += count($chambres);
            $reservation = ModeleClasse::getallByname("hotel_id","reservation",$value["id"]);
            $reservation_count += count($reservation);
            foreach($reservation as $res){
                $paiement = ModeleClasse::getallByname("reservation_id","paiement",$reservation["id"]);
                $paiement_count = count($paiement);
            }
        }
    }
}catch(Exception $e){
    echo $e->getMessage();die();
} 