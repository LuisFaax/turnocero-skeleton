# TurnoCero Skeleton

Proyecto base de **Laravel 13** con dependencias preinstaladas para prácticas y aprendizaje.  
Este repositorio sirve como punto de partida para alumnos que deseen experimentar con Laravel, Livewire y herramientas modernas de desarrollo.

---

## 🚀 Requisitos

- PHP >= 8.3
- Composer >= 2.x
- MySQL/MariaDB o SQLite
- Node.js y NPM (para frontend y Vite)

---

## 📦 Dependencias incluidas

### Producción
- **laravel/framework** ^13.0 → Core del framework.
- **laravel/tinker** ^3.0 → Consola interactiva.
- **livewire/livewire** ^4.2 → Componentes dinámicos.

### Desarrollo
- **laravel/breeze** ^2.4 → Autenticación y scaffolding.
- **laravel/pail** ^1.2.5 → Visualización de logs en tiempo real.
- **laravel/pint** ^1.27 → Formateo automático de código.
- **phpunit/phpunit** ^12.5.12 → Pruebas unitarias.
- **fakerphp/faker** ^1.23 → Generación de datos falsos.
- **mockery/mockery** ^1.6 → Mocking para pruebas.
- **nunomaduro/collision** ^8.6 → Manejo elegante de errores en consola.

---

## 📥 Instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/LuisFaax/turnocero-skeleton.git
   cd turnocero-skeleton

2. **Instalar dependencias**
   composer install
   npm install

3. **Configurar variables de entorno**
   cp .env.example .env

4. **Generar la APP_KEY**
   php artisan key:generate

5. **Migrar base de datos (opcional)**
   php artisan migrate

6. **Levantar servidor local**
   php artisan serve


