<?php
    if( isset($_GET["id"])) {

        $id = $_GET["id"];


         $servername = "localhost";
         $username = "root";
         $password = "";
         $database = "myshop";

         // 1.création de la connexion entre notre php et la base de données Mysql
         $connection = new mysqli($servername, $username, $password, $database);

         $sql = "DELETE FROM clients WHERE id = $id";
         $connection -> query($sql);

    }

    header("location: /SitePhp/index.php");
    exit;
?>