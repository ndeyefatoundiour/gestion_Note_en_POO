<?php

require_once dirname (__DIR__)."/model/utilisateurModel.php";

class AuthController{

       public function login() : void {
            
            if($_SERVER['REQUEST_METHOD']==='POST'){
            
            $email=$_POST['email'];  
            $password=$_POST['password'];
                $result=getUser($email);

                if(!empty($result) && $result[0]['motdepass']==$password){

                        set_session( 'userConnexion',  $result);

        

                        header("Location: http://localhost:9000/valider/Filter");

                        exit();

                } else {
                    header("Location: http://localhost:9000/");
                    exit();
                }

            }

            require_once dirname(__DIR__)."/view/diangecole-connexion.html.php";
        }


        public function lagout() : void {
            unset_session( 'userConnexion');
            header("Location: http://localhost:9000/");
            exit();
        }

}