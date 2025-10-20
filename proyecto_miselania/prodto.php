<?php
    class ProductosDTO{
        private $id;
        private $nombre;
        private $precio;
        private $descripcion;
        private $tipo_producto;

        public function getId(){
            return $this->id;
        }
        public function setId($id){
            $this->id = $id;
        }
        public function getNombre(){
            return $this->nombre;
        }
        public function setNombre($nombre){
            $this->nombre = $nombre;
        }
        public function getPrecio(){
            return $this->precio;
        }
        public function setPrecio($precio){
            $this->precio = $precio;
        }
        public function getDescripcion(){
            return $this->descripcion;
        }
        public function setDescripcion($descripcion){
            $this->descripcion = $descripcion;
        }
        public function getTipoProducto(){
            return $this->tipo_producto;
        }
        public function setTipoProducto($tipo_producto){
            $this->tipo_producto = $tipo_producto;
        }
    }