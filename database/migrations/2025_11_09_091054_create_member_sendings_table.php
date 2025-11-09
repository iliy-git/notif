<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('member_sendings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('s_notification')->constrained('notifications');
            $table->foreignId('s_person')->constrained('persons');
            $table->foreignId('s_status_sending')->constrained('spr_status_sendings');
            $table->date('sending_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('member_sendings');
    }
};
