<?php

use App\modeles\ModeleClasse;


if(!empty($_POST) && empty($_GET['id'])) :
    unset($_POST['utilisateurId']);
    $_POST['createdBy'] = $_SESSION["userId"];
    extract(array: $_POST);
    try {
        ModeleClasse::add('utilisateur',$_POST);
    }catch(Exception $e){
        echo $e->getMessage();die();
    }
elseif(isset($_GET['id']) && !empty($_GET['id'])) :
    $opti = explode("-",$_GET['id']);   
    if($opti[0]== "del"){
        try {
            ModeleClasse::delete($opti[1],"utilisateur");
            header('location:'.LINK.'utilisateur');
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }
    elseif($opti[0]== "edit" && !empty($_POST)){
        try {
            unset($_POST['utilisateurId']);
            extract($_POST);
            ModeleClasse::update('utilisateur',$_POST, $opti[1]);
            header('location:'.LINK.'utilisateur');
        }catch(Exception $e){
            echo $e->getMessage();die();
        }
    }    
endif; 


$utilisateurs = [];
try{
    $utilisateur = ModeleClasse::getall("utilisateur");
   if($_SESSION["userRole"] == "admin") {
        foreach ($utilisateur as $value) {
            $object = [
                "id" => $value["id"],
                "nom" => $value["nom"],
                "prenom" => $value["prenom"],
                "email" => $value["email"],
                "telephone" => $value["telephone"],
                "motdepasse" => $value["motdepasse"],
                "role"=> $value["role"],
            ];
            array_push($utilisateurs, $object);
        }    
    }elseif($_SESSION["userRole"] == "gestionnaire"){
        foreach ($utilisateur as $value) {
            if($value["createdBy"] == $_SESSION["userId"]){
                $object = [
                    "id" => $value["id"],
                    "nom" => $value["nom"],
                    "prenom" => $value["prenom"],
                    "email" => $value["email"],
                    "telephone" => $value["telephone"],
                    "motdepasse" => $value["motdepasse"],
                    "role"=> $value["role"],
                ];
                array_push($utilisateurs, $object);
            }    
        } 
    }
}catch(Exception $e){
    echo $e->getMessage();die();
} 







  
