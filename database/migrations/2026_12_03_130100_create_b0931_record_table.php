<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0931_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->dateTime('booked_for')->nullable();
            $table->decimal('charge_amt', 12, 2)->default(0);
            $table->string('handler_name');
            $table->dateTime('window_end')->nullable();
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0931_record');
    }
};
