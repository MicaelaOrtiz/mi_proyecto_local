📌 Proyecto: TurnoKine

## 🧾 Descripción General
TurnoKine es un sistema de gestión de turnos para profesionales de kinesiología.  
El sistema está diseñado para que el kinesiólogo administre los turnos de sus pacientes sin intervención directa de los usuarios.

---

## 🎯 Objetivo
Facilitar la organización de turnos, evitando errores manuales, superposición de horarios y mejorando la gestión del tiempo del profesional.

---

## 👥 Usuarios del Sistema

### 🔹 Kinesiólogo (Administrador)
- Crear turnos
- Modificar turnos
- Eliminar turnos
- Ver agenda completa
- Registrar pacientes

### 🔹 Paciente
- No interactúa directamente con el sistema (según requerimiento del proyecto)

---

## ⚙️ Funcionalidades Principales

- Alta de pacientes
- Asignación de turnos
- Edición de turnos
- Eliminación de turnos


---

## 🧩 Reglas del Negocio

- Un turno pertenece a un solo paciente
- Un turno tiene fecha y hora específica
- No puede haber dos turnos en el mismo horario
- Solo el kinesiólogo puede gestionar los turnos

---

## 🏗️ Tecnologías Utilizadas

- Backend: Php, laravel
- Frontend: react 
- Base de datos: SQLite / MySQL (según implementación)
- Control de versiones: Git

---

## 📊 Modelo de Datos

### Tabla: Pacientes
- id (PK)
- nombre
- apellido
- telefono

### Tabla: Turnos
- id (PK)
- fecha
- hora
- id_paciente (FK)

---

## 🔄 Diagrama de Casos de Uso

Actor principal: Kinesiólogo

Casos de uso:
- Gestionar pacientes
- Gestionar turnos
- Ver agenda

---

## 🔧 Estructura del Proyecto
/src
├── models/
├── routes/
├── services/

/templates
├── index.html
├── turnos.html

/static
├── css/
├── js/



## Instalación y Ejecución

1. Clonar el repositorio:

git clone <url-del-repo>


2. Instalar dependencias:

pip install laravel


3. Ejecutar el servidor:

python app.py


4. Abrir en navegador:

http://localhost:5000