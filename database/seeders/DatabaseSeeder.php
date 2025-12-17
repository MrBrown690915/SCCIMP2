<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Local;
use App\Models\Empresa;
use App\Models\Historico;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
    //    $this->call(PermissionSeeder::class);
        $this->call(CategoriaSeeder::class);
        $this->call(MedidaSeeder::class);
        $this->call(ProductoSeeder::class);
    //    $this->call(PersonaSeeder::class);
        $this->call(TarifaSeeder::class);

        Empresa::create([
            'nombre' => 'Empresa de Correos Artemisa',
            'nit' => '22700',
            'email' => 'direccion@art.correos.cu',
        ]);

        Local::create([
            'nombre' => 'Direccion de Comunicaciones',
            'cp' => '33800',
            'email' => 'carlos.mc@art.correos.cu',
            'cimp' => 0,
            'empresa_id' => '1',
        ]);

        Local::create([
            'nombre' => 'Direccion Comercial',
            'cp' => '33801',
            'email' => 'comecial@art.correos.cu',
            'cimp' => 0,
            'empresa_id' => '1',
        ]);

        Local::create([
            'nombre' => 'Centro de Impresión Artemisa',
            'cp' => '33900',
            'email' => 'ci-art@art.correos.cu',
            'cimp' => 1,
            'pventa' => 1,
            'empresa_id' => '1',
        ]);

        Local::create([
            'nombre' => 'Centro de Impresión Alquizar',
            'cp' => '34900',
            'email' => 'ci-alq@art.correos.cu',
            'cimp' => 1,
            'empresa_id' => '1',
        ]);

        Local::create([
            'nombre' => 'Centro de Impresión San Antonio',
            'cp' => '34500',
            'email' => 'ci-sab@art.correos.cu',
            'cimp' => 1,
            'pventa' => 1,
            'empresa_id' => '1',
        ]);

        Local::create([
            'nombre' => 'Estanquillo Empresa',
            'cp' => '33702',
            'email' => 'est@art.correos.cu',
            'pventa' => 1,
            'empresa_id' => '1',
        ]);

        User::create([
            'ci' => '69091510403',
            'name' => 'Carlos Moreno Collado',
            'email' => 'admin@art.correos.cu',
            'password' => Hash::make('admin123'),
            'local_id' => '1',
            'empresa_id' => '1',
        ])->assignRole('ADMINISTRADOR');

        User::create([
            'ci' => '77091510403',
            'name' => 'Comercial',
            'email' => 'comercial@art.correos.cu',
            'password' => Hash::make('123456789'),
            'local_id' => '2',
            'empresa_id' => '1',
        ])->assignRole('COMERCIAL');

        User::create([
            'ci' => '69094410403',
            'name' => 'Operador Artemisa',
            'email' => 'op-art@art.correos.cu',
            'password' => Hash::make('123456'),
            'local_id' => '3',
            'empresa_id' => '1',
        ])->assignRole('OPERADOR');

        User::create([
            'ci' => '69091558403',
            'name' => 'Operador Alquizar',
            'email' => 'op-alq@art.correos.cu',
            'password' => Hash::make('123456'),
            'local_id' => '4',
            'empresa_id' => '1',
        ])->assignRole('OPERADOR');

        User::create([
            'ci' => '69091510903',
            'name' => 'Operador SAB',
            'email' => 'op-sab@art.correos.cu',
            'password' => Hash::make('123456'),
            'local_id' => '5',
            'empresa_id' => '1',
        ])->assignRole('OPERADOR');

        // // Crear el permiso si no existe
        // $permission = Permission::firstOrCreate([
        //     'name' => 'ASIGNAR ROLES Y PERMISOS'
        // ]);

        // // Crear el rol ADMINISTRADOR si no existe
        // $adminRole = Role::firstOrCreate([
        //     'name' => 'ADMINISTRADOR'
        // ]);

        // // Asignar el permiso al rol
        // $adminRole->givePermissionTo($permission);

        Historico::factory(100)->create();

        $this->command->info('Se han creado los roles');
        $this->command->info('Se han creado los permisos');
        $this->command->info('Se ha llenado la tabla Categorias con datos reales');
        $this->command->info('Se ha llenado la tabla Medidas con datos reales');
        $this->command->info('Se ha llenado la tabla Productos con datos de Prueba, el COMERCIAL DEBE MODIFICARLOS');
        $this->command->info('El COMERCIAL DEBE LLENAR LA TABLA DE USUARIOS Y PROVEHEDORES');
        $this->command->info('Se ha llenado la tabla Empresa con datos de Prueba, el ADMINISTRADOR DEBE MODIFICARLOS');
        $this->command->info('Se ha llenado la tabla Locales con datos de Prueba, el ADMINISTRADOR DEBE MODIFICARLOS');
        $this->command->info('Se ha llenado la tabla Tarifas con datos reales');
        $this->command->info('Se ha llenado la tabla Usuarios con datos de Prueba y sus Roles Correspondientes');
        $this->command->info('Se asignaron los Permisos a todos los roles, solo el ADMINISTRADOR puede modificarlos');
        $this->command->info('-------------------------------------------');
        $this->command->info('-------------------------------------------');
        $this->command->info('su Usuario es admin@art.correos.cu y clave admin123');
        $this->command->info('Usted es ahora el ADMINISTRADOR del sistema y debe ajustar los datos a su entidad');
        $this->command->info('--------------------------------------------');
        $this->command->info('--------------------------------------------');
        $this->command->info('Espero que disfrute del programa, "EL AUTOR"');
    }
}
