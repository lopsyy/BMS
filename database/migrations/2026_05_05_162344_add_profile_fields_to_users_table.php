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
    Schema::table('users', function (Blueprint $table) {
        $table->date('birthday')->nullable()->after('email');
        $table->integer('age')->nullable()->after('birthday');
        $table->string('sex')->nullable()->after('age');
        $table->string('sitio')->nullable()->after('sex');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['birthday', 'age', 'sex', 'sitio']);
    });
    }
};
