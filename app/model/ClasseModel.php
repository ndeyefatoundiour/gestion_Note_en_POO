<?php

class ClasseModel {

    public function getAllClasse():array{

        $pdo = connexionDB();

        $sql = "SELECT nom_classe , id
            FROM  classe;; 

        ";
        
    $result = query( $pdo, $sql,false);

        $pdo = null;

        // var_dump($result);
        // die;

        return $result;
    }

}

