<?php

namespace BibliotecaPOO;

/**
 * Clase Autor: Representa un autor de libros
 * Demuestra: ENCAPSULACIÓN (propiedades privadas con getters/setters)
 */
class Autor extends Entidad {
    private string $nombre;
    private string $apellido;
    private string $nacionalidad;
    
    public function __construct(string $nombre, string $apellido, string $nacionalidad = '') {
        parent::__construct();
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->nacionalidad = $nacionalidad;
    }
    
    public function getNombreCompleto(): string {
        return "{$this->nombre} {$this->apellido}";
    }
    
    public function getNombre(): string {
        return $this->nombre;
    }
    
    public function getApellido(): string {
        return $this->apellido;
    }
    
    public function getNacionalidad(): string {
        return $this->nacionalidad;
    }
    
    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }
    
    public function setApellido(string $apellido): void {
        $this->apellido = $apellido;
    }
    
    public function setNacionalidad(string $nacionalidad): void {
        $this->nacionalidad = $nacionalidad;
    }
}