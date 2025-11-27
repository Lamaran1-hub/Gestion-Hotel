<?php
    unset($_SESSION["userId"]);
    unset($_SESSION["userNom"]);
    unset($_SESSION["userPrenom"]);
    unset($_SESSION["userRole"]);
    header('location:'.LINK.'login');