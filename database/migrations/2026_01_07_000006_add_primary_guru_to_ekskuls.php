<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ekskuls', function (Blueprint $table) {
            $table->foreignId('primary_guru_id')->nullable()->constrained('users')->nullOnDelete()->after('capacity');
        });
    }

    public function down(): void
    {
        Schema::table('ekskuls', function (Blueprint $table) {
            $table->dropForeign(['primary_guru_id']);
            $table->dropColumn('primary_guru_id');
        });
    }
};