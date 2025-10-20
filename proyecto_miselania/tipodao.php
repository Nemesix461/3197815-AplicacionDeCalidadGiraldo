<?php
    require_once 'conexion.php';
    require_once 'tipodto.php';

    class TiposDAO{
        public function registrar(TiposDTO $tipo){
            $conexion = conexion::getConexion();
            $sql = "INSERT INTO tipo_producto (NOMBRE, DESCRIPCION)
                    VALUES (?, ?);";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $tipo->getNombre());
                $stmt->bindParam(2, $tipo->getDescripcion());
                return $stmt->execute();
            } catch (PDOException $e) {
                return "Error al registrar tipo de producto: " . $e->getMessage();
            }
        }
        public function obtener_tipo($id) {
            $conexion = conexion::getConexion();
            $sql = "SELECT * FROM tipo_producto WHERE ID = ?;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $id);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return "Error al obtener producto: " . $e->getMessage();
            }
        }
        public function listar() {
            $conexion = conexion::getConexion();
            $sql = "SELECT * FROM tipo_producto;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return "Error al listar tipos de productos: " . $e->getMessage();
            }
        }
        public function actualizar(tiposdto $tipo){
            $conexion = conexion::getConexion();
            $id = $tipo->getId();
            $nombre = $tipo->getNombre();
            $descripcion = $tipo->getDescripcion();
            $sql = "UPDATE tipo_producto
                    SET NOMBRE = ?, DESCRIPCION = ?
                    WHERE ID = ?;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $nombre);
                $stmt->bindParam(2, $descripcion);
                $stmt->bindParam(3, $id);
                return $stmt->execute();
            } catch (PDOException $e) {
                return "Error al actualizar tipo: " . $e->getMessage();
            }
        }
        public function eliminar_tipo($id){
            $conexion = conexion::getConexion();
            $sql = "DELETE FROM tipo_producto WHERE ID = ?;";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bindParam(1, $id);
                return $stmt->execute();
            } catch (PDOException $e) {
                return "Error al eliminar producto: " . $e->getMessage();
            }
            
        }
    }