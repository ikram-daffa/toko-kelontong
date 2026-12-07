<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('harga_beli')->default(0)->after('harga');
            $table->unsignedInteger('stok_minimal')->default(5)->after('stok');
            $table->string('satuan', 20)->default('pcs')->after('stok_minimal');
            $table->foreignId('supplier_id')->nullable()->after('satuan')->constrained('suppliers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('supplier_id');
            $table->dropColumn(['harga_beli', 'stok_minimal', 'satuan']);
        });
    }
};
