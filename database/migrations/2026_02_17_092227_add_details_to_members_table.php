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
    Schema::table('members', function (Blueprint $table) {
        $table->string('name')->after('id');
        $table->string('email')->nullable()->unique()->after('name');
        $table->string('phone')->nullable()->after('email');
        $table->string('address')->nullable()->after('phone');
    });
}


    
    public function down(): void
{
    Schema::table('members', function (Blueprint $table) {
        $table->dropColumn(['name','email','phone','address']);
    });
}

};
