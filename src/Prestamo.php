<?php

namespace BibliotecaPOO;

use DateTime;

/**
 * Clase Prestamo: Representa un préstamo de libro
 */
class Prestamo extends Entidad {
    private Usuario $usuario;
    private Libro $libro;
    private DateTime $fechaPrestamo;
    private DateTime $fechaDevolucionEsperada;
    private ?DateTime $fechaDevolucionReal;
    private string $estado; // 'activo', 'devuelto', 'atrasado'
    
    public function __construct(Usuario $usuario, Libro $libro, int $diasPrestamo = 14) {
        parent::__construct();
        $this->usuario = $usuario;
        $this->libro = $libro;
        $this->fechaPrestamo = new DateTime();
        $this->fechaDevolucionEsperada = (new DateTime())->modify("+{$diasPrestamo} days");
        $this->fechaDevolucionReal = null;
        $this->estado = 'activo';
    }
    
    public function devolver(): void {
        $this->fechaDevolucionReal = new DateTime();
        $this->estado = 'devuelto';
        $this->libro->devolver();
        $this->usuario->removerPrestamo($this->id);
    }
    
    public function estaAtrasado(): bool {
        if ($this->estado === 'devuelto') {
            return false;
        }
        return new DateTime() > $this->fechaDevolucionEsperada;
    }
    
    public function actualizarEstado(): void {
        if ($this->estado === 'activo' && $this->estaAtrasado()) {
            $this->estado = 'atrasado';
        }
    }
    
    public function getUsuario(): Usuario {
        return $this->usuario;
    }
    
    public function getLibro(): Libro {
        return $this->libro;
    }
    
    public function getEstado(): string {
        return $this->estado;
    }
    
    public function getFechaPrestamo(): DateTime {
        return $this->fechaPrestamo;
    }
    
    public function getFechaDevolucionEsperada(): DateTime {
        return $this->fechaDevolucionEsperada;
    }
    
    public function getInformacion(): string {
        return sprintf(
            "Préstamo #%d | Usuario: %s | Libro: '%s' | Estado: %s | Fecha préstamo: %s | Devolución esperada: %s",
            $this->id,
            $this->usuario->getNombre(),
            $this->libro->getTitulo(),
            $this->estado,
            $this->fechaPrestamo->format('Y-m-d'),
            $this->fechaDevolucionEsperada->format('Y-m-d')
        );
    }
}