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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['organisator', 'bezoeker'])->default('bezoeker')->after('email');
            $table->boolean('is_actief')->default(true)->after('password');
            $table->text('opmerking')->nullable()->after('is_actief');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_actief', 'opmerking']);
        });
    }
};
