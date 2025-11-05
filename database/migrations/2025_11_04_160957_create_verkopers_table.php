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
        Schema::create('verkopers', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->boolean('speciale_status')->default(false);
            $table->string('verkoopt_soort');
            $table->enum('stand_type', ['A', 'AA', 'AA+']);
            $table->enum('dagen', ['Een', 'Twee']);
            $table->string('logo')->nullable();
            $table->boolean('is_actief')->default(true);
            $table->text('opmerking')->nullable();
            $table->timestamp('datum_aangemaakt')->useCurrent();
            $table->timestamp('datum_gewijzigd')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verkopers');
    }
};
