# Refugio

CRUD de animales en Laravel. Es el proyecto que armamos en la **clase 10** de
IIP323W (Tecnologías y Aplicaciones Web y Móviles, UDD), y el código de acá es el
mismo que sale en las diapositivas.

Son siete rutas: listar, mostrar el formulario, guardar, editar, actualizar,
adoptar y eliminar.

## Para hacerlo andar

Necesitas PHP 8.2 o más nuevo, Composer y Node.

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

composer run dev
```

El sitio queda en http://localhost:8000. Ojo con la última línea: `composer run
dev` levanta el servidor de PHP y Vite al mismo tiempo. Si corres solo
`php artisan serve`, la página aparece sin ningún estilo.

El `--seed` deja los tres animales de las diapositivas (Firulais, Michi y Lola)
para que el refugio no parta vacío.

Si prefieres el atajo, el proyecto trae un script que hace todo lo de arriba
menos el seeder:

```bash
composer run setup
php artisan db:seed
composer run dev
```

## Los archivos del refugio

| Archivo | Qué hace |
| --- | --- |
| `database/migrations/2026_07_31_105744_create_animales_table.php` | Describe la tabla `animales`: una línea por columna. |
| `app/Models/Animal.php` | El modelo. Las dos líneas de adentro son `$table` (porque el pluralizador de Laravel es inglés y deduciría `animals`) y `$fillable`. |
| `app/Http/Controllers/AnimalController.php` | Un método por ruta: `index`, `create`, `store`, `edit`, `update`, `adoptar` y `destroy`. |
| `routes/web.php` | Las siete rutas, escritas una por una. |
| `resources/views/layouts/app.blade.php` | El marco que comparten todas las páginas, de la clase 9. Acá vive el mensaje verde de confirmación. |
| `resources/views/animales/index.blade.php` | La lista. |
| `resources/views/animales/crear.blade.php` | El formulario para agregar. |
| `resources/views/animales/editar.blade.php` | El formulario para editar. |

La fecha en el nombre de la migración es la del día en que se grabó este
proyecto. Cuando la crees tú con `php artisan make:migration
create_animales_table`, va a llevar la fecha de ese momento, y está bien: ese
número solo sirve para ordenarlas.

## Las siete rutas

```
$ php artisan route:list --path=animales

 GET|HEAD animales .. animales.index › AnimalController@index
 POST animales .. animales.store › AnimalController@store
 GET|HEAD animales/crear .. animales.create › AnimalController@create
 PUT animales/{animal} .. animales.update › AnimalController@update
 DELETE animales/{animal} .. animales.destroy › AnimalController@destroy
 PATCH animales/{animal}/adoptar .. animales.adoptar › AnimalController@adoptar
 GET|HEAD animales/{animal}/editar .. animales.edit › AnimalController@edit

 Showing [7] routes
```

Existe un atajo, `Route::resource('animales', AnimalController::class)`, que
declara seis de ellas en una sola línea. Acá van escritas a mano a propósito,
para ver qué hay adentro. La séptima, `adoptar`, igual iría aparte: no es una de
las seis del CRUD.
