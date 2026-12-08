# Minibiblioteca - Laravel (Fase 1)

## Descripción

En esta práctica he desarrollado una aplicación web con Laravel para gestionar los autores y libros de una pequeña biblioteca.

La aplicación cuenta con un administrador que puede iniciar sesión, acceder a su panel y registrar nuevos autores y libros. También puede consultar los datos que ya están guardados en la base de datos.

He utilizado Laravel, MySQL y Bootstrap. Además, he trabajado directamente en mi servidor EC2 de AWS, donde tengo instalado Ubuntu y Apache.

## Tecnologías utilizadas

- **Laravel y PHP:** desarrollo de la aplicación.
- **MySQL:** almacenamiento de autores, libros y usuarios.
- **Bootstrap:** diseño de los formularios y las tablas.
- **Blade:** creación de las vistas.
- **Composer:** instalación de dependencias.
- **NPM y Vite:** compilación de CSS y JavaScript.
- **AWS EC2:** alojamiento de la aplicación.
- **Git y GitHub:** control de versiones y entrega.

## Funcionalidades

He preparado las siguientes funcionalidades:

- Inicio y cierre de sesión del administrador.
- Panel con el número de autores y libros registrados.
- Listado de autores y formulario para añadirlos.
- Listado de libros y formulario para registrarlos.
- Relación entre autores y libros.
- Validación de los datos de los formularios.
- Mensajes de éxito y error.
- Protección de las rutas mediante los middleware `auth` y `admin`.

En los formularios he añadido comprobaciones para evitar datos incorrectos. Por ejemplo, no permito repetir un autor con el mismo nombre y apellidos, y el ISBN debe tener 10 o 13 dígitos.

## Instalación del proyecto

Para instalar la aplicación en otro equipo o servidor hay que seguir estos pasos.

### 1. Clonar el repositorio

Primero descargo el proyecto desde GitHub:

```bash
git clone https://github.com/Abraham-13M/Minibiblioteca.git
cd Minibiblioteca
```

### 2. Instalar las dependencias

Instalo las dependencias de Laravel con Composer:

```bash
composer install
```

### 3. Configurar el entorno

Creo el archivo `.env` a partir del ejemplo y genero la clave de Laravel:

```bash
cp .env.example .env
php artisan key:generate
```

Después creo la base de datos `biblioteca` en MySQL y un usuario con permisos sobre ella.

Configuro la conexión en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=biblioteca_user
DB_PASSWORD=TU_CONTRASENA

APP_LOCALE=es
APP_FALLBACK_LOCALE=es
```

### 4. Configurar el administrador

Para crear el administrador utilizo `AdminUserSeeder`, que obtiene sus datos del archivo `.env`.

```env
ADMIN_NAME="Administrador"
ADMIN_EMAIL="admin@biblioteca.test"
ADMIN_PASSWORD="TU_CONTRASENA_SEGURA"
```

La contraseña real no la incluyo en GitHub.

### 5. Ejecutar las migraciones

Creo las tablas y ejecuto el seeder:

```bash
php artisan migrate --seed
```

### 6. Preparar Bootstrap

Instalo las dependencias de NPM y compilo los recursos:

```bash
npm install
npm run build
```

### 7. Ejecutar la aplicación

Para iniciar la aplicación en desarrollo utilizo:

```bash
php artisan serve
```

Normalmente puedo acceder desde `http://127.0.0.1:8000`.

## Administrador de pruebas

| Dato | Valor |
|---|---|
| Nombre | Administrador |
| Correo de referencia | admin@biblioteca.test |
| Contraseña | Configurada en `.env` |

No comparto la contraseña real por seguridad.

## Rutas principales

| Ruta | Función |
|---|---|
| `/` | Página principal |
| `/login` | Inicio de sesión |
| `/admin` | Panel de administración |
| `/autor` | Listado de autores |
| `/autor/create` | Registrar autor |
| `/libro` | Listado de libros |
| `/libro/create` | Registrar libro |

Las rutas de administración están protegidas para que solamente pueda acceder un usuario con el rol `admin`.

## Pruebas realizadas

He comprobado que puedo iniciar sesión como administrador y acceder al panel.

También he probado el registro de autores y libros. Al principio encontré algunos errores en las migraciones y en la estructura de la base de datos, pero los fui corrigiendo hasta conseguir que los datos se guardaran correctamente.

Por último, he comprobado que los autores y libros registrados aparecen en sus respectivos listados.

## Aplicación en AWS

He desplegado la aplicación en mi instancia EC2 utilizando Apache y MySQL.

**Enlace de la aplicación:**

https://abraham13host.hopto.org/laraveles/biblioteca/public

## Próximas fases

De momento, la aplicación permite registrar y consultar autores y libros.

Todavía no he añadido las opciones de editar, eliminar, buscar o filtrar registros. Tampoco he desarrollado un catálogo público ni una API, porque esas funcionalidades corresponden a las siguientes fases de la práctica.

## Seguridad

Para evitar publicar información privada, no incluyo el archivo `.env` ni las contraseñas reales en GitHub.

También excluyo las carpetas `vendor` y `node_modules`, ya que puedo instalar sus dependencias utilizando Composer y NPM.