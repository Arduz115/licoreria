# 🍾 El Barril – Licorería Premium  
**Sistema de Información Web (SIW) · PHP + MySQL + Bootstrap 5**

---

## Descripción

Aplicación web de e-commerce para una licorería premium.  
Incluye catálogo de 35 productos, carrito de compras, sesiones de usuario, panel de administración y base de datos relacional completa.

---

## Stack Tecnológico

| Capa | Tecnología |
|------|-----------|
| Backend | PHP 7.4+ (PDO, sessions, password_hash) |
| Base de datos | MySQL 5.7+ / MariaDB 10.4+ vía phpMyAdmin |
| Frontend | Bootstrap 5.3, Bootstrap Icons |
| Tipografía | Google Fonts: Cinzel + Lato |
| JavaScript | Vanilla ES6+ (fetch API) |
| Servidor | Apache (XAMPP / WAMP / Laragon) |

---

## Estructura de Archivos

```
licoreria/
├── .htaccess               ← Seguridad Apache
├── index.php               ← Catálogo principal (con filtros y búsqueda)
├── producto.php            ← Detalle de producto
├── login.php               ← Inicio de sesión
├── register.php            ← Registro de usuario
├── logout.php              ← Cierre de sesión
├── perfil.php              ← Perfil + historial del usuario
├── carrito.php             ← Carrito de compras
├── checkout.php            ← Finalizar compra + confirmar
├── contacto.php            ← Info de contacto + formulario
│
├── config/
│   ├── db.php              ← Conexión PDO (cambiar credenciales aquí)
│   └── auth.php            ← Helpers de sesión y autenticación
│
├── includes/
│   ├── header.php          ← <head> + Navbar (incluido en todas las páginas)
│   └── footer.php          ← Footer + scripts JS
│
├── ajax/
│   └── carrito.php         ← API REST para add/update/remove del carrito
│
├── admin/
│   ├── index.php           ← Panel de administración (dashboard, productos, historial, usuarios)
│   ├── historial_detalle.php ← Detalle de un pedido (admin y cliente)
│   └── partials/
│       └── form_producto.php ← Formulario reutilizable de producto
│
├── assets/
│   ├── css/style.css       ← Tema oscuro + componentes custom
│   ├── js/main.js          ← Interacciones AJAX del carrito
│   └── img/no-image.png    ← Imagen placeholder
│
└── sql/
    └── licoreria.sql       ← Script completo: tablas + 35 productos + admin
```

---

## Instalación Paso a Paso

### 1. Requisitos previos
- XAMPP / WAMP / Laragon con Apache + PHP 7.4+ + MySQL
- phpMyAdmin accesible en `http://localhost/phpmyadmin`

### 2. Copiar archivos
```
C:\xampp\htdocs\licoreria\   (Windows con XAMPP)
/opt/lampp/htdocs/licoreria/ (Linux con XAMPP)
```

### 3. Crear la base de datos
1. Abrir phpMyAdmin → `http://localhost/phpmyadmin`
2. Clic en **"Nueva"** base de datos (o usar SQL directamente)
3. Ir a la pestaña **SQL**
4. Pegar y ejecutar el contenido de `sql/licoreria.sql`

Esto crea:
- Base de datos `licoreria_db`
- 6 tablas relacionadas
- 8 categorías
- **35 productos** de licores premium
- Usuario administrador por defecto

### 4. Configurar conexión
Editar `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'licoreria_db');
define('DB_USER', 'root');    // Tu usuario MySQL
define('DB_PASS', '');        // Tu contraseña MySQL
```

### 5. Ejecutar
Abrir en el navegador:
```
http://localhost/licoreria/
```

---

## Credenciales por Defecto

| Rol | Correo | Contraseña |
|-----|--------|-----------|
| Administrador | admin@licoreria.com | `password` |

> ⚠️ **Cambiar la contraseña del admin inmediatamente en producción.**  
> El hash se genera con: `password_hash('TuContraseña', PASSWORD_DEFAULT)`  
> Actualizarlo directamente en phpMyAdmin en la tabla `usuarios`.

---

## Base de Datos — Diagrama de Tablas

