<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('appointments')) {
            return;
        }

        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'hidden_from_client_status')) {
                $table->boolean('hidden_from_client_status')->default(false)->nullable();
            }

            if (!Schema::hasColumn('appointments', 'hidden_from_client_records')) {
                $table->boolean('hidden_from_client_records')->default(false)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('appointments')) {
            return;
        }

        Schema::table('appointments', function (Blueprint $table) {
            foreach (['hidden_from_client_status', 'hidden_from_client_records'] as $column) {
                if (Schema::hasColumn('appointments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
