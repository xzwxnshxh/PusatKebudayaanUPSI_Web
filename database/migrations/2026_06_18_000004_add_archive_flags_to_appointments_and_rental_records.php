<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                if (!Schema::hasColumn('appointments', 'hidden_from_appointment_management')) {
                    $table->boolean('hidden_from_appointment_management')->default(false)->nullable();
                }

                if (!Schema::hasColumn('appointments', 'hidden_from_appointment_record')) {
                    $table->boolean('hidden_from_appointment_record')->default(false)->nullable();
                }

                if (!Schema::hasColumn('appointments', 'hidden_from_rental_record')) {
                    $table->boolean('hidden_from_rental_record')->default(false)->nullable();
                }

                if (!Schema::hasColumn('appointments', 'user_cleared')) {
                    $table->boolean('user_cleared')->default(false)->nullable();
                }
            });
        }

        if (Schema::hasTable('rental_records')) {
            Schema::table('rental_records', function (Blueprint $table) {
                if (!Schema::hasColumn('rental_records', 'hidden_from_rental_record')) {
                    $table->boolean('hidden_from_rental_record')->default(false)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('rental_records')) {
            Schema::table('rental_records', function (Blueprint $table) {
                if (Schema::hasColumn('rental_records', 'hidden_from_rental_record')) {
                    $table->dropColumn('hidden_from_rental_record');
                }
            });
        }

        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                foreach ([
                    'hidden_from_appointment_management',
                    'hidden_from_appointment_record',
                    'hidden_from_rental_record',
                    'user_cleared',
                ] as $column) {
                    if (Schema::hasColumn('appointments', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
