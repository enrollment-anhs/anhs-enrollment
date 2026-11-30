<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('document_types')->where('slug', 'form_137')->update(['name' => 'Form 137 / Report Card']);
    }

    public function down(): void
    {
        DB::table('document_types')->where('slug', 'form_137')->update(['name' => 'Form 137 / SF9']);
    }
};
