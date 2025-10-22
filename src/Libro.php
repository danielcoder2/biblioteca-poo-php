<?php

namespace BibliotecaPOO;

/**
 * Clase Libro: Representa un libro de la biblioteca
 * Demuestra: ENCAPSULACIÓN y COMPOSICIÓN
 */
class Libro extends Entidad {
    private string $titulo;
    private Autor $autor;
    private Categoria $categoria;
    private string $isbn;
    private int $anioPublicacion;
    private bool $disponible;
    private int $copiasTotales;
    private int $copiasDisponibles;
    
    public function __construct(
        string $titulo,
        Autor $autor,
        Categoria $categoria,
        string $isbn,
        int $anioPublicacion,
        int $copiasTotales = 1
    ) {
        parent::__construct();
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->isbn = $isbn;
        $this->anioPublicacion = $anioPublicacion;
        $this->copiasTotales = $copiasTotales;
        $this->copiasDisponibles = $copiasTotales;
        $this->disponible = true;
    }
    
    public function prestar(): bool {
        if ($this->copiasDisponibles > 0) {
            $this->copiasDisponibles--;
            if ($this->copiasDisponibles === 0) {
                $this->disponible = false;
            }
            return true;
        }
        return false;
    }
    
    public function devolver(): void {
        if ($this->copiasDisponibles < $this->copiasTotales) {
            $this->copiasDisponibles++;
            $this->disponible = true;
        }
    }
    
    // Getters
    public function getTitulo(): string {
        return $this->titulo;
    }
    
    public function getAutor(): Autor {
        return $this->autor;
    }
    
    public function getCategoria(): Categoria {
        return $this->categoria;
    }
    
    public function getIsbn(): string {
        return $this->isbn;
    }
    
    public function getAnioPublicacion(): int {
        return $this->anioPublicacion;
    }
    
    public function isDisponible(): bool {
        return $this->disponible;
    }
    
    public function getCopiasDisponibles(): int {
        return $this->copiasDisponibles;
    }
    
    public function getCopiasTotales(): int {
        return $this->copiasTotales;
    }
    
    // Setters
    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }
    
    public function setAutor(Autor $autor): void {
        $this->autor = $autor;
    }
    
    public function setCategoria(Categoria $categoria): void {
        $this->categoria = $categoria;
    }
    
    public function setAnioPublicacion(int $anio): void {
        $this->anioPublicacion = $anio;
    }
    
    public function getInformacion(): string {
        return sprintf(
            "ID: %d | '%s' por %s | Categoría: %s | ISBN: %s | Año: %d | Disponibles: %d/%d",
            $this->id,
            $this->titulo,
            $this->autor->getNombreCompleto(),
            $this->categoria->getNombre(),
            $this->isbn,
            $this->anioPublicacion,
            $this->copiasDisponibles,
            $this->copiasTotales
        );
    }
}