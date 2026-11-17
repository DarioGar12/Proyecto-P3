<?php

namespace Database\Seeders;

use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SolicitudSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cliente = User::where('email', 'cliente@demo.test')->firstOrFail();

        Solicitud::firstOrCreate(
            [
                'user_id' => $cliente->id,
                'asunto' => 'Consulta de servicio',
            ],
            [
                'descripcion' => 'Quisiera recibir información sobre los servicios disponibles.',
                'estado' => 'pendiente',
            ],
        );
    }
}
