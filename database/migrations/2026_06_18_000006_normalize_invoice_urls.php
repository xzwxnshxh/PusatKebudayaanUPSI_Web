<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['appointments', 'rental_records'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                if (!Schema::hasColumn($table, $column)) {
                    continue;
                }

                DB::table($table)
                    ->where($column, 'like', '/storage/invoices/%')
                    ->orderBy('id')
                    ->chunkById(100, function ($rows) use ($table, $column) {
                        foreach ($rows as $row) {
                            DB::table($table)
                                ->where('id', $row->id)
                                ->update([
                                    $column => str_replace('/storage/invoices/', '/invoices/', $row->{$column}),
                                ]);
                        }
                    });
            }
        }
    }

    public function down(): void
    {
        foreach (['appointments', 'rental_records'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            foreach (['invoice_file', 'invoice_url', 'file_url', 'receipt_url'] as $column) {
                if (!Schema::hasColumn($table, $column)) {
                    continue;
                }

                DB::table($table)
                    ->where($column, 'like', '/invoices/%')
                    ->orderBy('id')
                    ->chunkById(100, function ($rows) use ($table, $column) {
                        foreach ($rows as $row) {
                            DB::table($table)
                                ->where('id', $row->id)
                                ->update([
                                    $column => str_replace('/invoices/', '/storage/invoices/', $row->{$column}),
                                ]);
                        }
                    });
            }
        }
    }
};
