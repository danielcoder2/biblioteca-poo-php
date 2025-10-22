<?php

namespace BibliotecaPOO;

/**
 * Clase Abstracta: Representa una entidad con ID
 * Demuestra: ABSTRACCIÓN
 */
abstract class Entidad {
    protected int $id;
    protected static int $contadorId = 1;
    
    public function __construct() {
        $this->id = self::$contadorId++;
    }
    
    public function getId(): int {
        return $this->id;
    }
}