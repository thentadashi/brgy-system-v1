<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('household_no', 50)->nullable()->index();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100)->index();
            $table->string('suffix', 20)->nullable();
            $table->string('sex', 20);
            $table->date('birth_date');
            $table->string('civil_status', 30);
            $table->string('contact_number', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('occupation', 150)->nullable();
            $table->string('barangay', 150)->index();
            $table->string('purok', 150)->nullable()->index();
            $table->string('house_no', 50)->nullable();
            $table->string('street', 150)->nullable();
            $table->string('city_municipality', 150);
            $table->string('province', 150);
            $table->string('region', 150);
            $table->string('resident_status', 30)->default('active')->index();
            $table->boolean('voter_status')->default(false);
            $table->boolean('is_head_of_family')->default(false);
            $table->string('emergency_contact_name', 150)->nullable();
            $table->string('emergency_contact_number', 30)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
