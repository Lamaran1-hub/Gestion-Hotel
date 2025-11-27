<?php

use App\modeles\ModeleClasse;
    if(!empty($_GET["id"]) && !empty($_POST)){
        $id = $_GET["id"];
        $_Tab = array();
        $_Tab["etat"] = "occupé";
        $_POST['clients_id'] = $_SESSION["userId"];
        $_POST["chambre_id"] = $id;
        extract($_POST);
        try{
            ModeleClasse::update("chambre",$_Tab,$id);
            ModeleClasse::add("reservation",$_POST);
            header("location:".LINK.'room');
        }catch(Throwable $e){
            echo $e->getMessage();
        }
        
    }