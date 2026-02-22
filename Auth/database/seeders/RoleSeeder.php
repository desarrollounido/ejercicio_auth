<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'nombre_rol' => 'administrador',
                'descripcion_rol' => 'Administrador del sistema con todos los permisos',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre_rol' => 'funcionario',
                'descripcion_rol' => 'Usuario funcional del sistema',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
