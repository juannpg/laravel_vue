<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Crear tabla roles
        Schema::create('roles', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary(); // 0 o 1
            $table->string('nombre');
            $table->timestamps();
        });

        // 2. Insertar roles por defecto
        DB::table('roles')->insert([
            ['id' => 0, 'nombre' => 'User', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1, 'nombre' => 'Admin', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Añadir columna rol a users
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('rol')->default(0)->after('password');
            $table->foreign('rol')->references('id')->on('roles');
        });

        // 4. Crear usuario admin
        DB::table('users')->insert([
            'name' => 'admin1234',
            'email' => 'admin1234@admin.com',
            'password' => Hash::make('admin1234'),
            'rol' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Crear proyecto admin
        DB::table('proyectos')->insert([
            'nombre' => 'proyecto admin',
            'fecha_creacion' => now()->format('Y-m-d'),
            'descripcion' => 'Este proyecto solo es visible para administradores.',
            'encargado' => 'admin1234',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rol']);
            $table->dropColumn('rol');
        });
        Schema::dropIfExists('roles');
        
        DB::table('proyectos')->where('nombre', 'proyecto admin')->delete();
    }
};
