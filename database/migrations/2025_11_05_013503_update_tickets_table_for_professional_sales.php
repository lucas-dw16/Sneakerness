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
            // Remove old columns that don't fit the new model
            $table->dropForeign(['prijs_id']);
            $table->dropColumn(['prijs_id', 'aantal_tickets', 'datum']);
            
            // Add new professional ticketing columns
            $table->decimal('prijs', 10, 2)->nullable()->after('evenement_id');
            $table->integer('aantal')->default(1)->after('prijs');
            
            $table->enum('status', ['wacht_op_betaling', 'betaald', 'actief', 'geannuleerd'])
                ->default('actief')
                ->after('aantal');
            
            $table->string('tijdslot')->nullable()->after('status');
            $table->string('betaling_methode')->nullable()->after('tijdslot'); // ideal, creditcard, cash, etc
            $table->string('transactie_id')->nullable()->after('betaling_methode');
            $table->timestamp('betaald_op')->nullable()->after('transactie_id');
            
            $table->text('interne_notitie')->nullable()->after('opmerking');
            $table->boolean('bevestigingsmail_verstuurd')->default(false)->after('interne_notitie');
            
            // Add indexes for performance
            $table->index('status');
            $table->index(['evenement_id', 'status']);
            $table->index('bezoeker_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Restore old structure
            $table->foreignId('prijs_id')->constrained('prijzen')->onDelete('cascade');
            $table->integer('aantal_tickets');
            $table->date('datum');
            
            // Remove new columns
            $table->dropColumn([
                'prijs',
                'aantal',
                'status',
                'tijdslot',
                'betaling_methode',
                'transactie_id',
                'betaald_op',
                'interne_notitie',
                'bevestigingsmail_verstuurd'
            ]);
            
            $table->dropIndex(['status']);
            $table->dropIndex(['evenement_id', 'status']);
            $table->dropIndex(['bezoeker_id']);
        });
    }
};
