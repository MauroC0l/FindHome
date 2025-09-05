<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $departments = [
            'Dipartimento di Architettura',
            'Dipartimento di Economia e Management',
            'Dipartimento di Fisica e Scienze della Terra',
            'Dipartimento di Giurisprudenza',
            'Dipartimento di Ingegneria',
            'Dipartimento di Matematica e Informatica',
            'Dipartimento di Studi Umanistici',
            'Facoltà di Medicina, Farmacia e Prevenzione',
        ];



        foreach ($departments as $department) {
            Department::create(['name' => $department]);
        }

    }
}
