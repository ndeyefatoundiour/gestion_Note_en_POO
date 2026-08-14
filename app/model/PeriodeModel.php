<?php

class PeriodeModel {

        public function getAllPeriode():array{

            $pdo = connexionDB();

            $sql = "SELECT nom_periode , id
                FROM  periode; 

            ";
            
        $result = query( $pdo, $sql,false);

            $pdo = null;

            return $result;
        }

}