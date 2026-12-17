# VITALIA - Sistema de Clínica

Sistema web de gestión de una clínica: pacientes, médicos, administradores, citas y atenciones médicas, con informe en PDF.

> Proyecto académico (Programación Web III). **No está listo para producción ni para datos reales de pacientes.** Ver [Mejoras necesarias](#mejoras-necesarias).

## Stack actual

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.2 procedural, sin framework |
| Base de datos | MariaDB 10.4 (`mysqli`) |
| Frontend | HTML, CSS y JavaScript; Bootstrap 5, Font Awesome |
| PDF | dompdf 2.0.7 (incluido en el repositorio) |

## Estructura

```
index.php, login.php   Inicio y acceso de los tres roles
includes/              Conexión a la BD, header y footer
admin/                 Paneles y CRUD (administradores, medicos, pacientes, citas, atenciones)
paginas/               Sitio público
build/                 CSS, JS e imágenes
dompdf/                Librería de PDF
vitalia.sql            Esquema y datos iniciales
```

## Ejecución local

1. Instalar PHP 8.2 (con `mysqli` y `gd`), Apache y MariaDB/MySQL (por ejemplo XAMPP), o usar Docker.
2. Copiar el proyecto en una carpeta llamada `clinica` dentro del servidor web (las rutas actuales usan `/clinica`).
3. Crear la base `vitalia` e importar `vitalia.sql`.
4. Ajustar las credenciales en `includes/config/database.php` si es necesario.
5. Abrir `http://localhost/clinica/`.

## Mejoras necesarias

Ordenadas por prioridad. Se recomienda trabajar un punto por vez, con un commit por prioridad.

| # | Prioridad | Mejora |
|---|---|---|
| 0 | Entorno | Docker (PHP + Apache + MariaDB) con importación automática de `vitalia.sql` |
| 1 | Control de acceso | Validar sesión y rol en todas las páginas protegidas desde un único archivo, detener la ejecución tras cada redirección y revisar los endpoints que modifican cuentas |
| 2 | Consultas SQL | Reemplazar SQL concatenado por consultas preparadas (PDO o `mysqli`) |
| 3 | Datos médicos y archivos | Restringir el acceso a los informes PDF al paciente o personal autorizado; validar las imágenes subidas |
| 4 | XSS y CSRF | Escapar la salida, agregar tokens CSRF y evitar acciones destructivas por GET |
| 5 | Errores funcionales | Atención asociada a la cita seleccionada, horarios por médico, prevención de doble reserva, edición de citas, bloqueo de usuarios inactivos |
| 6 | Base de datos | Claves foráneas e índices, campos `TEXT` para motivo y diagnóstico, charset unificado, datos de ejemplo ficticios |
| 7 | Mantenimiento | Eliminar código muerto y duplicado, quitar rutas fijas, configuración por variables de entorno (`.env`), Composer, tests |
| 8 | Funcionalidades | Recuperación de contraseña, gestión de especialidades, agenda por médico, historial clínico |

### Otras recomendaciones

- No subir credenciales ni datos reales de personas al repositorio.
- Si se usa una base de datos en la nube: conexión cifrada (SSL) y credenciales fuera del código.
- Evaluar una migración a un framework (por ejemplo Laravel) una vez estabilizado el sistema.
