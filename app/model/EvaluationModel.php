<?php

class EvaluationModel{

       public function getNotesTableau(int $id_classe, int $id_matiere_classe, int $id_periode): array {

            $db = connexionDB(); 

            $sql = "SELECT e.id AS eleve_id, i.id AS id_inscription,e.prenom, e.nom, e.matricule, 

                        COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0.00) AS devoir1,
                        COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0.00) AS devoir2,
                        COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0.00) AS composition,
                        ROUND(
                            ((COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0.00) + 
                            COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0.00)) / 2 + 
                            COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0.00)) / 2, 2
                        ) AS moyenne,
                        CASE 
                            WHEN ((COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0.00) + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0.00)) / 2 + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0.00)) / 2 >= 16 THEN 'Très bien'
                            WHEN ((COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0.00) + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0.00)) / 2 + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0.00)) / 2 >= 14 THEN 'Bien'
                            WHEN ((COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0.00) + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0.00)) / 2 + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0.00)) / 2 >= 12 THEN 'Assez bien'
                            WHEN ((COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0.00) + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0.00)) / 2 + COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0.00)) / 2 >= 10 THEN 'Passable'
                            ELSE 'Insuffisant'
                        END AS appreciation
                    FROM inscription i
                    INNER JOIN eleve e ON i.id_eleve = e.id
                    LEFT JOIN Evaluation ev ON ev.id_inscription = i.id 
                        AND ev.id_matiere_classe = :id_mat_cl 
                        AND ev.id_periode = :id_per
                    WHERE i.id_classe = :id_classe
                    GROUP BY e.id, i.id, e.prenom, e.nom, e.matricule
                    ORDER BY e.nom, e.prenom";

            $stmt = $db->prepare($sql);

            $stmt->execute([
                ':id_mat_cl' => $id_matiere_classe,
                ':id_per'    => $id_periode,
                ':id_classe' => $id_classe
            ]);

            return $stmt->fetchAll();
        }

       public function getMoyenneBy()  {
            
        }

}