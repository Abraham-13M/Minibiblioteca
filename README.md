Minibiblioteca - Laravel (Fase 1)

Descripción del proyecto

En esta práctica he creado una pequeña aplicación web con Laravel para gestionar los autores y libros de una biblioteca.

La idea es bastante sencilla. Un administrador puede iniciar sesión, acceder a su panel y añadir nuevos autores y libros. También puede consultar los registros que ya tiene guardados.

Para desarrollar la aplicación he utilizado Laravel, MySQL y Bootstrap. Además, he trabajado directamente en mi servidor EC2 de AWS, donde tengo instalado Ubuntu con Apache.

Tecnologías que he utilizado

Laravel y PHP: para desarrollar la aplicación y trabajar con los controladores, modelos y rutas.

MySQL: para guardar los datos de autores, libros y usuarios.

Bootstrap: para organizar los formularios, las tablas y el menú.

Blade: para crear las vistas de Laravel.

Composer: para instalar las dependencias del proyecto.

NPM y Vite: para compilar los archivos CSS y JavaScript.

AWS EC2: para alojar la aplicación.

Git y GitHub: para guardar el código y entregar la práctica.

Funcionalidades que he desarrollado

He creado un sistema de inicio de sesión para el administrador. Una vez dentro, puede acceder a un panel donde muestro el número de autores y libros registrados.

También he preparado dos apartados principales.

Autores

En este apartado puedo consultar los autores y añadir otros nuevos mediante un formulario. Guardo su nombre, apellidos, nacionalidad y fecha de nacimiento.

He añadido validaciones para evitar datos incorrectos y que no se repita un autor con el mismo nombre y apellidos.

Libros

Aquí puedo registrar libros y consultar los que ya tengo guardados. Cada libro tiene un autor asociado, que selecciono desde un desplegable.

También compruebo los datos antes de guardarlos. Por ejemplo, el ISBN tiene que contener 10 o 13 dígitos y el año de publicación no puede ser posterior al actual.

Por último, he utilizado un middleware para controlar el acceso a la administración. Así, solamente un usuario con el rol admin puede entrar en esa zona.

Cómo instalar el proyecto

Para instalar la aplicación en otro equipo o servidor sigo estos pasos.

1. Clonar el repositorio

Primero descargo el proyecto desde GitHub:

git clone https://github.com/Abraham-13M/Minibiblioteca.git
cd Minibiblioteca

2. Instalar las dependencias

Instalo las dependencias de Laravel utilizando Composer:

composer install

3. Preparar el archivo .env

Copio el archivo de ejemplo y genero la clave de Laravel:

cp .env.example .env
php artisan key:generate

Después creo la base de datos biblioteca en MySQL y preparo un usuario con permisos sobre ella.

En el archivo .env configuro la conexión:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=biblioteca_user
DB_PASSWORD=TU_CONTRASENA_MYSQL

APP_LOCALE=es
APP_FALLBACK_LOCALE=es

4. Configurar el administrador

Para crear el administrador utilizo AdminUserSeeder. Este archivo obtiene los datos desde las siguientes variables del .env:

ADMIN_NAME="Administrador"
ADMIN_EMAIL="admin@biblioteca.test"
ADMIN_PASSWORD="TU_CONTRASENA_SEGURA"

La contraseña se configura de forma privada y no la incluyo en GitHub.

5. Crear las tablas

Cuando ya tengo configurada la base de datos, ejecuto las migraciones y el seeder:

php artisan migrate --seed

Con esto preparo las tablas y creo el administrador de la aplicación.

6. Preparar Bootstrap

Instalo las dependencias de NPM y compilo los recursos:

npm install
npm run build

7. Ejecutar la aplicación

Para probar el proyecto en un entorno de desarrollo utilizo:

php artisan serve

Normalmente puedo acceder desde http://127.0.0.1:8000.

Administrador de pruebas

Para comprobar el funcionamiento utilizo una cuenta de administrador.

Usuario: Administrador

Correo de referencia: admin@biblioteca.test

Contraseña: la configuro mediante ADMIN_PASSWORD en .env.

No comparto la contraseña real dentro del repositorio.

Rutas principales

Estas son algunas de las rutas que he utilizado:

Ruta

Función

/

Página principal

/login

Inicio de sesión

/admin

Panel del administrador

/autor

Listado de autores

/autor/create

Formulario para añadir autores

/libro

Listado de libros

/libro/create

Formulario para añadir libros

He protegido las rutas de administración con los middleware auth y admin.

Pruebas que he realizado

He comprobado que puedo iniciar sesión como administrador y acceder al panel.

Después he probado el formulario de autores y he conseguido guardar un autor correctamente. También he registrado un libro y he comprobado que puedo relacionarlo con el autor correspondiente.

Durante el desarrollo me encontré con algunos errores en las migraciones y en la estructura de la base de datos. Fui corrigiéndolos hasta conseguir que los registros se guardaran correctamente.

Aplicación en AWS

He desplegado la aplicación en mi instancia EC2, donde utilizo Apache y MySQL.

Se puede acceder desde esta dirección:

https://abraham13host.hopto.org/laraveles/biblioteca/public

Qué queda para próximas fases

En esta primera fase me he centrado en el inicio de sesión y en el registro y consulta de autores y libros.

Todavía no he añadido opciones para editar, eliminar, buscar o filtrar registros. Tampoco he desarrollado un catálogo público ni una API, ya que esas funcionalidades corresponden a fases posteriores.

Seguridad

Para evitar publicar información privada, no incluyo el archivo .env ni las contraseñas reales en GitHub.

También excluyo las carpetas vendor y node_modules, porque sus dependencias se pueden instalar utilizando Composer y NPM.