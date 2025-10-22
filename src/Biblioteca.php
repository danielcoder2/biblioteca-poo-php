<?php

namespace BibliotecaPOO;

/**
 * Clase Biblioteca: Gestor principal del sistema
 * Demuestra: RESPONSABILIDAD ÚNICA y aplicación de todos los pilares de POO
 */
class Biblioteca implements IBuscable {
    private array $libros;
    private array $autores;
    private array $categorias;
    private array $usuarios;
    private array $prestamos;
    private string $nombre;
    
    public function __construct(string $nombre) {
        $this->nombre = $nombre;
        $this->libros = [];
        $this->autores = [];
        $this->categorias = [];
        $this->usuarios = [];
        $this->prestamos = [];
    }
    
    // Gestión de Autores
    public function agregarAutor(Autor $autor): void {
        $this->autores[$autor->getId()] = $autor;
    }
    
    public function obtenerAutor(int $id): ?Autor {
        return $this->autores[$id] ?? null;
    }
    
    // Gestión de Categorías
    public function agregarCategoria(Categoria $categoria): void {
        $this->categorias[$categoria->getId()] = $categoria;
    }
    
    public function obtenerCategoria(int $id): ?Categoria {
        return $this->categorias[$id] ?? null;
    }
    
    // Gestión de Usuarios
    public function registrarUsuario(Usuario $usuario): void {
        $this->usuarios[$usuario->getId()] = $usuario;
    }
    
    public function obtenerUsuario(int $id): ?Usuario {
        return $this->usuarios[$id] ?? null;
    }
    
    // Gestión de Libros
    public function agregarLibro(Libro $libro): void {
        $this->libros[$libro->getId()] = $libro;
    }
    
    public function obtenerLibro(int $id): ?Libro {
        return $this->libros[$id] ?? null;
    }
    
    public function editarLibro(int $id, array $datos): bool {
        $libro = $this->obtenerLibro($id);
        if (!$libro) {
            return false;
        }
        
        if (isset($datos['titulo'])) {
            $libro->setTitulo($datos['titulo']);
        }
        if (isset($datos['autor']) && $datos['autor'] instanceof Autor) {
            $libro->setAutor($datos['autor']);
        }
        if (isset($datos['categoria']) && $datos['categoria'] instanceof Categoria) {
            $libro->setCategoria($datos['categoria']);
        }
        if (isset($datos['anioPublicacion'])) {
            $libro->setAnioPublicacion($datos['anioPublicacion']);
        }
        
        return true;
    }
    
    public function eliminarLibro(int $id): bool {
        if (!isset($this->libros[$id])) {
            return false;
        }
        
        // Verificar que no tenga préstamos activos
        foreach ($this->prestamos as $prestamo) {
            if ($prestamo->getLibro()->getId() === $id && $prestamo->getEstado() === 'activo') {
                return false;
            }
        }
        
        unset($this->libros[$id]);
        return true;
    }
    
    public function listarLibros(): array {
        return $this->libros;
    }
    
    // Implementación de IBuscable
    public function buscarPorTitulo(string $titulo): array {
        $titulo = strtolower($titulo);
        return array_filter($this->libros, function($libro) use ($titulo) {
            return stripos(strtolower($libro->getTitulo()), $titulo) !== false;
        });
    }
    
    public function buscarPorAutor(string $autor): array {
        $autor = strtolower($autor);
        return array_filter($this->libros, function($libro) use ($autor) {
            $nombreCompleto = strtolower($libro->getAutor()->getNombreCompleto());
            return stripos($nombreCompleto, $autor) !== false;
        });
    }
    
    public function buscarPorCategoria(string $categoria): array {
        $categoria = strtolower($categoria);
        return array_filter($this->libros, function($libro) use ($categoria) {
            return stripos(strtolower($libro->getCategoria()->getNombre()), $categoria) !== false;
        });
    }
    
    // Gestión de Préstamos
    public function realizarPrestamo(int $usuarioId, int $libroId): ?Prestamo {
        $usuario = $this->obtenerUsuario($usuarioId);
        $libro = $this->obtenerLibro($libroId);
        
        if (!$usuario || !$libro) {
            echo "Error: Usuario o libro no encontrado.\n";
            return null;
        }
        
        if (!$usuario->puedePrestar()) {
            echo "Error: El usuario ha alcanzado el límite de préstamos.\n";
            return null;
        }
        
        if (!$libro->isDisponible()) {
            echo "Error: El libro no está disponible.\n";
            return null;
        }
        
        if ($libro->prestar()) {
            $prestamo = new Prestamo($usuario, $libro);
            $usuario->agregarPrestamo($prestamo);
            $this->prestamos[$prestamo->getId()] = $prestamo;
            return $prestamo;
        }
        
        return null;
    }
    
    public function devolverLibro(int $prestamoId): bool {
        $prestamo = $this->prestamos[$prestamoId] ?? null;
        
        if (!$prestamo || $prestamo->getEstado() === 'devuelto') {
            return false;
        }
        
        $prestamo->devolver();
        return true;
    }
    
    public function listarPrestamosActivos(): array {
        return array_filter($this->prestamos, fn($p) => $p->getEstado() === 'activo');
    }
    
    public function actualizarEstadoPrestamos(): void {
        foreach ($this->prestamos as $prestamo) {
            $prestamo->actualizarEstado();
        }
    }
    
    public function getNombre(): string {
        return $this->nombre;
    }
}
