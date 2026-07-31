Puntos clave del buscador
El buscador en buscador.php es inteligente respecto a la BD existente: ejecuta un DESCRIBE table para detectar automáticamente qué columnas existen, intentando nombres comunes 
(nombre, nombre_completo, matricula, nro_matricula, etc.). Así funciona sin importar el esquema exacto de tu tabla.

Para activarlo
Editar config.php con las credenciales reales de BD
En buscador.php línea ~56, cambiar 'profesionales' al nombre real de tu tabla
Si los nombres de columna difieren, agregarlos al array de candidatos en la función $col
Subir al servidor PHP y apuntar el dominio a la raíz del proyecto
