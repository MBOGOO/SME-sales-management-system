<?php

use App\Models\CustomerGroup;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Customer Groups / Classes ──────────────────────────
        Schema::create('customer_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // Retail, Wholesale, VIP, Staff, etc.
            $table->string('code')->unique();            // RETAIL, WHOLE, VIP, STAFF
            $table->text('description')->nullable();
            $table->string('color')->default('#6c757d'); // UI badge color

            // Group-level discount applied to ALL products
            $table->enum('discount_type', ['none', 'percentage', 'fixed'])->default('none');
            $table->decimal('discount_value', 8, 2)->default(0);

            // Credit settings per group
            $table->decimal('default_credit_limit', 12, 2)->default(0);
            $table->boolean('allow_credit')->default(false);

            // Pricelist reference (which pricelist applies to this group)
            $table->boolean('is_default')->default(false); // Retail = default

            $table->timestamps();
        });

        // ── Add group FK to customers ──────────────────────────
        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('customer_group_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeignIdFor(CustomerGroup::class);
            $table->dropColumn('customer_group_id');
        });
        Schema::dropIfExists('customer_groups');
    }
};
