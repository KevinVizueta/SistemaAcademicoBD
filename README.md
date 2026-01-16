# Sistema Académico

Sistema de gestión académica desarrollado en PHP con MySQL. Permite administrar estudiantes, docentes, cursos y matrículas con autenticación de usuarios.

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache, Nginx, etc.)
- XAMPP o similar para desarrollo local

## Instalación

1. Descarga o clona el proyecto en tu servidor web:
   ```
   c:\xampp\htdocs\BD
   ```

2. Crea la base de datos MySQL ejecutando el siguiente SQL:
   ```sql
   CREATE DATABASE bd_academico;
   USE bd_academico;
   
   -- Tabla de usuarios
   CREATE TABLE usuarios (
       id INT PRIMARY KEY AUTO_INCREMENT,
       nombre VARCHAR(100) NOT NULL,
       email VARCHAR(100) UNIQUE NOT NULL,
       contraseña VARCHAR(255) NOT NULL,
       fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
   );
   
   -- Tabla de estudiantes
   CREATE TABLE estudiantes (
       id INT PRIMARY KEY AUTO_INCREMENT,
       nombre VARCHAR(100) NOT NULL,
       apellido VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL
   );
   
   -- Tabla de docentes
   CREATE TABLE docentes (
       id INT PRIMARY KEY AUTO_INCREMENT,
       nombre VARCHAR(100) NOT NULL,
       apellido VARCHAR(100) NOT NULL,
       email VARCHAR(100) NOT NULL,
       especialidad VARCHAR(100) NOT NULL
   );
   
   -- Tabla de cursos
   CREATE TABLE cursos (
       id INT PRIMARY KEY AUTO_INCREMENT,
       nombre VARCHAR(100) NOT NULL,
       descripcion VARCHAR(255) NOT NULL,
       docente_id INT NOT NULL,
       FOREIGN KEY (docente_id) REFERENCES docentes(id)
   );
   
   -- Tabla de matrículas
   CREATE TABLE matriculas (
       id INT PRIMARY KEY AUTO_INCREMENT,
       estudiante_id INT NOT NULL,
       curso_id INT NOT NULL,
       fecha_matricula DATE NOT NULL,
       FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id),
       FOREIGN KEY (curso_id) REFERENCES cursos(id)
   );
   ```

3. Accede a la aplicación en tu navegador:
   ```
   http://localhost/BD/
   ```

## Uso

### Registro e Inicio de Sesión

1. Accede a `http://localhost/BD/registro.php` para crear una nueva cuenta
2. Completa con tu email y contraseña (mínimo 6 caracteres)
3. Una vez registrado, inicia sesión en `http://localhost/BD/login.php`
4. Después de autenticarte, tendrás acceso al panel de administración

### Gestión de Datos

Una vez autenticado, puedes:

- **Estudiantes**: Registrar, listar, editar y eliminar estudiantes
- **Docentes**: Registrar, listar, editar y eliminar docentes
- **Cursos**: Crear cursos asignados a docentes
- **Matrículas**: Matricular estudiantes en cursos

## Estructura del Proyecto

```
BD/
├── assets/
│   └── css/
│       └── estilos.css         # Estilos principales
├── config/
│   └── database.php             # Configuración de la BD
├── controllers/
│   ├── LoginController.php      # Controlador de login
│   ├── RegistroController.php   # Controlador de registro
│   ├── LogoutController.php     # Controlador de logout
│   ├── EstudianteController.php # Controlador de estudiantes
│   ├── DocenteController.php    # Controlador de docentes
│   ├── CursoController.php      # Controlador de cursos
│   └── MatriculaController.php  # Controlador de matrículas
├── models/
│   ├── Usuario.php              # Modelo de usuario
│   ├── Estudiante.php           # Modelo de estudiante
│   ├── Docente.php              # Modelo de docente
│   ├── Curso.php                # Modelo de curso
│   └── Matricula.php            # Modelo de matrícula
├── views/
│   ├── layout/
│   │   ├── header.php
│   │   └── footer.php
│   ├── estudiantes/
│   │   ├── registrar.php
   │   └── listar.php
   ├── docentes/
   │   ├── registrar.php
   │   └── listar.php
   ├── cursos/
   │   ├── registrar.php
   │   └── listar.php
   └── matriculas/
       ├── registrar.php
       └── listar.php
├── index.php                    # Página principal
├── login.php                    # Página de login
├── registro.php                 # Página de registro
└── README.md                    # Este archivo
```

## Funcionalidades

- Autenticación de usuarios con contraseñas hasheadas
- CRUD completo para estudiantes, docentes, cursos y matrículas
- Ventanas emergentes (modales) para editar datos
- Panel de administración con pestañas navegables
- Diseño responsivo y elegante
- Confirmación antes de eliminar registros

## Configuración de Base de Datos

Para cambiar la configuración de la base de datos, edita el archivo `config/database.php`:

```php
private $host = "localhost";     // Host del servidor
private $db = "bd_academico";    // Nombre de la base de datos
private $user = "root";          // Usuario de MySQL
private $pass = "";              // Contraseña de MySQL
```

## Seguridad

- Las contraseñas se almacenan hasheadas con bcrypt
- Las sesiones se validan en cada página protegida
- Se usa prepared statements para prevenir inyección SQL

## Contacto

Para reportar problemas o sugerencias, contacta al administrador del sistema.
