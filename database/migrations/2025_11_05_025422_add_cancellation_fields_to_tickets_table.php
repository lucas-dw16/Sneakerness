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
        Schema::table('tickets', function (Blueprint $table) {
            $table->timestamp('geannuleerd_op')->nullable()->after('betaald_op');
            $table->text('annulering_reden')->nullable()->after('geannuleerd_op');
            $table->decimal('totaal_prijs', 10, 2)->default(0.00)->after('prijs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['geannuleerd_op', 'annulering_reden', 'totaal_prijs']);
        });
    }
};
