<?php

class MatiereModel {

        public function getAllmatiere():array{

            $pdo = connexionDB();

            $sql = "SELECT nom_matiere , id
                FROM  matiere;
            ";
            
        $result = query( $pdo, $sql,false);

            $pdo = null;

            return $result;
        }

}