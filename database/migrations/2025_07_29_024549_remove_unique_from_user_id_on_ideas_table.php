<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveUniqueFromUserIdOnIdeasTable extends Migration
{
    public function up()
    {
        Schema::table('ideas', function (Blueprint $table) {
            // Supprimer la clé étrangère
            $table->dropForeign(['user_id']);

            // Supprimer l'index unique
            $table->dropUnique('ideas_user_id_unique');

            // Recréer la clé étrangère sans unique
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('ideas', function (Blueprint $table) {
            // Supprimer la clé étrangère actuelle
            $table->dropForeign(['user_id']);

            // Remettre l'index unique
            $table->unique('user_id');

            // Recréer la clé étrangère
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
}
