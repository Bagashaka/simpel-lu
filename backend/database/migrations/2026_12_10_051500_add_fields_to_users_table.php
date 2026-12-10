<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->unique()->after('name');

            $table->enum('peran', [
                'admin',
                'developer',
                'operator'
            ])->default('operator')->after('password');

            $table->foreignId('perangkat_daerah_id')
                ->nullable()
                ->after('peran')
                ->constrained('perangkat_daerah')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['perangkat_daerah_id']);

            $table->dropColumn([
                'username',
                'peran',
                'perangkat_daerah_id'
            ]);
        });
    }
};