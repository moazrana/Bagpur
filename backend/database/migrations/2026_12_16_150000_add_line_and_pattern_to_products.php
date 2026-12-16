<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // leather = genuine leather collection, local = locally made bags (ralli, ajrak, truck art, jute, kilim...)
            $table->string('line', 20)->default('leather')->index()->after('category');
            // optional print drawn on the illustration when there is no photo
            $table->string('pattern', 20)->default('')->after('tone');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['line', 'pattern']);
        });
    }
};
