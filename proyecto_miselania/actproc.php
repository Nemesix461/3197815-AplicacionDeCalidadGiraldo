<?php
    require_once 'prodao.php';
    require_once 'prodto.php';
    require_once 'conexion.php';
    $productosDTO = new ProductosDTO();
    $productosDTO->setId($_POST["id"]);
    $productosDTO->setNombre($_POST["nombre"]);
    $productosDTO->setDescripcion($_POST["descripcion"]);
    $productosDTO->setPrecio($_POST["precio"]);
    $productosDTO->setTipoProducto($_POST["tipo_producto"]);
    $productosDAO = new productosdao();
    $resultado = $productosDAO->actualizar_producto($productosDTO);
    if($resultado === true){
        header("Location: productos.php?mensaje=Producto actualizado exitosamente");
    }else{
        header("Location: productos.php?error=" . urlencode($resultado));
    }