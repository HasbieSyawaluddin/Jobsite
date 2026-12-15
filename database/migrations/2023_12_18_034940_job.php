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
        Schema::create('jobs', function(Blueprint $table){
            $table->id();
            $table->string('idcompany');
            $table->string('type');
            $table->string('job');
            $table->string('place');
            $table->string('desk');
            $table->string('req');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('jobs', function($table) {
        //     $table->dropColumn('status');
        // });
    }
};
