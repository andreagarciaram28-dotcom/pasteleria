# Pastelería: catálogo y pedidos

Aplicación web para que una pastelería muestre su catálogo, reciba pedidos con carrito y administre productos y pedidos.

## Requisitos
- XAMPP (Apache, MySQL/MariaDB y PHP 8+)
- Navegador web
- Git (opcional, para clonar)

## Instalación
1. Clona o descarga el repositorio dentro de `C:\xampp\htdocs\pasteleria`.
2. Abre XAMPP y pulsa **Start** en Apache y MySQL.
3. Abre http://localhost/phpmyadmin/, y en la pestaña **SQL** ejecuta el contenido de `sql/schema.sql`.
4. Edita `config/db.php` si tu MySQL tiene contraseña para `root`.
5. Abre http://localhost/pasteleria/instalar_admin.php **una sola vez** para crear el usuario administrador, y luego bórralo.
6. Entra al sistema en http://localhost/pasteleria/index.php.

## Acceso de administración
- Correo: `admin@pasteleria.com`
- Contraseña: la que definiste en `instalar_admin.php`

## Funciones
- Catálogo público con filtro por categoría
- Carrito de compras (guardado en sesión)
- Pedido con datos de contacto y fecha de entrega
- Panel de pedidos con cambio de estado
- CRUD de productos (activar/desactivar)