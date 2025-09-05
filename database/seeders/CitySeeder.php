<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cities;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $citta = [
        'Argenta',
        'Bondeno',	
        'Cento',
        'Codigoro',
        'Comacchio',
        'Copparo',
        'Ferrara',
        'Fiscaglia',
        'Goro',
        'Jolanda di Savoia',
        'Lagosanto',
        'Masi Torello',
        'Mesola',
        'Ostellato',
        'Poggio Renatico',
        'Portomaggiore',
        'Riva del Po',
        'Rovigo',
        'Terre del Reno',
        'Tresignana',
        'Vigarano Mainarda',
        'Voghiera',
       ];

         foreach ($citta as $citta) {
              Cities::create([
                'name' => $citta,
              ]);
         }
    }
}
