<?php

use App\modeles\ModeleClasse;
    if(!empty($_POST)){
        extract($_POST);
        try{
            $ajout = ModeleClasse::add("utilisateur",$_POST);
            header("location:".LINK.'connexion');
        }catch(Throwable $e){
            echo $e->getMessage();
        }
        echo "Votre compte a été créé avec succès ";
    }