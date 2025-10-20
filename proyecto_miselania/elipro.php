<?php
    require_once 'prodao.php';
    require_once 'prodto.php';
    require_once 'conexion.php';

        $id = $_POST["id"];
        $productosDAO = new ProductosDAO();
        $resultado = $productosDAO->eliminar_producto($id);
        if($resultado === true){
                header("Location: productos.php?mensaje=Producto eliminado exitosamente");
            }else{
                header("Location: productos.php?error=" . urlencode($resultado));
            }
        
    
