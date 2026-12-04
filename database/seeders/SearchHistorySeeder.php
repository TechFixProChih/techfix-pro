<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class SearchHistorySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where(
            'email',
            'demo@techfixpro.com'
        )->firstOrFail();

        DB::table('search_histories')->insert([
            [
                'user_id' => $user->id,
                'search_term' => 'Mantenimiento de PC',
                'results_count' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'search_term' => 'Cómo limpiar una computadora',
                'results_count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
