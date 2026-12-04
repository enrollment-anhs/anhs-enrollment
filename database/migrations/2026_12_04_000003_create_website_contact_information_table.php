<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_contact_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_contact_id')->constrained('website_contacts')->cascadeOnDelete();
            $table->text('information');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        DB::table('website_contacts')->orderBy('id')->each(function (object $contact): void {
            if (filled($contact->contact_information)) {
                DB::table('website_contact_information')->insert([
                    'website_contact_id' => $contact->id,
                    'information' => $contact->contact_information,
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_contact_information');
    }
};
