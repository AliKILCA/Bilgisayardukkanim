<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Change status from enum to a flexible string so we can support the
        // full pipeline: pending, approved, shipped, out_for_delivery, delivered.
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 32)->default('pending')->change();
        });

        // Normalize any legacy 'completed' values to 'delivered'.
        DB::table('orders')->where('status', 'completed')->update(['status' => 'delivered']);
    }

    public function down(): void
    {
        DB::table('orders')->whereNotIn('status', ['pending', 'completed'])->update(['status' => 'completed']);

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', ['pending', 'completed'])->default('pending')->change();
        });
    }
};
