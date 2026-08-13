# Introducción a Cursor (simple) — Windows

## Qué es
Cursor es un editor con ayuda de inteligencia artificial.
Vos pedís, él sugiere o escribe código. Vos revisás.

## Cómo abrir la terminal en Windows (Cursor)
1. Menú: **Terminal → New Terminal**
2. O atajo: `` Ctrl + ` ``
3. Tiene que decir **PowerShell**

## IMPORTANTE: mirá en qué carpeta estás

En PowerShell aparece la ruta actual, por ejemplo:

- `C:\Users\sulro\Desktop\EducacionIT` → estás en la raíz del proyecto
- `C:\Users\sulro\Desktop\EducacionIT\clase3` → ya estás DENTRO de clase3

### Si estás en EducacionIT (raíz)
```powershell
php clase3\01-teoria-front-controller.php
php clase3\mini-front-controller\index.php
php clase3\02-ejercicios-require\01-require.php
```

### Si ya estás en clase3
```powershell
php 01-teoria-front-controller.php
php mini-front-controller\index.php
php 02-ejercicios-require\01-require.php
```

### Si no sabés dónde estás
```powershell
cd C:\Users\sulro\Desktop\EducacionIT\clase3
php 01-teoria-front-controller.php
```

## Ejercicio 3 — Front Controller HTML (navegador)

Desde la raíz del proyecto:

```powershell
cd C:\Users\sulro\Desktop\EducacionIT
php -S localhost:8000 -t clase3\front-controller-html
```

Abrí el navegador en: http://localhost

Para frenar el servidor: `Ctrl + C`
