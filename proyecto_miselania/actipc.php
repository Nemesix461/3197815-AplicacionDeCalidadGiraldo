<?php
    require_once 'tipoDAO.php';
    require_once 'tipoDTO.php';
    require_once 'conexion.php';
$tiposDTO = new TiposDTO();
        $tiposDTO->setId($_POST["id"]);
        $tiposDTO->setNombre($_POST["nombre"]);
        $tiposDTO->setDescripcion($_POST["descripcion"]);

        $tiposDAO = new TiposDAO();
        $resultado = $tiposDAO->actualizar($tiposDTO);
        if($resultado === true){
            header("Location: tipopro.php?mensaje=Tipo actualizado exitosamente");
        }else{
            header("Location: tipopro.php?error=" . urlencode($resultado));
        }