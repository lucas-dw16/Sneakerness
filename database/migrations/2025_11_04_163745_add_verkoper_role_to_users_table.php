<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Voegt 'verkoper' toe als nieuwe rol optie aan de users table.
     * De applicatie ondersteunt nu 3 rollen:
     * - organisator: Admin die alles kan beheren
     * - verkoper: Kan alleen eigen stands en contactpersonen beheren
     * - bezoeker: Kan tickets kopen en evenementen bekijken
     */
    public function up(): void
    {
        // Wijzig de role enum om 'verkoper' toe te voegen
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('organisator', 'verkoper', 'bezoeker') NOT NULL DEFAULT 'bezoeker'");
    }

    /**
     * Reverse the migrations.
     * 
     * Verwijdert de 'verkoper' rol optie weer (rollback naar 2 rollen)
     */
    public function down(): void
    {
        // Zet eerst alle verkopers terug naar bezoeker
        DB::table('users')->where('role', 'verkoper')->update(['role' => 'bezoeker']);
        
        // Wijzig de enum terug naar alleen organisator en bezoeker
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('organisator', 'bezoeker') NOT NULL DEFAULT 'bezoeker'");
    }
};
