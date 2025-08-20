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
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_topik');
            $table->string('nama_dataset');
            $table->json('meta_data_json');
            $table->text('metadata_info')->nullable();
            $table->string('files');
            $table->timestamp('last_update')->useCurrent();
            $table->timestamps();

            $table->foreign('id_topik')->references('id_topik')->on('topics')->onDelete('cascade');
            $table->index(['id_topik', 'nama_dataset']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
