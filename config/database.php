<?php
declare(strict_types=1);
class Database{
    public function connecter():PDO{
        $host = '127.0.0.1';
        $port =3307;
        $dbname = 'veillehub';
        $username = 'root';
        $password ='root';

        try {
            return $pdo =new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $username,$password
                );
                $pdo->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );
        }catch(PDOException $e){
            return die("Erreur de connexion : ".$e->getMessage());
        }
    }
}
$pdo =(new Database()) -> connecter();
?>