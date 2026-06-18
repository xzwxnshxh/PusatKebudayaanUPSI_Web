<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql' || !Schema::hasTable('profiles')) {
            return;
        }

        DB::statement('alter table profiles drop constraint if exists profiles_user_status_check');
        DB::statement("
            alter table profiles
            add constraint profiles_user_status_check
            check (user_status = any (array['Pelajar'::text, 'Staf'::text, 'Orang Luar'::text]))
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql' || !Schema::hasTable('profiles')) {
            return;
        }

        DB::statement('alter table profiles drop constraint if exists profiles_user_status_check');
        DB::statement("
            alter table profiles
            add constraint profiles_user_status_check
            check (user_status = any (array['Pelajar'::text, 'Orang Luar'::text]))
        ");
    }
};
