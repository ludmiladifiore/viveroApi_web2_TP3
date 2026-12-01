# API REST - Vivero
TPE - Parte 3

Integrantes: Di Fiore Ludmila (ludmila_difiore@hotmail.com).

API pública que devuelve las plantas de un vivero (con el nombre de la tienda donde se consiguen), para que otros sistemas puedan consultarlas y cargarlas. Comparte la base de datos `vivero` con el sitio web de la entrega anterior.

## Cómo levantarla

1. Copiar el proyecto en `C:\xampp\htdocs\vivero-api`.
2. Iniciar **Apache** y **MySQL** desde XAMPP.
3. Probar `http://localhost/vivero-api/api/plantas` (en Postman o el navegador).

La base `vivero` se crea y carga sola la primera vez (usa `db/vivero.sql`). Si la conexión es distinta (por defecto `root` sin contraseña), editar `config.php`.

URL base de los ejemplos: `http://localhost/vivero-api/api`

## Cómo probar

### Con Bruno (colección incluida)

1. En Bruno: *Open Collection* y elegir la carpeta `bruno/` de este repo.
2. Elegir el entorno **local** (arriba a la derecha).
3. Ejecutar los requests en orden, o *Run* sobre la colección. Cada uno tiene un assert con el código esperado.

| Request | Prueba | Código |
|---------|--------|--------|
| 01 Listar plantas | Colección completa | 200 |
| 02 / 03 Listar ordenado | Orden por un campo, asc y desc | 200 |
| 04 Listar con orden inválido | Parámetro de orden inválido | 400 |
| 05 Obtener planta por id | Una entidad por ID | 200 |
| 06 Obtener planta inexistente | ID que no existe | 404 |
| 07 Crear planta | POST válido (guarda el id creado) | 201 |
| 08 Crear planta con datos inválidos | POST con datos faltantes | 400 |
| 09 Modificar planta | PUT sobre la planta creada en el 07 | 200 |
| 10 Modificar planta inexistente | PUT a un ID que no existe | 404 |
| 11 Modificar planta con datos inválidos | PUT con datos inválidos | 400 |

El 09 y el 11 usan el id creado en el 07, así que hay que correr el 07 antes. Cada ejecución del 07 crea una planta nueva.


## Endpoints

| Método | URL | Descripción |
|--------|-----|-------------|
| GET | `/plantas` | Lista todas las plantas (se puede ordenar) |
| GET | `/plantas/:id` | Devuelve una planta |
| POST | `/plantas` | Agrega una planta |
| PUT | `/plantas/:id` | Modifica una planta |

### GET /plantas

Parámetros opcionales:

| Parámetro | Valores | Por defecto |
|-----------|---------|-------------|
| `sort` | `id_planta`, `nombre`, `tipo`, `precio`, `stock` | `id_planta` |
| `order` | `asc`, `desc` | `asc` |

Ejemplo: `GET /plantas?sort=precio&order=desc`

Respuesta `200`:
```json
[
  {
    "id_planta": 16,
    "id_tienda": 3,
    "nombre": "Lavanda",
    "tipo": "exterior",
    "descripcion": "Es la planta ideal para quienes buscan un oasis de calma...",
    "precio": "30000.00",
    "stock": 1,
    "imagen": null,
    "tienda": "Domingo"
  }
]
```
Si `sort` u `order` no son válidos: `400`.

### GET /plantas/:id

Ejemplo: `GET /plantas/6`

Respuesta `200`: una planta, con el mismo formato de arriba.
Si no existe: `404`.

### POST /plantas

Body (JSON, `Content-Type: application/json`):
```json
{
  "nombre": "Potus",
  "tipo": "interior",
  "descripcion": "Fácil de cuidar",
  "id_tienda": 2,
  "precio": 5000,
  "stock": 3,
  "imagen": "https://ejemplo.com/potus.png"
}
```
`imagen` es opcional. El resto es obligatorio: `precio` es un número mayor o igual a 0, `stock` y `id_tienda` son enteros, y la tienda tiene que existir.

Respuesta `201`: la planta creada (con su `id_planta`).
Si faltan datos o son inválidos: `400`.

### PUT /plantas/:id

Ejemplo: `PUT /plantas/6`, con el mismo body que el POST (completo).

Respuesta `200`: la planta modificada. Si no se manda `imagen`, se conserva la anterior.
Si la planta no existe: `404`. Si los datos son inválidos: `400`.

## Códigos de respuesta

| Código | Cuándo |
|--------|--------|
| 200 | GET o PUT correcto |
| 201 | POST correcto |
| 400 | Datos faltantes o inválidos, `sort`/`order` inválido |
| 404 | La planta o la ruta no existe |

Los errores se devuelven así:
```json
{ "error": "La planta no existe" }
```
