<?php

require_once 'Articulo.php';
require_once 'Crud.php';

// Instanciar el crud 
$crud = new Crud();

// Crear un nuevo articulo 
$prod = new Articulo(1, 'Monitor Sansumg', '2026-07-01', 25, 75); $crud->guardar($prod);

// Mostrar los registros 
echo json_encode($crud->mostrarProductos());

// Modificación del articulo
$prod->descripcion = 'Monitor Dell'; $crud->actualizar($prod);

// Mostrar los registros
echo json_encode($crud->mostrarProductos());

// Eliminar el articulo 
$crud->eliminar(1);

// Mostrar los registros 
echo json_encode($crud->mostrarProductos());