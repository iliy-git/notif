<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('roles_type_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('s_role')->constrained('spr_roles');
            $table->foreignId('s_type_notification')->constrained('spr_type_notifications');
            $table->foreignId('s_type_sending')->constrained('spr_type_sendings');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('roles_type_notifications');
    }
};
