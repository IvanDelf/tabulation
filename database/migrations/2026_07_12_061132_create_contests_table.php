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
        Schema::create('contests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('single');
            $table->unsignedSmallInteger('judge_count')->default(0);
            $table->unsignedSmallInteger('contestant_count')->default(0);
            $table->string('tabulator_name')->nullable();
            $table->string('logo')->nullable();
            $table->string('pageant_logo')->nullable();
            $table->boolean('active')->default(false);
            $table->boolean('completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contests');
    }
};
