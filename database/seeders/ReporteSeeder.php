<?php

namespace Database\Seeders;

use App\Models\Reporte;
use App\Models\ReporteLike;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReporteSeeder extends Seeder
{
    /**
     * Seed sample reports with images and likes.
     */
    public function run(): void
    {
        // Get users for creating reports
        $ciudadano = User::where('tipo_usuario', 'ciudadano')->first();
        $admin = User::where('tipo_usuario', 'admin')->first();
        
        if (!$ciudadano) {
            $this->command->warn('No citizen user found. Run DatabaseSeeder first.');
            return;
        }

        // Create additional test users for variety
        $users = collect([$ciudadano]);
        
        $testUsers = [
            ['nombre' => 'María', 'apellidoP' => 'González', 'apellidoM' => 'López', 'correo' => 'maria@test.com'],
            ['nombre' => 'Carlos', 'apellidoP' => 'Rodríguez', 'apellidoM' => 'Sánchez', 'correo' => 'carlos@test.com'],
            ['nombre' => 'Ana', 'apellidoP' => 'Martínez', 'apellidoM' => 'Pérez', 'correo' => 'ana@test.com'],
        ];

        foreach ($testUsers as $userData) {
            $user = User::firstOrCreate(
                ['correo' => $userData['correo']],
                array_merge($userData, [
                    'password' => bcrypt('test123'),
                    'tipo_usuario' => 'ciudadano',
                    'email_verified_at' => now(),
                ])
            );
            $users->push($user);
        }

        // Sample reports with internet images
        $reportes = [
            [
                'titulo' => 'Bache peligroso en la entrada del mercado',
                'descripcion' => 'Hay un bache de aproximadamente 50cm de profundidad en la entrada principal del mercado central. Varios vehículos ya han sufrido daños y es un peligro para los peatones, especialmente en la noche cuando no se ve bien. Solicito reparación urgente.',
                'categoria_id' => 1,
                'zona_id' => 3,
                'estado' => 'aprobado',
                'fotos_url' => ['https://images.unsplash.com/photo-1515162816999-48c3f64293f2?w=800'],
                'likes' => 45,
                'dislikes' => 3,
            ],
            [
                'titulo' => 'Falta de alumbrado público en Km 14',
                'descripcion' => 'La zona del Km 14 no tiene iluminación desde hace 3 meses. Los vecinos tenemos miedo de salir de noche porque ha habido varios asaltos. Ya hemos reportado antes pero no hemos tenido respuesta.',
                'categoria_id' => 6,
                'zona_id' => 1,
                'estado' => 'aprobado',
                'fotos_url' => ['https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800'],
                'likes' => 128,
                'dislikes' => 5,
            ],
            [
                'titulo' => 'Acumulación de basura en esquina de la iglesia',
                'descripcion' => 'Desde hace 2 semanas no pasa el camión de basura por esta zona. La basura se está acumulando y genera mal olor y moscas. Los niños de la escuela cercana tienen que pasar por ahí todos los días.',
                'categoria_id' => 8,
                'zona_id' => 2,
                'estado' => 'aprobado',
                'fotos_url' => ['https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=800'],
                'likes' => 67,
                'dislikes' => 2,
            ],
            [
                'titulo' => 'Propaganda electoral ilegal en zona escolar',
                'descripcion' => 'Han colocado propaganda electoral de un partido político justo frente a la escuela primaria. Esto está prohibido por ley. Las pancartas están atadas a los postes de luz y árboles.',
                'categoria_id' => 1,
                'zona_id' => 4,
                'estado' => 'aprobado',
                'fotos_url' => ['https://images.unsplash.com/photo-1494587351196-bbf5f29cff42?w=800'],
                'likes' => 89,
                'dislikes' => 12,
            ],
            [
                'titulo' => 'Semáforo dañado en cruce principal',
                'descripcion' => 'El semáforo del cruce de la avenida principal con la calle 5 no funciona desde el sábado. Ha habido varios accidentes menores y la situación es muy peligrosa en horas pico.',
                'categoria_id' => 5,
                'zona_id' => 3,
                'estado' => 'aprobado',
                'fotos_url' => ['https://images.unsplash.com/photo-1518791841217-8f162f1e1131?w=800'],
                'likes' => 156,
                'dislikes' => 4,
            ],
            [
                'titulo' => 'Agua potable con mal olor',
                'descripcion' => 'El agua que sale de las cañerías tiene un olor extraño desde hace una semana. Varios vecinos han reportado malestar estomacal. Necesitamos que revisen la calidad del agua.',
                'categoria_id' => 8,
                'zona_id' => 5,
                'estado' => 'aprobado',
                'fotos_url' => [],
                'likes' => 203,
                'dislikes' => 8,
            ],
            [
                'titulo' => 'Parque abandonado necesita mantenimiento',
                'descripcion' => 'El parque del barrio está completamente abandonado. Los juegos están rotos y son peligrosos para los niños. El césped está muy alto y hay basura acumulada. Era un lindo lugar para las familias.',
                'categoria_id' => 6,
                'zona_id' => 1,
                'estado' => 'aprobado',
                'fotos_url' => ['https://images.unsplash.com/photo-1558618047-f4b511e30c3c?w=800'],
                'likes' => 78,
                'dislikes' => 1,
            ],
            [
                'titulo' => 'Inundación en calle después de lluvia',
                'descripcion' => 'Cada vez que llueve, la calle 8 se inunda completamente porque los desagües están tapados. El agua entra a las casas y hemos perdido muebles y electrodomésticos. Necesitamos limpieza de alcantarillas.',
                'categoria_id' => 8,
                'zona_id' => 2,
                'estado' => 'aprobado',
                'fotos_url' => ['https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?w=800'],
                'likes' => 112,
                'dislikes' => 3,
            ],
            [
                'titulo' => 'Venta de votos reportada en distrito 3',
                'descripcion' => 'He sido testigo de personas ofreciendo dinero a cambio de votos en la plaza del distrito 3. Tienen una mesa improvisada y están registrando a las personas. Esto es un delito electoral grave.',
                'categoria_id' => 2,
                'zona_id' => 3,
                'estado' => 'pendiente',
                'fotos_url' => [],
                'likes' => 0,
                'dislikes' => 0,
            ],
            [
                'titulo' => 'Intimidación a votantes en casilla 45',
                'descripcion' => 'En la casilla 45 hay personas identificadas con un partido que están intimidando a los votantes. No dejan votar tranquilamente y preguntan por quién van a votar.',
                'categoria_id' => 3,
                'zona_id' => 4,
                'estado' => 'pendiente',
                'fotos_url' => [],
                'likes' => 0,
                'dislikes' => 0,
            ],
        ];

        foreach ($reportes as $index => $data) {
            $user = $users[$index % $users->count()];
            
            $reporte = Reporte::create([
                'titulo' => $data['titulo'],
                'descripcion' => $data['descripcion'],
                'categoria_id' => $data['categoria_id'],
                'zona_id' => $data['zona_id'],
                'estado' => $data['estado'],
                'fotos_url' => $data['fotos_url'],
                'fecha' => now()->subDays(rand(1, 30)),
                'user_id' => $user->id,
                'moderador_id' => $data['estado'] === 'aprobado' ? ($admin?->id) : null,
                'fecha_moderacion' => $data['estado'] === 'aprobado' ? now()->subDays(rand(1, 7)) : null,
            ]);

            // Create likes/dislikes for approved reports
            if ($data['estado'] === 'aprobado') {
                // Shuffle users and use them sequentially to avoid duplicates
                $shuffledUsers = $users->shuffle();
                $userIndex = 0;
                $usedUserIds = [];

                // Generate likes
                $likesCount = min($data['likes'], $users->count());
                for ($i = 0; $i < $likesCount; $i++) {
                    $userId = $shuffledUsers[$userIndex % $shuffledUsers->count()]->id;
                    if (!in_array($userId, $usedUserIds)) {
                        ReporteLike::firstOrCreate([
                            'reporte_id' => $reporte->id,
                            'user_id' => $userId,
                        ], [
                            'tipo' => 1,
                        ]);
                        $usedUserIds[] = $userId;
                    }
                    $userIndex++;
                }

                // Generate dislikes from remaining users
                $dislikesCount = min($data['dislikes'], $users->count() - count($usedUserIds));
                for ($i = 0; $i < $dislikesCount; $i++) {
                    $userId = $shuffledUsers[$userIndex % $shuffledUsers->count()]->id;
                    if (!in_array($userId, $usedUserIds)) {
                        ReporteLike::firstOrCreate([
                            'reporte_id' => $reporte->id,
                            'user_id' => $userId,
                        ], [
                            'tipo' => -1,
                        ]);
                        $usedUserIds[] = $userId;
                    }
                    $userIndex++;
                }
            }
        }

        $this->command->info('✅ ReporteSeeder completado:');
        $this->command->info('   - ' . count($reportes) . ' reportes creados');
        $this->command->info('   - 3 usuarios adicionales de prueba creados');
    }
}
