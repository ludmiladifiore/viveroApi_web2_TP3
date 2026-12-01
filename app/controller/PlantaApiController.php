<?php

require_once "app/model/PlantaModel.php";
require_once "app/view/JSONView.php";

class PlantaApiController
{
    const CAMPOS_ORDENABLES = ['id_planta', 'nombre', 'tipo', 'precio', 'stock'];
    const ORDENES = ['asc', 'desc'];

    private $model;
    private $view;

    function __construct()
    {
        $this->model = new PlantaModel();
        $this->view = new JSONView();
    }

    // GET /plantas?sort=precio&order=desc
    function getPlantas()
    {
        $campo = $_GET['sort'] ?? 'id_planta';
        $orden = strtolower($_GET['order'] ?? 'asc');

        if (!in_array($campo, self::CAMPOS_ORDENABLES) || !in_array($orden, self::ORDENES)) {
            $this->view->response(["error" => "Parámetros de orden inválidos"], 400);
            return;
        }

        $this->view->response($this->model->getAll($campo, $orden), 200);
    }

    // GET /plantas/:ID
    function getPlanta($params)
    {
        $planta = $this->model->getById($params[':ID']);
        if (!$planta) {
            $this->view->response(["error" => "La planta no existe"], 404);
            return;
        }
        $this->view->response($planta, 200);
    }

    // POST /plantas
    function addPlanta()
    {
        $datos = $this->getDatos();
        if (!$this->datosValidos($datos)) {
            $this->view->response(["error" => "Datos faltantes o inválidos"], 400);
            return;
        }

        $id = $this->model->agregarPlanta(
            $datos->id_tienda,
            $datos->nombre,
            $datos->tipo,
            $datos->descripcion,
            $datos->precio,
            $datos->stock,
            $datos->imagen ?? null
        );
        $this->view->response($this->model->getById($id), 201);
    }

    // PUT /plantas/:ID
    function updatePlanta($params)
    {
        $id = $params[':ID'];
        $planta = $this->model->getById($id);
        if (!$planta) {
            $this->view->response(["error" => "La planta no existe"], 404);
            return;
        }

        $datos = $this->getDatos();
        if (!$this->datosValidos($datos)) {
            $this->view->response(["error" => "Datos faltantes o inválidos"], 400);
            return;
        }

        $this->model->editarPlanta(
            $id,
            $datos->id_tienda,
            $datos->nombre,
            $datos->tipo,
            $datos->descripcion,
            $datos->precio,
            $datos->stock,
            $datos->imagen ?? $planta->imagen
        );
        $this->view->response($this->model->getById($id), 200);
    }

    function rutaNoEncontrada()
    {
        $this->view->response(["error" => "La ruta no existe"], 404);
    }

    // Lee el body de la request (JSON).
    private function getDatos()
    {
        return json_decode(file_get_contents("php://input"));
    }

    private function datosValidos($datos)
    {
        return is_object($datos) &&
            !empty($datos->nombre) && is_string($datos->nombre) &&
            !empty($datos->tipo) && is_string($datos->tipo) &&
            !empty($datos->descripcion) && is_string($datos->descripcion) &&
            isset($datos->precio) && is_numeric($datos->precio) && $datos->precio >= 0 &&
            isset($datos->stock) && is_int($datos->stock) && $datos->stock >= 0 &&
            isset($datos->id_tienda) && is_int($datos->id_tienda) && $this->model->existeTienda($datos->id_tienda);
    }
}
