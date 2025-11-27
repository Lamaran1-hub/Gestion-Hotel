<?php

use App\modeles\ModeleClasse;


// if(!empty($_POST) && empty($_GET['id'])) :
//     unset($_POST['chambreId']);
//     extract(array: $_POST);
//     try {
//         ModeleClasse::add('chambre',$_POST);
//     }catch(Exception $e){
//         echo $e->getMessage();die();
//     }
// elseif(isset($_GET['id']) && !empty($_GET['id'])) :
//     $opti = explode("-",$_GET['id']);   
//     if($opti[0]== "del"){
//         try {
//             ModeleClasse::delete($opti[1],"chambre");
//             header('location:'.LINK.'chambre');
//         }catch(Exception $e){
//             echo $e->getMessage();die();
//         }
//     }elseif($opti[0]== "edit" && !empty($_POST)){
//         try {
//             extract($_POST);
//             if(empty($photo_url)){
//                 unset($_POST["photo_url"]);
//             }
//             unset($_POST['chambreId']);
//             ModeleClasse::update('chambre',$_POST, $opti[1]);
//             header('location:'.LINK.'chambre');
//         }catch(Exception $e){
//             echo $e->getMessage();die();
//         }
//     }         
// endif; 


$chambres = [];
$racine = "http://localhost/projet/hotel_admin/";
try{
    $chambre = ModeleClasse::getall("chambre");
    foreach ($chambre as $value) {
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
}catch(Exception $e){
    echo $e->getMessage();die();
} 







  
