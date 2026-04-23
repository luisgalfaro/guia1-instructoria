<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::factory()->create([
            'first_name' => 'Alejandro',
            'last_name' => 'Rivas',
            'email' => 'alejandro@test.com',
            'telefono' => '12345678',
        ]);

        User::factory(10)->create();

        // Categorias
        $catFic = \App\Models\Categoria::create(['nombre' => 'Ficción']);
        $catCie = \App\Models\Categoria::create(['nombre' => 'Ciencia']);
        $catHis = \App\Models\Categoria::create(['nombre' => 'Historia']);

        // Autores
        $autor1 = \App\Models\Autor::create(['nombre' => 'Gabriel García Márquez']);
        $autor2 = \App\Models\Autor::create(['nombre' => 'Stephen Hawking']);
        $autor3 = \App\Models\Autor::create(['nombre' => 'Yuval Noah Harari']);

        // Libros
        $libro1 = \App\Models\Libro::create([
            'titulo' => 'Cien años de soledad',
            'año_publicacion' => 1967,
            'id_categoria' => $catFic->id
        ]);
        $libro1->autores()->attach($autor1->id);

        $libro2 = \App\Models\Libro::create([
            'titulo' => 'Breve historia del tiempo',
            'año_publicacion' => 1988,
            'id_categoria' => $catCie->id
        ]);
        $libro2->autores()->attach($autor2->id);

        $libro3 = \App\Models\Libro::create([
            'titulo' => 'Sapiens: De animales a dioses',
            'año_publicacion' => 2011,
            'id_categoria' => $catHis->id
        ]);
        $libro3->autores()->attach($autor3->id);

        // Préstamo
        $prestamo = \App\Models\Prestamo::create([
            'id_usuario' => $user->id,
            'fecha_prestamo' => now()->toDateString(),
            'fecha_devolucion' => now()->addDays(7)->toDateString(),
        ]);

        \App\Models\DetallePrestamo::create([
            'id_prestamo' => $prestamo->id,
            'id_libro' => $libro1->id,
        ]);
        \App\Models\DetallePrestamo::create([
            'id_prestamo' => $prestamo->id,
            'id_libro' => $libro2->id,
        ]);
    }
}
