<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The admin form allows up to 500 chars for summary, but the original column was the
 * default varchar(255) - a 256-500 char summary passed Filament validation and then
 * failed/truncated at the DB layer. Widens the column on installs where the original
 * create migration already ran (new installs get 500 directly from that migration).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ext_kb_articles') && Schema::hasColumn('ext_kb_articles', 'summary')) {
            Schema::table('ext_kb_articles', function (Blueprint $table) {
                $table->string('summary', 500)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ext_kb_articles') && Schema::hasColumn('ext_kb_articles', 'summary')) {
            Schema::table('ext_kb_articles', function (Blueprint $table) {
                $table->string('summary', 255)->nullable()->change();
            });
        }
    }
};