```
categorias          productos
──────────          ─────────────────────────
id  PK              id            PK
nombre              nombre
                    descripcion
                    foto
                    precio
                    cantidad      (stock)
                    fabricante
                    origen
                    graduacion    (%Vol.)
                    activo
                    categoria_id  FK → categorias.id


usuarios            carrito
────────────────    ─────────────────────
id         PK       id           PK
nombre              usuario_id   FK → usuarios.id
correo (UNIQUE)     producto_id  FK → productos.id
contrasena          cantidad
fecha_nacimiento    agregado_en
tarjeta_bancaria
direccion_postal    historial_compras
rol (cliente/admin) ─────────────────
                    id           PK
                    usuario_id   FK → usuarios.id
                    total
                    fecha
                    estado

                    detalle_compras
                    ───────────────
                    id              PK
                    historial_id    FK → historial_compras.id
                    producto_id     FK → productos.id
                    cantidad
                    precio_unitario
```

---

## Funcionalidades Implementadas

### Catálogo de Productos
- ✅ 35 productos con imagen, descripción, precio, fabricante y origen
- ✅ Filtro por 8 categorías (Whiskey, Tequila, Vodka, Ron, Gin, Vino, Cerveza, Brandy)
- ✅ Búsqueda en tiempo real por nombre o fabricante
- ✅ Ordenamiento por nombre y precio
- ✅ Paginación (12 por página)
- ✅ Página de detalle con productos relacionados

### Sesión de Usuario
- ✅ Registro con validación completa (incluyendo verificación de mayoría de edad +18)
- ✅ Login con bcrypt + PDO prepared statements
- ✅ Sesión persistente hasta cierre explícito
- ✅ `session_regenerate_id()` para prevenir session fixation
- ✅ Roles: `cliente` y `admin`

### Carrito de Compras
- ✅ Agregar productos (con verificación de stock)
- ✅ Modificar cantidad desde el carrito (AJAX, sin recargar)
- ✅ Eliminar ítems (AJAX)
- ✅ Badge con conteo en navbar
- ✅ Persistencia en base de datos por usuario

### Finalizar Compra
- ✅ Revisión del pedido antes de confirmar
- ✅ Transacción SQL atómica: inserta historial + actualiza stock + vacía carrito
- ✅ Rollback automático en caso de error

### Panel de Administración (`/admin/index.php`)
- ✅ Dashboard con estadísticas (productos, usuarios, ventas, ingresos)
- ✅ Listado de todos los productos con edición y desactivación
- ✅ Formulario para agregar nuevos productos con preview de imagen
- ✅ Historial de todas las compras con detalle por pedido
- ✅ Listado de usuarios registrados
- ✅ Protegido por rol `admin`

### Diseño Responsivo
- ✅ Bootstrap 5.3 en todos los elementos
- ✅ Navbar colapsable en móvil
- ✅ Grid responsivo del catálogo (2 → 4 → 5 columnas)
- ✅ Carrito y checkout adaptados a móvil

---

## Seguridad Implementada

| Medida | Implementación |
|--------|---------------|
| Inyección SQL | PDO con `prepare()` + `execute()` en todas las queries |
| XSS | `htmlspecialchars()` en todos los outputs |
| Contraseñas | `password_hash()` / `password_verify()` con bcrypt |
| Session Fixation | `session_regenerate_id(true)` al autenticar |
| Acceso admin | `requiereAdmin()` en todas las rutas de admin |
| Archivos expuestos | `.htaccess` bloquea `/config/`, `.sql`, `.env` |
| Headers HTTP | X-Frame-Options, X-Content-Type-Options, X-XSS-Protection |
| Transacciones | `beginTransaction()` / `commit()` / `rollBack()` en checkout |

---

## Notas de Desarrollo

- La imagen `no-image.png` es un SVG embebido como fallback cuando la URL de imagen no carga.
- El sistema usa `onerror="this.src='...'` en todas las `<img>` para manejar imágenes rotas.
- Las imágenes de productos apuntan a URLs públicas para demo. En producción, usar subida de archivos.
- El formulario de contacto simula el envío (no usa `mail()`). Configurar SMTP en producción.
- El campo `activo` en productos permite desactivarlos sin borrarlos (soft delete).

---

## Repositorio Git

```bash
# Inicializar repositorio
git init
git add .
git commit -m "feat: SIW Licorería El Barril - versión inicial"

# Subir a GitHub/GitLab
git remote add origin https://github.com/usuario/licoreria-elbarril.git
git push -u origin main
```

---

*El Barril – SIW Proyecto Final · PHP + MySQL + Bootstrap 5*
