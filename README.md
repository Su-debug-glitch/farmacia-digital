# Farmacia Digital

Aplicación web de ejemplo para una farmacia digital llamada **Farmàcia Buxó Manresa**. Es un proyecto de demostración que permite al usuario reservar citas presenciales, consultar tratamientos por TSI y solicitar pedidos de medicación habitual. Incluye un panel administrativo básico para gestionar pedidos y citas desde la farmacia.

## Características principales

- Página principal con dos opciones: **reservar cita presencial** y **pedir medicación habitual**.
- Modal interactivo para solicitar una **cita presencial** con validación de datos.
- Búsqueda de tratamientos por **TSI** para preparar pedidos de medicación.
- Envío de pedidos de medicación con selección de tratamientos disponibles.
- Panel administrativo accesible mediante login para revisar **pedidos** y **citas**.
- Uso de PHP, MySQL, HTML, CSS y JavaScript con SweetAlert2 para notificaciones.

## Estructura del proyecto

- `index.php` - Página pública principal con la interfaz de la farmacia.
- `conexion.php` - Configuración de la conexión con la base de datos MySQL.
- `js/main.js` - Gestión de modales, validaciones y envío de formularios mediante `fetch`.
- `css/` - Estilos para la interfaz pública y el panel administrativo.
- `procesar/` - Scripts PHP que procesan solicitudes de citas y pedidos.
- `admin/` - Panel administrativo y páginas de gestión interna.

## Rutas principales

- Pública:
  - `index.php` - interfaz de usuario principal.
- Backend:
  - `procesar/guardar_cita.php` - guarda las citas en la base de datos.
  - `procesar/ver_medicacion.php` - consulta tratamientos por TSI.
  - `procesar/guardar_pedido.php` - registra pedidos de medicación.
- Administrativo:
  - `admin/admin_login.php` - formulario de acceso de administrador.
  - `admin/admin_panel.php` - panel principal del administrador.
  - `admin/pedidos.php` - listado de pedidos registrados.
  - `admin/citas.php` - listado de citas registradas.
  - `admin/ver_pedido.php` y `admin/ver_cita.php` - vista de detalle.

## Base de datos

La conexión MySQL se define en `conexion.php`:

- Host: `localhost`
- Usuario: `root`
- Contraseña: `root`
- Base de datos: `farmacia_digital_db`

Las tablas utilizadas en el proyecto incluyen, entre otras:

- `citas`
- `pacientes`
- `tratamientos`
- `medicamentos`
- `pedidos_recelect`
- `pedidos_detalle`

> Nota: este proyecto no incluye un script SQL de creación de tablas. La base de datos debe crearse manualmente según la lógica que muestra el código PHP.

## Requisitos

- Servidor local con PHP (por ejemplo, MAMP).
- MySQL / MariaDB.
- Navegador moderno con soporte JavaScript.

## Instalación rápida

1. Copia la carpeta `farmacia-digital` dentro de tu servidor local (`htdocs` en MAMP).
2. Crea la base de datos `farmacia_digital_db` en MySQL.
3. Ajusta las credenciales de `conexion.php` si es necesario.
4. Accede a `http://localhost/farmacia-digital/`.

## Notas de uso

- La aplicación es una simulación académica y no está conectada a sistemas sanitarios reales.
- El acceso administrativo está pensado como un prototipo básico y puede ampliarse con mejores controles de seguridad.
- Los cambios de estado de citas y pedidos se realizan desde el panel de administración.

## Mejora futura

- Añadir un script SQL con el esquema completo.
- Gestionar usuarios y permisos de administrador de forma segura.
- Incluir validación server-side más completa y protección contra CSRF.
- Extender el panel para editar citas y pedidos desde la interfaz.