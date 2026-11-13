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
    Schema::create('capitals', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('country');
        $table->string('country_code', 2);
        $table->decimal('population', 5, 1);   // в миллионах, например 12.5
        $table->text('description');
        $table->date('founded_at')->nullable();
        $table->string('image')->nullable();
        $table->timestamps();
        $table->softDeletes();                 // для мягкого удаления
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capitals');
    }
};
