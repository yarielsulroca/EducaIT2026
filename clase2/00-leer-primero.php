<?php
/**
 * CLASE 2 — Relaciones entre clases/objetos en PHP
 *
 * Cada carpeta es un ejercicio independiente.
 * Ejecutar: php ejemplo.php (desde dentro de cada carpeta)
 *
 * ============================================================
 * CONDICIONES DESCRIPTIVAS DE CADA RELACIÓN
 * ============================================================
 *
 * 1) ASOCIACIÓN
 *    - Dos clases se conocen / se usan entre sí.
 *    - Relación "usa" o "conoce a" (débil).
 *    - Cada objeto tiene vida independiente.
 *    - Si desaparece uno, el otro puede seguir existiendo.
 *    - Suele guardarse como atributo (referencia), pero no es dueño.
 *
 * 2) AGREGACIÓN
 *    - Relación "tiene un" (todo-parte), pero débil.
 *    - El TODO agrupa PARTES, sin ser dueño absoluto.
 *    - Las partes pueden existir antes y después del todo.
 *    - Si se destruye el todo, las partes pueden sobrevivir.
 *    - Ejemplo mental: un equipo tiene jugadores (los jugadores siguen existiendo).
 *
 * 3) COMPOSICIÓN
 *    - Relación "tiene un" (todo-parte), pero fuerte / de posesión.
 *    - El TODO es dueño de las PARTES.
 *    - Las partes nacen y mueren con el todo (o no tienen sentido sin él).
 *    - Si se destruye el todo, las partes también (conceptualmente).
 *    - Ejemplo mental: una casa tiene habitaciones.
 *
 * 4) HERENCIA (generalización / especialización)
 *    - Relación "es un".
 *    - La hija hereda atributos y métodos de la padre.
 *    - Permite reutilizar y especializar comportamiento.
 *    - En PHP: class Hija extends Padre
 *    - Condición clave: la hija DEBE poder sustituir a la padre (principio IS-A).
 *
 * 5) DEPENDENCIA
 *    - Relación más débil: "usa temporalmente".
 *    - Una clase necesita otra solo en un método (parámetro o variable local).
 *    - NO se guarda como atributo permanente.
 *    - Si cambia la clase usada, puede afectar a quien la usa.
 *
 * 6) INTERFACES (realización / implementación)
 *    - Relación "cumple un contrato".
 *    - La interfaz define QUÉ hacer (métodos), no CÓMO.
 *    - La clase implementa ese contrato.
 *    - En PHP: class X implements Interfaz
 *    - Condición clave: obliga a implementar todos los métodos de la interfaz.
 *
 * DIFERENCIA RÁPIDA:
 * Asociación  → conoce / usa
 * Agregación  → tiene (débil)
 * Composición → tiene (fuerte, es dueño)
 * Herencia    → es un
 * Dependencia → usa un momento
 * Interfaz    → cumple contrato
 */
echo "Abrí cada carpeta y ejecutá: php ejemplo.php\n";
