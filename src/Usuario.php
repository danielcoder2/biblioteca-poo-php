<?php

namespace BibliotecaPOO;

/**
 * Clase Usuario: Representa un usuario de la biblioteca
 */
class Usuario extends Entidad {
    private string $nombre;
    private string $email;
    private string $telefono;
    private array $prestamosActivos;
    private const MAX_PRESTAMOS = 3;
    
    public function __construct(string $nombre, string $email, string $telefono = '') {
        parent::__construct();
        $this->nombre = $nombre;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->prestamosActivos = [];
    }
    
    public function puedePrestar(): bool {
        return count($this->prestamosActivos) < self::MAX_PRESTAMOS;
    }
    
    public function agregarPrestamo(Prestamo $prestamo): void {
        $this->prestamosActivos[] = $prestamo;
    }
    
    public function removerPrestamo(int $prestamoId): void {
        $this->prestamosActivos = array_filter(
            $this->prestamosActivos,
            fn($p) => $p->getId() !== $prestamoId
        );
    }
    
    public function getNombre(): string {
        return $this->nombre;
    }
    
    public function getEmail(): string {
        return $this->email;
    }
    
    public function getTelefono(): string {
        return $this->telefono;
    }
    
    public function getPrestamosActivos(): array {
        return $this->prestamosActivos;
    }
    
    public function getCantidadPrestamos(): int {
        return count($this->prestamosActivos);
    }
}
