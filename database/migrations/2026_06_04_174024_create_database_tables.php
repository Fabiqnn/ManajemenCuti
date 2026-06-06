<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_user', function (Blueprint $table) {
            $table->id();
            $table->string('username', 25)->nullable();
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->enum('provider', ['google', 'password']);
            $table->enum('role', ['admin', 'employee']);
            $table->integer('jatah_cuti')->default(12);
            $table->timestamps();
        });

        Schema::create('table_pengajuan_cuti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelapor')->constrained('table_user');
            $table->enum('status', ['pending', 'approved', 'declined'])->default('pending');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->string('file_path', 512);
            $table->foreignId('id_admin')->nullable()->constrained('table_user');
            $table->text('admin_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_pengajuan_cuti');
        Schema::dropIfExists('table_user');
    }
};
