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
        // Skip - deze migratie is niet meer nodig
        // user_id voor verkopers wordt gedaan in 2025_11_05_040000_add_user_id_to_verkopers_table
        // bezoekers gebruikt email in plaats van user_id
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Skip
    }
};
