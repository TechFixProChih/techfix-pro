<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contact_messages')->insert([
            [
                'name' => 'Carlos Ramirez',
                'email' => 'carlos@example.com',
                'subject' => 'Mantenimiento de computadora',
                'message' => 'Necesito información sobre mantenimiento preventivo.',
                'status' => 'pendiente',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Maria Lopez',
                'email' => 'maria@example.com',
                'subject' => 'Problema con mi equipo',
                'message' => 'Mi computadora presenta problemas de rendimiento.',
                'status' => 'respondido',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
