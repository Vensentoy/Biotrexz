<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        if (!Schema::hasColumn('users', 'contact_number')) {
            $table->string('contact_number')->nullable();
        }
        if (!Schema::hasColumn('users', 'birthday')) {
            $table->date('birthday')->nullable();
        }
        if (!Schema::hasColumn('users', 'address')) {
            $table->string('address')->nullable();
        }
    });
}
public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['contact_number', 'birthday', 'address']);
    });
}
};
