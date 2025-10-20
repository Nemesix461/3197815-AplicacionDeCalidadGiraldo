<?php
    require_once 'tipodao.php';
    require_once 'tipodto.php';
    require_once 'conexion.php';
        $id = $_POST["id"];
        $tiposDAO = new TiposDAO();
        $resultado = $tiposDAO->eliminar_tipo($id);
        if($resultado === true){
            header("Location: tipopro.php?mensaje=Tipo eliminado exitosamente");
        }else{
            header("Location: tipopro.php?error=" . urlencode($resultado));
        }