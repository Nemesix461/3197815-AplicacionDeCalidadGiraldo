<?php
    require_once 'conexion.php';
    require_once 'prodto.php';

    class ProductosDAO{
        public function registrar(ProductosDTO $productosdto) {
            $conexion = conexion::getConexion();
            $sql = "INSERT INTO productos (NOMBRE, DESCRIPCION, PRECIO, TIPO_PRODUCTO)
                    VALUES (?, ?, ?, ?);";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $productosdto->getNombre());
                $stmt->bindParam(2, $productosdto->getDescripcion());
                $stmt->bindParam(3, $productosdto->getPrecio());
                $stmt->bindParam(4, $productosdto->getTipoProducto());
                return $stmt->execute();
            } catch (PDOException $e) {
                return "Error al registrar producto: " . $e->getMessage();
            }
        }
        public function obtener_producto($id) {
            $conexion = conexion::getConexion();
            $sql = "SELECT * FROM productos WHERE ID = ?;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $id);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return "Error al obtener producto: " . $e->getMessage();
            }
        }
        public function listar_productos() {
            $conexion = conexion::getConexion();
            $sql = "SELECT * FROM productos;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return "Error al listar productos: " . $e->getMessage();
            }
        }
        public function actualizar_producto(ProductosDTO $productosdto){
            $conexion = conexion::getConexion();
            $id = $productosdto->getId();
            $nombre = $productosdto->getNombre();
            $descripcion = $productosdto->getDescripcion();
            $precio = $productosdto->getPrecio();
            $tipo_producto = $productosdto->getTipoProducto();
            $sql = "UPDATE productos
                    SET NOMBRE = ?, DESCRIPCION = ?, PRECIO = ?, TIPO_PRODUCTO = ?
                    WHERE ID = ?;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $nombre);
                $stmt->bindParam(2, $descripcion);
                $stmt->bindParam(3, $precio);
                $stmt->bindParam(4, $tipo_producto);
                $stmt->bindParam(5, $id);
                return $stmt->execute();
            } catch (PDOException $e) {
                return "Error al actualizar producto: " . $e->getMessage();
            }
        }
        public function eliminar_producto($id){
            $conexion = conexion::getConexion();
            $sql = "DELETE FROM productos WHERE ID = ?;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $id);
                return $stmt->execute();
            } catch (PDOException $e) {
                return "Error al eliminar producto: " . $e->getMessage();
            }
        }
    }