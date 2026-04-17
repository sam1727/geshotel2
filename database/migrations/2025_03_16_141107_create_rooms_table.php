<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('NUMBER_ROOM');
            $table->decimal('PRIX_PAR_NUIT', 8, 2);
            $table->string('ETAT');
            $table->string('TYPE_ROOM');
            $table->unsignedBigInteger('ID_CATEGORIE');
            $table->timestamps();
            
            $table->foreign('ID_CATEGORIE')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rooms');
    }
}
