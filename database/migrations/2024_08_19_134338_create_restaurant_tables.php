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
        Schema::create('rollen', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('gebruikers', function (Blueprint $table) {
            $table->string('gebruikersnaam')->primary();
            $table->unsignedBigInteger('rol')->nullable();
            $table->string('wachtwoord');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('medewerkers', function (Blueprint $table) {
            $table->id();
            $table->string('gebruikersnaam')->nullable();
            $table->string('voornaam');
            $table->string('tussenvoegsel')->nullable();
            $table->string('achternaam');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
            $table->timestamp('verwijdert_op')->nullable();
        });

        Schema::create('tafels', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('capiciteit');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('tafels_heeft_medewerkers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tafel');
            $table->unsignedBigInteger('medewerker');
            $table->date('datum');
        });

        Schema::create('bestelling_status', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->timestamps();
        });

        Schema::create('bestellingen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('status')->nullable();
            $table->unsignedBigInteger('tafel_nummer')->nullable();
            $table->unsignedInteger('ronde')->default(1);
            $table->dateTime('datum');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('klanten', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bestelling')->nullable();
            $table->string('voornaam');
            $table->string('tussenvoegsel');
            $table->string('achternaam');
            $table->date('geboortedatum')->nullable();
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('aanbiedingen', function (Blueprint $table) {
            $table->id();
            $table->decimal('korting_percentage', 5, 2);
            $table->date('begin_datum');
            $table->date('eind_datum');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('gerecht_soort', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('gerechten', function (Blueprint $table) {
            $table->id();
            $table->string('nummer')->unique();
            $table->unsignedBigInteger('soort')->nullable();
            $table->unsignedBigInteger('aanbieding')->nullable();
            $table->string('naam');
            $table->decimal('prijs', 8, 2);
            $table->text('beschrijving')->nullable();
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('gerechten_heeft_bestellingen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bestelling');
            $table->unsignedBigInteger('gerecht');
            $table->string('rijst_soort')->nullable();
            $table->unsignedInteger('deel')->default(1);
            $table->text('opmerkingen')->nullable();
        });

        Schema::create('cocktails', function (Blueprint $table) {
            $table->id();
            $table->string('naam');
            $table->string('afbeelding')->nullable();
            $table->decimal('prijs', 8, 2);
            $table->text('beschrijving')->nullable();
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('cocktails_heeft_bestellingen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cocktails');
            $table->unsignedBigInteger('bestelling');
        });

        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->string('menunummer')->nullable();
            $table->string('menu_toevoeging')->nullable();
            $table->string('naam');
            $table->decimal('price', 8, 2);
            $table->string('soortgerecht')->nullable();
            $table->text('beschrijving')->nullable();
        });

        Schema::create('vragen', function (Blueprint $table) {
            $table->id();
            $table->text('vraag');
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });

        Schema::create('antwoorden', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('klant');
            $table->unsignedBigInteger('vraag');
            $table->text('antwoord')->nullable();
            $table->timestamp('aangemaakt_op')->nullable();
            $table->timestamp('gewijzigd_op')->nullable();
            $table->timestamp('verwijderd_op')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antwoorden');
        Schema::dropIfExists('vragen');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('cocktails_heeft_bestellingen');
        Schema::dropIfExists('cocktails');
        Schema::dropIfExists('gerechten_heeft_bestellingen');
        Schema::dropIfExists('gerechten');
        Schema::dropIfExists('gerecht_soort');
        Schema::dropIfExists('aanbiedingen');
        Schema::dropIfExists('klanten');
        Schema::dropIfExists('bestellingen');
        Schema::dropIfExists('bestelling_status');
        Schema::dropIfExists('tafels_heeft_medewerkers');
        Schema::dropIfExists('tafels');
        Schema::dropIfExists('medewerkers');
        Schema::dropIfExists('gebruikers');
        Schema::dropIfExists('rollen');
    }
};
