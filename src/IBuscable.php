<?php

namespace BibliotecaPOO;

/**
 * Interfaz para operaciones de búsqueda
 * Demuestra: POLIMORFISMO mediante interfaces
 */
interface IBuscable {
    public function buscarPorTitulo(string $titulo): array;
    public function buscarPorAutor(string $autor): array;
    public function buscarPorCategoria(string $categoria): array;
}