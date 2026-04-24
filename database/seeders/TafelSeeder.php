<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tafel;

class TafelSeeder extends Seeder
{
    public function run()
    {
        $activeTables = Tafel::whereNull('verwijderd_op')->orderBy('id')->get();
        $activeTableIds = [];

        foreach ([8, 8, 6, 6, 6, 4, 4, 4, 4, 4, 2, 2, 2, 2] as $index => $capacity) {
            $tafel = $activeTables->get($index) ?? new Tafel();
            $tafel->capiciteit = $capacity;
            $tafel->verwijderd_op = null;
            $tafel->save();

            $activeTableIds[] = $tafel->id;
        }

        Tafel::whereNull('verwijderd_op')
            ->whereNotIn('id', $activeTableIds)
            ->update([
                'gewijzigd_op' => now(),
                'verwijderd_op' => now(),
            ]);
    }
}
