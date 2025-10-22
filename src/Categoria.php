<?php

namespace BibliotecaPOO;

/**
 * Clase Categoría: Representa una categoría de libros
 */
class Categoria extends Entidad {
    private string $nombre;
    private string $descripcion;
    
    public function __construct(string $nombre, string $descripcion = '') {
        parent::__construct();
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }
    
    public function getNombre(): string {
        return $this->nombre;
    }
    
    public function getDescripcion(): string {
        return $this->descripcion;
    }
    
    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }
    
    public function setDescripcion(string $descripcion): void {
        $this->descripcion = $descripcion;
    }
}