# Ejercicio 3 — Front Controller HTML (Windows)

## Idea
Un solo archivo (`index.php`) recibe todas las peticiones del navegador
y según `?accion=...` carga el archivo correcto.

## Cómo ejecutarlo (PowerShell)

```powershell
cd C:\Users\sulro\Desktop\EducacionIT
php -S localhost:8000 -t clase3\front-controller-html
```

Después abrí el navegador en:

- http://localhost:8000
- http://localhost:8000/index.php?accion=inicio
- http://localhost:8000/index.php?accion=contacto

Para frenar el servidor: `Ctrl + C` en PowerShell.

## Archivos

- `index.php` → Front Controller (backend / enrutado)
- `acciones/inicio.php` → vista inicio
- `acciones/contacto.php` → vista formulario
- `acciones/guardar.php` → backend que procesa el POST + vista resultado
- `acciones/error.php` → vista 404

## Flujo correcto

1. Entrás a `index.php`
2. Elegís Contacto
3. Completás el formulario
4. Se envía a `index.php?accion=guardar` (POST)
5. `guardar.php` valida y muestra el resultado
