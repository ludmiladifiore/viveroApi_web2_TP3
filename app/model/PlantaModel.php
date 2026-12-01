<?php

require_once "app/model/Model.php";

class PlantaModel extends Model
{
    // Todas las consultas traen el nombre de la tienda a la que pertenece la planta.
    const SELECT_CON_TIENDA = "SELECT p.*, t.nombre AS tienda FROM planta p JOIN tienda t ON p.id_tienda = t.id_tienda";

    // $campo y $orden ya llegan validados por el controller (no se pueden usar "?" en ORDER BY).
    function getAll($campo, $orden)
    {
        $sentencia = $this->db->prepare(self::SELECT_CON_TIENDA . " ORDER BY p.$campo $orden");
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_OBJ);
    }

    function getById($id)
    {
        $sentencia = $this->db->prepare(self::SELECT_CON_TIENDA . " WHERE p.id_planta = ?");
        $sentencia->execute([$id]);
        return $sentencia->fetch(PDO::FETCH_OBJ);
    }

    function existeTienda($idTienda)
    {
        $sentencia = $this->db->prepare("SELECT id_tienda FROM tienda WHERE id_tienda = ?");
        $sentencia->execute([$idTienda]);
        return (bool) $sentencia->fetch();
    }

    function agregarPlanta($idTienda, $nombre, $tipo, $descripcion, $precio, $stock, $imagen)
    {
        $sentencia = $this->db->prepare("INSERT INTO planta (id_tienda, nombre, tipo, descripcion, precio, stock, imagen) VALUES (?,?,?,?,?,?,?)");
        $sentencia->execute([$idTienda, $nombre, $tipo, $descripcion, $precio, $stock, $imagen]);
        return $this->db->lastInsertId();
    }

    function editarPlanta($id, $idTienda, $nombre, $tipo, $descripcion, $precio, $stock, $imagen)
    {
        $sentencia = $this->db->prepare("UPDATE planta SET id_tienda = ?, nombre = ?, tipo = ?, descripcion = ?, precio = ?, stock = ?, imagen = ? WHERE id_planta = ?");
        $sentencia->execute([$idTienda, $nombre, $tipo, $descripcion, $precio, $stock, $imagen, $id]);
    }
}
