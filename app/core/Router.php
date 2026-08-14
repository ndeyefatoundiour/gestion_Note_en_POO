<?php

class Router {

    public array $routes = [];

    public function __construct() {
        $this->routes = [
            '/' => [
                'controller' => 'AuthController',
                'action' => 'login'
            ],
            '/login' => [
                'controller' => 'AuthController',
                'action' => 'login'
            ],
            '/valider/Filter' => [
                'controller' => 'NoteController',
                'action' => 'validerFilter'
            ],
            '/enregistre/Notes'=> [
                'controller' => 'NoteController',
                'action' => 'enregistreNotes'
            ],
            '/logout'=> [
                'controller' => 'AuthController',
                'action' => 'logout'
            ]
        ];
    }


    public function uri () {
        
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $controller = $routes[$uri]['controller'];

        $action = $routes[$uri]['action'];

        if (file_exists( dirname(__DIR__). "/controller/$controller.php")) {

        require_once dirname(__DIR__). "/controller/$controller.php" ;

            if (function_exists($action)) {

                $action();
            }
            
        } else {

            http_response_code(404);
            echo "Not found";
        }

    }

}