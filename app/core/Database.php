<?php

class Database {

        public function connexionDB():PDO{

            try {
                $pdo = new PDO(
                    "pgsql:host=localhost;dbname=gestionecole;port=5432",
                    "postgres",
                    "ndiour"
                );

                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
                $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                return $pdo;

            } catch ( Exception $ex) {
                die('Erreur:'.$ex->getMessage());
            }
        }

        public function deconnecteDB():PDO{

            static $pdo = null;

            if($pdo == null){

            $pdo = new PDO(
                    "pgsql:host=localhost;dbname=gestionecole;port=5432",
                    "postgres",
                    "ndiour"
                );

                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
                $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            
            }
            return $pdo;
        }

        public function query(PDO $pdo,string $sql, bool $single = true):array{
            
            $query = $pdo->query($sql);
            return $single ? $query->fetch():$query->fetchAll();
        }

        public function prepare(PDO $pdo,string $sql, array $datas) {
            $prepare = $pdo->prepare($sql);
            $prepare->execute($datas);

            return $prepare;
        }

        public function executeQuery(PDO $pdo,string $sql, array $datas, bool $single = true) : array {

        $statement = prepare($pdo, $sql,  $datas);
        
            return $single ? $statement->fetch():$statement->fetchAll();
        }

        public function executeUpdate(PDO $pdo, string $sql, array $datas) : int {

            $statement=prepare($pdo, $sql,  $datas);
            
            return (str_starts_with(strtoupper($sql), 'INSERT'))  ? $pdo->lastInsertId() : $prepare->rowCount();
        }

}