TurnoKine

# Descripción
El sistema permite al kinesiólogo gestionar pacientes y turnos 
evitando superposición de horarios.

## Actores y Roles
* **Kinesiólogo (Admin):** Gestión total de la agenda (Crear, Editar, Cancelar).
* **Paciente:** Consulta de turnos asignados e historial.

### Tecnologías
- Laravel php
- React
- Vite
- SQLite

###  Instalación 
1. Clonar el repositorio: `git clone [URL-DEL-REPO]`
2. Instalar dependencias PHP: `composer install`
3. Instalar dependencias JS: `npm install`
4. Configurar variables de entorno: `cp .env.example .env`
5. Generar clave de aplicación: `php artisan key:generate`
6. Ejecutar migraciones: `php artisan migrate`