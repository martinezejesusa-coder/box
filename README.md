# Sistema de Gestión - Gimnasio Boxeo Omar Catari

Sistema web para gestión de atletas, combates, torneos, clubes y entrenadores.

## Tecnologías
- **PHP 8.0+** con POO y patrón **MVC**
- **MySQL** vía PDO con sentencias preparadas
- **Bootstrap 5.3** + **DataTables 1.13** + **Font Awesome 6**
- Estética deportiva-formal (paleta carbón / rojo boxeo / dorado)

## Instalación en XAMPP

1. **Importar la base de datos**
   - Abrir phpMyAdmin (`http://localhost/phpmyadmin`)
   - Crear la base con el script SQL que ya tienes (`gimnasio_boxeo_omar_catari`)

2. **Copiar el proyecto**
   - Descomprimir esta carpeta dentro de `C:\xampp\htdocs\`
   - La ruta final debe ser: `C:\xampp\htdocs\gimnasio_omar_catari\`

3. **Configurar conexión**
   - Editar `config/Database.php` y ajustar `$host`, `$usuario`, `$contrasena` si es necesario
   - Por defecto: `localhost / root / (sin contraseña)`

4. **Crear el primer usuario administrador**
   Como la tabla `usuarios` está vacía, ejecutar este SQL en phpMyAdmin para crear el usuario inicial:
   ```sql
   INSERT INTO usuarios (username, password_hash, rol, activo) VALUES
   ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 1);
   ```
   Credenciales: **usuario:** `admin` — **contraseña:** `admin`

5. **Abrir el sistema**
   - Iniciar Apache y MySQL desde el panel de XAMPP
   - Abrir: `http://localhost/gimnasio_omar_catari/public/`

## Estructura

```
gimnasio_omar_catari/
├── config/Database.php       Conexión PDO singleton
├── app/
│   ├── core/                 App (router), Controller, Model base
│   ├── controllers/          Un controlador por módulo
│   ├── models/               Un modelo por tabla
│   └── views/                Vistas Bootstrap + DataTables
└── public/                   Punto de entrada (index.php + assets)
```

## Características

- ✅ Login con contraseñas hasheadas (`password_hash` / `password_verify`)
- ✅ Control de acceso por roles: **Administrador**, **Entrenador**, **Consulta**
- ✅ Protección **CSRF** en todos los formularios
- ✅ Toda consulta usa **PDO preparado** (anti SQL-injection)
- ✅ DataTables en español con exportación a **Copiar, CSV, Excel, PDF, Imprimir**
- ✅ Dashboard con KPIs (atletas activos, combates del mes, torneos próximos, clubes)
- ✅ Código comentado en español con `declare(strict_types=1)` y tipado fuerte

## Módulos

| Módulo | Funciones |
|---|---|
| Atletas | CRUD + ficha completa con récord (V-D-E) y documentos |
| Entrenadores | CRUD |
| Clubes | CRUD con asignación de entrenador |
| Categorías | CRUD |
| Torneos | CRUD con estados |
| Combates | CRUD con atletas local vs visitante y resultado |
| Usuarios | CRUD (solo Administrador) |

## Roles y permisos

| Acción | Administrador | Entrenador | Consulta |
|---|:---:|:---:|:---:|
| Ver listados | ✅ | ✅ | ✅ |
| Crear/editar atletas y combates | ✅ | ✅ | ❌ |
| Crear/editar clubes, torneos, etc. | ✅ | ❌ | ❌ |
| Eliminar cualquier registro | ✅ | ❌ | ❌ |
| Gestionar usuarios | ✅ | ❌ | ❌ |
