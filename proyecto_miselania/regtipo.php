<?php
    require_once 'tipodao.php';
    require_once 'tipodto.php';
    require_once 'conexion.php';
    $productosDTO = new TiposDTO();
    $productosDTO->setNombre($_POST["nombre"]);
    $productosDTO->setDescripcion($_POST["descripcion"]);
    $productosDAO = new TiposDAO();
    $resultado = $productosDAO->registrar($productosDTO);
    if($resultado === true){
        header("Location: tipopro.php?mensaje=Tipo de producto registrado exitosamente");
    }else{
        header("Location: tipopro.php?error=" . urlencode($resultado));
    }