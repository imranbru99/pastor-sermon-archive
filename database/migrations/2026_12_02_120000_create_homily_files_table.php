<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homily_files', function (Blueprint $table) {
            $table->id();
            $table->string('sermon_title');
            $table->date('preached_on')->nullable();
            $table->string('scripture');
            $table->string('series_name');
            $table->string('file_name');
            $table->boolean('guest')->default(false);
            $table->text('abstract')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homily_files');
    }
};
