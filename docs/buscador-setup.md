<?php
/**
 * Guía de adaptación del buscador a la base de datos existente.
 * Este archivo NO se sirve públicamente — solo es documentación para el desarrollador.
 */
?>
# GUÍA DE CONFIGURACIÓN — BUSCADOR DE PROFESIONALES
# ====================================================

## 1. Conexión a la base de datos

Editar `config.php` con los datos reales:

```php
define('DB_HOST',    'localhost');      // servidor MySQL
define('DB_NAME',    'nombre_real_bd'); // nombre de la base
define('DB_USER',    'usuario_real');   // usuario MySQL
define('DB_PASS',    'contraseña');     // contraseña MySQL
```

## 2. Nombre de la tabla

En `pages/buscador.php`, línea ~60:

```php
$tableName = 'profesionales';  // cambiar al nombre real de tu tabla
```

## 3. Detección de columnas

El buscador detecta automáticamente las columnas disponibles.
Intenta los siguientes nombres comunes:

| Campo lógico | Nombres de columna intentados                           |
|-------------|--------------------------------------------------------|
| nombre      | nombre, nombre_completo, first_name                    |
| apellido    | apellido, last_name, apellidos                         |
| matrícula   | matricula, nro_matricula, numero_matricula, mat         |
| localidad   | localidad, ciudad, localidad_id                        |
| especialidad| especialidad, especialidades, area                     |
| teléfono    | telefono, tel, phone, celular                          |
| email       | email, correo, mail                                    |
| dirección   | direccion, domicilio, address                          |
| estado      | estado, activo, status, habilitado                     |

Si tu BD usa nombres distintos, agregalos al array de candidatos
en la función `$col` dentro de `pages/buscador.php`.

## 4. Paginación

En `config.php`:
```php
define('RESULTS_PER_PAGE', 12);  // cambiar cantidad por página
```

## 5. Seguridad

- Se usa PDO con Prepared Statements en todas las consultas.
- Nunca se interpola input del usuario directamente en SQL.
- La función h() escapa todo output HTML.
- La función safe() maneja nulls sin romper la interfaz.
