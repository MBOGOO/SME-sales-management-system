<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group');        // business, vat, pos, receipt, currency, notification, etc.
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->enum('type', ['text', 'number', 'boolean', 'json', 'file', 'color', 'select'])->default('text');
            $table->string('label');        // Human-readable label
            $table->text('description')->nullable();
            $table->string('options')->nullable();   // JSON for select types
            $table->boolean('is_public')->default(false); // visible on receipt/frontend
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
