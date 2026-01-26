# MyShop - E-commerce con Chatbot AI

Aplicación web e-commerce desarrollada con Laravel 12 que incluye un sistema completo de gestión de productos, carrito de compras, lista de deseos y un chatbot inteligente integrado con OpenAI.

## 🚀 Características

### Funcionalidades Principales
- **Catálogo de Productos**: Visualización de productos con categorías y ofertas
- **Carrito de Compras**: Sistema de carrito con gestión de cantidades
- **Lista de Deseos**: Guardar productos favoritos para más tarde
- **Sistema de Ofertas**: Productos con descuentos y promociones
- **Chatbot Inteligente**: Asistente virtual con IA usando OpenAI Assistants API
- **Panel de Administración**: Gestión completa de productos (CRUD)
- **Autenticación de Usuarios**: Sistema de registro, login y gestión de perfiles
- **Diseño Responsive**: Interfaz adaptada para móviles, tablets y desktop

### Seguridad
- Protección CSRF en todos los formularios
- Autenticación con Laravel Breeze
- Sistema de roles (Usuario/Administrador)
- Validación de datos en múltiples capas
- Rate limiting en formularios
- Sanitización de entrada de datos

## 📋 Requisitos

- **PHP**: >= 8.2
- **Composer**: Última versión
- **Node.js**: >= 18.x
- **NPM**: Última versión
- **Base de datos**: MySQL 8.0+, PostgreSQL, SQLite o MariaDB
- **OpenAI API Key**: Para el funcionamiento del chatbot (opcional)

## 🛠️ Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd MyShopJuandeGaray-agregarResponsive
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar la base de datos

Edita el archivo `.env` y configura tu base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Instalar dependencias de Node.js

```bash
npm install
```

### 7. Compilar assets

```bash
npm run build
```

O para desarrollo con hot-reload:

```bash
npm run dev
```

### 8. Configurar OpenAI (Opcional)

Si quieres usar el chatbot, añade en tu `.env`:

```env
OPENAI_API_KEY=tu_api_key_de_openai
OPENAI_ASSISTANT_ID=tu_assistant_id
```

### 9. Crear enlace simbólico para storage

```bash
php artisan storage:link
```

### 10. Iniciar el servidor

```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## 🐳 Instalación con Docker (Laravel Sail)

Si prefieres usar Docker:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
```

## 📁 Estructura del Proyecto

```
MyShopJuandeGaray-agregarResponsive/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Controladores MVC
│   │   ├── Middleware/       # Middleware personalizado
│   │   └── Requests/         # Validación de formularios
│   ├── Models/               # Modelos Eloquent
│   ├── Mail/                 # Clases de email
│   └── View/Components/      # Componentes Blade
├── database/
│   ├── migrations/           # Migraciones de BD
│   ├── seeders/              # Seeders de datos
│   └── factories/            # Factories para testing
├── resources/
│   ├── views/                # Vistas Blade
│   ├── css/                  # Estilos CSS
│   └── js/                   # JavaScript
├── routes/
│   ├── web.php               # Rutas web
│   └── auth.php              # Rutas de autenticación
└── public/                   # Archivos públicos
```

## 🎨 Tecnologías Utilizadas

### Backend
- **Laravel 12**: Framework PHP
- **PHP 8.2+**: Lenguaje de programación
- **Eloquent ORM**: ORM para base de datos
- **Laravel Breeze**: Autenticación
- **OpenAI PHP Laravel**: Integración con OpenAI

### Frontend
- **Blade Templates**: Motor de plantillas
- **Tailwind CSS**: Framework CSS
- **Alpine.js**: Framework JavaScript ligero
- **Vite**: Build tool para assets

### Herramientas de Desarrollo
- **Laravel Telescope**: Debugging y profiling
- **Laravel Pint**: Code formatter
- **PHPUnit**: Testing
- **PHPStan**: Análisis estático

## 🔐 Usuarios por Defecto

Después de ejecutar los seeders, se crean usuarios de ejemplo:

- **Usuario Administrador**: 
  - Email: `admin@example.com`
  - Password: `password`
  
- **Usuario Normal**: 
  - Email: `user@example.com`
  - Password: `password`

## 🚦 Uso

### Rutas Principales

- `/` - Página principal
- `/products` - Catálogo de productos
- `/products/{id}` - Detalle de producto
- `/categories` - Categorías
- `/offers` - Ofertas disponibles
- `/cart` - Carrito de compras
- `/wishlist` - Lista de deseos (requiere autenticación)
- `/dashboard` - Panel de usuario (requiere autenticación)
- `/admin/products` - Panel de administración (requiere admin)
- `/contact` - Formulario de contacto

### Funcionalidades del Chatbot

El chatbot está disponible en todas las páginas públicas como un widget flotante. Para usarlo:

1. Haz clic en el botón del chatbot (esquina inferior derecha)
2. Escribe tu pregunta
3. El asistente responderá usando IA

**Nota**: Requiere configuración de OpenAI API para funcionar.

## 🧪 Testing

Ejecutar tests:

```bash
php artisan test
```

O con coverage:

```bash
php artisan test --coverage
```

## 📝 Scripts Disponibles

### Composer
- `composer setup` - Instalación completa del proyecto
- `composer dev` - Iniciar entorno de desarrollo
- `composer test` - Ejecutar tests

### NPM
- `npm run dev` - Compilar assets en modo desarrollo
- `npm run build` - Compilar assets para producción

## 🔧 Configuración Adicional

### Email

Para configurar el envío de emails, edita `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_contraseña
MAIL_FROM_ADDRESS=noreply@tudominio.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Sesiones

Las sesiones están configuradas para usar base de datos por defecto. Asegúrate de haber ejecutado las migraciones.

### Storage

Las imágenes de productos se guardan en `storage/app/public/products/`. El enlace simbólico debe estar creado para que sean accesibles públicamente.

## 🐛 Troubleshooting

### Problemas Comunes

**Error: "Class 'App\Http\Controllers\Controller' not found"**
```bash
composer dump-autoload
```

**Error: "Storage link not found"**
```bash
php artisan storage:link
```

**Error: "CSRF token mismatch"**
- Asegúrate de que el meta tag CSRF está en el layout
- Verifica que las cookies están habilitadas

**Chatbot no funciona**
- Verifica que `OPENAI_API_KEY` está configurada en `.env`
- Comprueba que `OPENAI_ASSISTANT_ID` es correcto
- Revisa los logs en `storage/logs/laravel.log`


## 👥 Autor

César Ferrando Pastor
Desarrollado como proyecto de fin de ciclo (DAW-2)


