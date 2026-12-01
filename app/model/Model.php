<?php

require_once "config.php";

class Model
{
    protected $db;

    public function __construct()
    {
        $this->db = $this->conectar();
        $this->deploy();
    }

    // Se conecta al servidor, crea la base si no existe y se queda conectado a ella.
    private function conectar()
    {
        try {
            $servidor = new PDO("mysql:host=" . MYSQL_HOST . ";charset=utf8", MYSQL_USER, MYSQL_PASS);
            $servidor->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $servidor->exec("CREATE DATABASE IF NOT EXISTS `" . MYSQL_DB . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

            $db = new PDO("mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DB . ";charset=utf8", MYSQL_USER, MYSQL_PASS);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error al conectar a la base de datos: " . $e->getMessage());
        }
        return $db;
    }

    // Si la base esta vacia, crea las tablas y carga los datos iniciales.
    private function deploy()
    {
        $tablas = $this->db->query("SHOW TABLES")->fetchAll();
        if (count($tablas) == 0) {
            $sql = file_get_contents(__DIR__ . "/../../db/vivero.sql");
            $this->db->exec($sql);
        }
    }
}
