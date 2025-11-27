<?php

use App\modeles\ModeleClasse;


if(!empty($_POST) && empty($_GET['id'])) {
    extract($_POST);
    // deb($_POST);
    try {  
        $user = ModeleClasse::loginUser("utilisateur","telephone",$telephone,"motdepasse",$motdepasse);
        if($user) {
            if($user["role"] != "client"){
                $_SESSION["userId"] = $user['id'] ;
                $_SESSION['userPrenom'] = $user['prenom'] ;
                $_SESSION['userNom'] = $user['nom'] ;
                $_SESSION['userRole'] = $user['role'] ;
                header('location:'.LINK.'dash');
            }else{
                header('location:'.LINK.'login');
            }    
        } else {   
            header('location:'.LINK.'login');
        }    
    } catch (Exception $e) { 
        echo $e->getMessage();die();
    }
} 