<?php

class UtilisateurModel {

        public function getUser(string $email) :array {

            $pdo = connexionDB();

            $sql = "SELECT u.* , r.*
                    FROM utilisateur u 
                    INNER JOIN role r 
                    ON u.id_role=r.id             
                ";
            
            $results = query($pdo, $sql, false) ;

            foreach ($results as  $result) {
                if($result['email'] === $email){
                    $pdo=null;
                    return $results;
                }
            }
            $results = [];

            return $result;
        }

}