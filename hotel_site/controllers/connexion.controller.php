
<?php

use App\modeles\ModeleClasse;
    if(!empty($_POST)){
        extract($_POST);
        try{
            $user = ModeleClasse::loginUser("utilisateur","email",$email,"motdepasse",$motdepasse);
            if($user){
                $_SESSION["userId"] = $user['id'] ;
                $_SESSION['userPrenom'] = $user['prenom'] ;
                $_SESSION['userNom'] = $user['nom'] ;
                $_SESSION['userRole'] = $user['role'] ;
                $_SESSION['email'] = $user['email'] ;
                if($user['role'] == "admin")
                    header("location:http://localhost/projet/hotel_admin/");  
                else 
                    header("location:".LINK.'home');
                
            }else{
                header("location:".LINK.'connexion');
            }
            
        }catch(Throwable $e){
            echo $e->getMessage();
        }
    }
