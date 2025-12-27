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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId("UserId");
            $table->foreignId("CardId");
            $table->enum("Type",['deposit','withdraw','transfer']);
            $table->bigInteger("Amount");
            $table->enum("Status",['success','pending','failed']);
            $table->date("Date");
            $table->string("Description");
            $table->timestamp("CreatedAt");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
