# Arte Dental

Sistema de gestión para clínica dental construido con **Laravel 12** + **SQLite** + **Three.js**.

## Características

- Gestión de pacientes, citas, historias clínicas y notas
- Odontograma SVG interactivo con persistencia en localStorage
- Visor 3D de dientes (FBX + Three.js)
- Visor de ortodoncia embebido (Maestro3D)
- Roles: admin, recepcionista, odontologo, asistente
- Iconografía SVG Material Symbols (sin webfonts)
- Sistema de pagos y finanzas

## Requisitos

- **PHP 8.2+** (https://windows.php.net/download/)
- **Composer 2+** (https://getcomposer.org/Composer-Setup.exe)
- **Node.js 20+ LTS** (https://nodejs.org/)

## Instalación rápida

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
type nul > database\database.sqlite
php artisan migrate --seed
npm run build
php artisan serve
```

Abrir en el navegador: **http://127.0.0.1:8000**

## Credenciales por defecto

| Rol | Email | Contraseña |
|-----|-------|-----------|
| Administrador | `admin@artedental.pe` | `Admin#123` |
| Odontólogo | `odontologo@artedental.pe` | `Odonto#123` |

## Estructura del proyecto

```
app/
├── Http/Controllers/        # Controladores
├── Models/                  # Modelos Eloquent
├── ...
bootstrap/                   # Configuración de Laravel 12
config/                      # Configuración
database/
├── migrations/              # Migraciones
├── seeders/                 # Seeders (RolesAndAdminSeeder crea admin + odontólogo)
├── factories/
resources/
├── views/                   # Plantillas Blade
│   ├── components/         # Componentes reutilizables (icon, tooth-3d, etc.)
│   └── ...
├── css/
├── js/
routes/                      # Rutas web
public/
├── models/tooth.FBX         # Modelo 3D del diente (3.9 MB)
├── build/                   # CSS/JS compilado
└── ...
```

## Comandos útiles

```bash
php artisan serve              # Iniciar servidor de desarrollo
php artisan migrate:fresh --seed # Resetear BD con datos de ejemplo
php artisan view:clear         # Limpiar caché de vistas
php artisan config:clear       # Limpiar caché de configuración
npm run dev                    # Compilar assets en modo desarrollo
npm run build                  # Compilar assets para producción
```

## Licencia

MIT
