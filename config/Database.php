<?php 
declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database{
    private static ?PDO $conexao = null;
    private const HOST = '192.168.10.21';
    private const DB_NAME = 'logitech_db';
    private const USER = 'logitech';
    private const PASS = 'logitech';

    private function __construct() {}

    public static function getConexao() : PDO{
        if(self::$conexao === null){
            $dsn = sprintf(
                'pgsql:host=%s;dbname=%s',self::HOST, self::DB_NAME
            );
            $opcoes = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            try{
                self::$conexao = new PDO($dsn,self::USER, self::PASS, $opcoes);
            }catch(PDOException $e){
                die("Erro critico de conexão com o banco de dados" . $e->getMessage());
            }
        }
        return self::$conexao;
    }
}



?>