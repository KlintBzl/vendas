<?php

class Database {
/*
    private $host = "sql100.infinityfree.com";
    private $db   = "if0_41672138_vendasdb";
    private $user = "if0_41672138";
    private $pass = "forever112212";
*/

    private $host = "localhost";
    private $db   = "vendasdb";
    private $user = "root";
    private $pass = "";

    
    private $conn;

    public function getConnection(){

        try {

            // Cria objeto PDO
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db}",
                $this->user,
                $this->pass
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $this->conn;

        } catch(PDOException $e){

            // Captura erro de conexão
            echo "Erro na conexão: " . $e->getMessage();
        }
    }
}