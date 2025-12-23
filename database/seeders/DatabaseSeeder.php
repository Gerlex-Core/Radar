<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Zona;
use App\Models\Ciudadano;
use App\Models\Administrador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear categorías de reportes (sin emojis, usar iconos SVG en el frontend)
        $categorias = [
            ['descripcion' => 'Propaganda ilegal', 'color' => '#ef4444', 'icono' => 'megaphone'],
            ['descripcion' => 'Compra de votos', 'color' => '#f59e0b', 'icono' => 'currency'],
            ['descripcion' => 'Intimidación de votantes', 'color' => '#dc2626', 'icono' => 'warning'],
            ['descripcion' => 'Irregularidades en casilla', 'color' => '#8b5cf6', 'icono' => 'clipboard'],
            ['descripcion' => 'Violencia electoral', 'color' => '#b91c1c', 'icono' => 'alert'],
            ['descripcion' => 'Uso indebido de recursos públicos', 'color' => '#0891b2', 'icono' => 'building'],
            ['descripcion' => 'Desinformación', 'color' => '#6366f1', 'icono' => 'document'],
            ['descripcion' => 'Otro', 'color' => '#64748b', 'icono' => 'dots'],
        ];

        foreach ($categorias as $cat) {
            Categoria::create($cat);
        }

        // Crear zonas de ejemplo
        $zonas = [
            ['descripcion' => 'Zona Norte', 'latitud' => 19.5, 'longitud' => -99.1],
            ['descripcion' => 'Zona Sur', 'latitud' => 19.3, 'longitud' => -99.1],
            ['descripcion' => 'Zona Centro', 'latitud' => 19.4, 'longitud' => -99.15],
            ['descripcion' => 'Zona Este', 'latitud' => 19.4, 'longitud' => -99.0],
            ['descripcion' => 'Zona Oeste', 'latitud' => 19.4, 'longitud' => -99.2],
        ];

        foreach ($zonas as $zona) {
            Zona::create($zona);
        }

        // Crear usuario administrador
        $admin = User::create([
            'nombre' => 'Administrador',
            'apellidoP' => 'Sistema',
            'apellidoM' => '',
            'correo' => 'admin@elecciones.gob',
            'password' => Hash::make('admin123'),
            'tipo_usuario' => 'admin',
            'email_verified_at' => now(),
        ]);

        Administrador::create([
            'user_id' => $admin->id,
            'zona_encargada' => 1,
            'cargo' => 'Administrador General',
        ]);

        // Crear usuario moderador
        $moderador = User::create([
            'nombre' => 'Moderador',
            'apellidoP' => 'Prueba',
            'apellidoM' => '',
            'correo' => 'moderador@elecciones.gob',
            'password' => Hash::make('mod123'),
            'tipo_usuario' => 'moderador',
            'email_verified_at' => now(),
        ]);

        Administrador::create([
            'user_id' => $moderador->id,
            'zona_encargada' => 2,
            'cargo' => 'Moderador de Contenido',
        ]);

        // Crear usuario ciudadano de prueba
        $ciudadano = User::create([
            'nombre' => 'Juan',
            'apellidoP' => 'Pérez',
            'apellidoM' => 'García',
            'correo' => 'ciudadano@test.com',
            'password' => Hash::make('test123'),
            'tipo_usuario' => 'ciudadano',
            'email_verified_at' => now(),
        ]);

        Ciudadano::create([
            'user_id' => $ciudadano->id,
            'zona_id' => 1,
        ]);

        $this->command->info('✅ Seeder completado:');
        $this->command->info('   - 8 categorías creadas');
        $this->command->info('   - 5 zonas creadas');
        $this->command->info('   - Admin: admin@elecciones.gob / admin123');
        $this->command->info('   - Moderador: moderador@elecciones.gob / mod123');
        $this->command->info('   - Ciudadano: ciudadano@test.com / test123');

        // Seed sample reports
        $this->call(ReporteSeeder::class);
    }
}
