<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nim')->unique()->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('pondok')->nullable(); // kalau ada yang tidak mondok
            $table->string('prodi')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_whatsapp')->nullable();
            $table->enum('role', ['admin', 'anggota'])->default('anggota');
            $table->boolean('status_aktif')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // // Admin
        User::create([
            'name' => 'Admin Paduan Suara',
            'email' => 'admin@ukmps.com',
            'password' => Hash::make('admin1234'),
            'no_whatsapp' => '081234567890',
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        // // Anggota/User biasa
        // User::create([
        //     'name' => 'Anggota Pertama',
        //     'email' => 'anggota1@ukmps.com',
        //     'password' => Hash::make('anggota1234'),
        //     'no_whatsapp' => '089876543210',
        //     'role' => 'anggota',
        //     'status_aktif' => true,
        // ]);

        User::create([
            'name' => 'Person 1',
            'email' => 'person@ukmps.com',
            'nim' => 'IST210992',
            'password' => Hash::make('password'),
            'pondok' => 'Latee',
            'no_whatsapp' => '081249356051',
            'prodi' => 'Teknologi Informasi',
            'fakultas' => 'Teknik',
            'alamat' => 'Sumenep',
            'role' => 'anggota',
            'status_aktif' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
