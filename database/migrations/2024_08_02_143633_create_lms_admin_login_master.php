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
        Schema::create('lms_admin_login_master', function (Blueprint $table) {
            $table->id();
            $table->string('username',150);
            $table->text('password');
            $table->tinyInteger('usertype');
            $table->string('org_password',150);
            $table->char('active',3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lms_admin_login_master');
    }
};
