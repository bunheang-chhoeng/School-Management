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
        Schema::rename('parent_models', 'parents');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('parents', 'parent_models');
    }
};
