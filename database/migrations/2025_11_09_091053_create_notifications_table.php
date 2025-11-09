<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->foreignId('s_thematic_item')->constrained('thematic_items');
            $table->foreignId('s_creator_person')->constrained('persons');
            $table->foreignId('s_role')->nullable()->constrained('spr_roles');
            $table->foreignId('s_type_sending')->constrained('spr_type_sendings');
            $table->foreignId('s_type_notification')->constrained('spr_type_notifications');
            $table->foreignId('s_level_notification')->constrained('spr_level_notifications');
            $table->date('date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};
