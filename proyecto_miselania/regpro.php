<?php
    require_once 'prodao.php';
    require_once 'prodto.php';
    require_once 'conexion.php';
    $productosDTO = new ProductosDTO();
    $productosDTO->setNombre($_POST["nombre"]);
    $productosDTO->setDescripcion($_POST["descripcion"]);
    $productosDTO->setPrecio($_POST["precio"]);
    $productosDTO->setTipoProducto($_POST["tipo_producto"]);
    $productosDAO = new ProductosDAO();
    $resultado = $productosDAO->registrar($productosDTO);
    if($resultado === true){
        header("Location: productos.php?mensaje=Producto registrado exitosamente");
    }else{
        header("Location: productos.php?error=" . urlencode($resultado));
    }