<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ...existing code...
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks',function (Blueprint $table){
            $table->id();
            $table->string('title')->nullable();
            $table->text('description');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
       
            
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['title', 'description', 'is_completed']);
        });
    }
};
// ...existing code...