<?php

require_once 'src/Entidad.php';
require_once 'src/Autor.php';
require_once 'src/Categoria.php';
require_once 'src/Libro.php';
require_once 'src/Usuario.php';
require_once 'src/Prestamo.php';
require_once 'src/IBuscable.php';
require_once 'src/Biblioteca.php';

use BibliotecaPOO\Biblioteca;
use BibliotecaPOO\Autor;
use BibliotecaPOO\Categoria;
use BibliotecaPOO\Libro;
use BibliotecaPOO\Usuario;

echo "=== SISTEMA DE GESTIÓN DE BIBLIOTECA ===\n\n";

// Crear la biblioteca
$biblioteca = new Biblioteca("Biblioteca Central");

// Crear categorías
$ficcion = new Categoria("Ficción", "Novelas y cuentos de ficción");
$cienciaFiccion = new Categoria("Ciencia Ficción", "Libros de ciencia ficción y fantasía");
$filosofia = new Categoria("Filosofía", "Libros de pensamiento filosófico");

$biblioteca->agregarCategoria($ficcion);
$biblioteca->agregarCategoria($cienciaFiccion);
$biblioteca->agregarCategoria($filosofia);

// Crear autores
$garciaMarquez = new Autor("Gabriel", "García Márquez", "Colombiano");
$asimov = new Autor("Isaac", "Asimov", "Estadounidense");
$nietzsche = new Autor("Friedrich", "Nietzsche", "Alemán");

$biblioteca->agregarAutor($garciaMarquez);
$biblioteca->agregarAutor($asimov);
$biblioteca->agregarAutor($nietzsche);

// Crear libros
$libro1 = new Libro(
    "Cien Años de Soledad",
    $garciaMarquez,
    $ficcion,
    "978-0307474728",
    1967,
    3
);

$libro2 = new Libro(
    "Fundación",
    $asimov,
    $cienciaFiccion,
    "978-0553293357",
    1951,
    2
);

$libro3 = new Libro(
    "Así Habló Zaratustra",
    $nietzsche,
    $filosofia,
    "978-0140441185",
    1883,
    1
);

$biblioteca->agregarLibro($libro1);
$biblioteca->agregarLibro($libro2);
$biblioteca->agregarLibro($libro3);

echo "📚 LIBROS REGISTRADOS:\n";
echo "------------------------\n";
foreach ($biblioteca->listarLibros() as $libro) {
    echo $libro->getInformacion() . "\n";
}
echo "\n";

// Crear usuarios
$usuario1 = new Usuario("Juan Pérez", "juan@email.com", "555-1234");
$usuario2 = new Usuario("María López", "maria@email.com", "555-5678");

$biblioteca->registrarUsuario($usuario1);
$biblioteca->registrarUsuario($usuario2);

// Realizar búsquedas
echo "🔍 BÚSQUEDA POR TÍTULO (Soledad):\n";
echo "-----------------------------------\n";
$resultados = $biblioteca->buscarPorTitulo("Soledad");
foreach ($resultados as $libro) {
    echo "  → " . $libro->getInformacion() . "\n";
}
echo "\n";

echo "🔍 BÚSQUEDA POR AUTOR (Asimov):\n";
echo "--------------------------------\n";
$resultados = $biblioteca->buscarPorAutor("Asimov");
foreach ($resultados as $libro) {
    echo "  → " . $libro->getInformacion() . "\n";
}
echo "\n";

echo "🔍 BÚSQUEDA POR CATEGORÍA (Ficción):\n";
echo "--------------------------------------\n";
$resultados = $biblioteca->buscarPorCategoria("Ficción");
foreach ($resultados as $libro) {
    echo "  → " . $libro->getInformacion() . "\n";
}
echo "\n";

// Realizar préstamos
echo "📖 REALIZAR PRÉSTAMOS:\n";
echo "-----------------------\n";
$prestamo1 = $biblioteca->realizarPrestamo($usuario1->getId(), $libro1->getId());
if ($prestamo1) {
    echo "✓ " . $prestamo1->getInformacion() . "\n";
}

$prestamo2 = $biblioteca->realizarPrestamo($usuario2->getId(), $libro2->getId());
if ($prestamo2) {
    echo "✓ " . $prestamo2->getInformacion() . "\n";
}

$prestamo3 = $biblioteca->realizarPrestamo($usuario1->getId(), $libro3->getId());
if ($prestamo3) {
    echo "✓ " . $prestamo3->getInformacion() . "\n";
}
echo "\n";

// Mostrar préstamos activos
echo "📋 PRÉSTAMOS ACTIVOS:\n";
echo "----------------------\n";
foreach ($biblioteca->listarPrestamosActivos() as $prestamo) {
    echo $prestamo->getInformacion() . "\n";
}
echo "\n";

// Mostrar disponibilidad de libros
echo "📚 DISPONIBILIDAD DE LIBROS:\n";
echo "-----------------------------\n";
foreach ($biblioteca->listarLibros() as $libro) {
    echo $libro->getInformacion() . "\n";
}
echo "\n";

// Devolver un libro
echo "↩️  DEVOLVER LIBRO:\n";
echo "-------------------\n";
if ($prestamo1 && $biblioteca->devolverLibro($prestamo1->getId())) {
    echo "✓ Libro devuelto exitosamente: " . $libro1->getTitulo() . "\n";
}
echo "\n";

// Editar un libro
echo "✏️  EDITAR LIBRO:\n";
echo "-----------------\n";
$biblioteca->editarLibro($libro2->getId(), [
    'titulo' => 'Fundación (Edición Revisada)',
    'anioPublicacion' => 1952
]);
echo "✓ Libro editado: " . $libro2->getInformacion() . "\n";
echo "\n";

echo "=== FIN DE LA DEMOSTRACIÓN ===\n";