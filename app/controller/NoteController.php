<?php
require_once dirname (__DIR__)."/model/classeModel.php";
require_once dirname (__DIR__)."/model/matiereModel.php";
require_once dirname (__DIR__)."/model/periodeModel.php";
require_once dirname (__DIR__)."/model/evaluationModel.php";
require_once dirname (__DIR__)."/model/matiereClasseModel.php";

class NoteController{

        public function validerFilter() : void {

            $classes=getAllClasse();
            $matieres=getAllMatiere();
            $periodes=getAllPeriode();


            $evaluations = []; 
            $message_info = null;

            if ($_SERVER["REQUEST_METHOD"] === "POST") {

                $classe_id  = (int)($_POST['classe'] ?? 0);

                $matiere_id = (int)($_POST['matiere'] ?? 0);
                $id_periode = (int)($_POST['periode'] ?? 0);

            

                if ($classe_id === 0 || $matiere_id === 0 || $id_periode === 0) {
                    $message_info = "Erreur de sélection dans les filtres.";

            
                    

                    header("Location: http://localhost:9000/valider/Filter");
                    exit();
            
                } else {

                $matiereClasse = getMatiereClasse($classe_id, $matiere_id);
            
                    if (!$matiereClasse) {
            
                        $message_info = "Cette matière n'est pas enseignée dans cette classe.";

                    } else {

                        $id_matiere_classe = $matiereClasse[0]['id'];
                
                        $evaluations = getNotesTableau($classe_id, $id_matiere_classe, $id_periode);

                    require_once dirname(__DIR__)."/view/saisie-des-notes.html.php";

                    }
                }
            }

    require_once dirname(__DIR__)."/view/saisie-des-notes.html.php";

}


        public function enregistreNotes() : void {


        }

}