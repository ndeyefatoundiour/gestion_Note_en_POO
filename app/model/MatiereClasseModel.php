<?php

class MatiereClasseModel{

    public function getMatiereClasse(int $id_classe, int $id_matiere) {

        $pdo = connexionDB();

        $sql = "SELECT id 
                FROM matiereClasse 
                WHERE id_classe = :id_classe 
                AND id_matiere = :id_matiere;
            ";

        $result = executeQuery($pdo,$sql, [
            ':id_classe'  => $id_classe,
            ':id_matiere' => $id_matiere
        ], false);

        $pdo=null;
    
        return $result;
    }

}
