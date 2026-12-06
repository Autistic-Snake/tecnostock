# TecnoStock - Sistema de inventario

Autor: Benjamin Ignacio Hernandez Valenzuela (21.224.706-5, sección:302)
Video explicativo: https://youtu.be/sJO4kyMXKdE?si=UATrmMg8p9DPnzvt

## 1. Problema
TecnoStock comercializa accesorios tecnológicos y registraba sus productos
en una planilla. Esto provocó códigos duplicados, errores en las cantidades
y poca claridad sobre el stock real. Este sistema web centraliza el catálogo
y los movimientos de inventario.

## 2. Alcance
Incluye: inicio de sesión, gestión de productos (crear, listar, buscar,
editar y desactivar), registro de entradas y salidas, y alerta de stock bajo.
No incluye: varios roles de usuario, ventas, facturación, reportes ni
recuperación de clave.

## 3. Actor
Encargado de inventario: administra productos, categorías y movimientos.

## 4. Requerimientos funcionales
| Código | Requerimiento | Archivos |
|---|---|---|
| RF1 | Iniciar sesión con un usuario registrado | login.php, auth.php, logout.php |
| RF2 | Registrar productos | nuevo_producto.php, guardar_producto.php |
| RF3 | Consultar el listado de productos | listar_productos.php |
| RF4 | Buscar por nombre, código o categoría | listar_productos.php |
| RF5 | Modificar precio, descripción, categoría y cantidades | editar_producto.php, actualizar_producto.php |
| RF6 | Desactivar productos | desactivar_producto.php |
| RF7 | Registrar entradas y salidas de existencias | nuevo_movimiento.php, guardar_movimiento.php, listar_movimientos.php |
| RF8 | Alertar cuando el stock actual es menor que el mínimo | listar_productos.php |

## 5. Reglas de negocio
| Código | Regla | Cómo se cumple |
|---|---|---|
| RN1 | El código no puede repetirse | UNIQUE en la base y mensaje en guardar_producto.php |
| RN2 | Precio, stocks y cantidad no negativos | CHECK en la base, atributos HTML, JavaScript y validar_producto() |
| RN3 | Todo movimiento registra fecha, tipo, cantidad, producto y usuario | Tabla movimientos con NOT NULL y claves foráneas |
| RN4 | Una salida no deja el stock bajo cero | guardar_movimiento.php, validaciones.js y CHECK en la base |
| RN5 | Un producto con movimientos se desactiva, no se elimina | Columna estado y desactivar_producto.php |
| RN6 | El stock se actualiza solo tras cada movimiento válido | Transacción en guardar_movimiento.php |

## 6. Modelo de datos
Tablas: usuarios, categorias, productos y movimientos.
Relaciones: una categoría tiene muchos productos; un producto tiene muchos
movimientos; un usuario registra muchos movimientos.

## 7. Tecnologías
HTML5, Bootstrap 5, JavaScript, PHP 8 con PDO, MySQL, XAMPP, GitHub.

## 8. Instalación
1. Instalar XAMPP e iniciar Apache y MySQL.
2. Copiar la carpeta del proyecto a htdocs con el nombre tecnostock.
3. En phpMyAdmin, pestaña SQL, ejecutar el archivo base_datos.sql.
4. Abrir http://localhost/tecnostock/

## 9. Usuario de prueba
Correo: admin@tecnostock.cl   Clave: admin123