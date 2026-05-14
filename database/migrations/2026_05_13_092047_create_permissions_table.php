<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Permissions master list ────────────────────────────
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // e.g. "Create Sale"
            $table->string('slug')->unique();    // e.g. "create_sale"
            $table->string('module');            // e.g. "Sales", "Products"
            $table->string('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // ── Role ↔ Permission pivot ────────────────────────────
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role');              // admin | manager | cashier | inventory_staff
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['role', 'permission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
    }
};
