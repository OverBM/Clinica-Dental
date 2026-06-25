<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pacientes', 'user_id')) {
            Schema::table('pacientes', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('pacientes', 'user_id')) {
            Schema::table('pacientes', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                // Si quieres restaurar la FK (opcional):
                // $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }
};
