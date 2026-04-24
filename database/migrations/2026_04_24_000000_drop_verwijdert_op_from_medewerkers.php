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
        if (Schema::hasColumn('medewerkers', 'verwijdert_op')) {
            Schema::table('medewerkers', function (Blueprint $table) {
                $table->dropColumn('verwijdert_op');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('medewerkers', 'verwijdert_op')) {
            Schema::table('medewerkers', function (Blueprint $table) {
                $table->timestamp('verwijdert_op')->nullable();
            });
        }
    }
};
