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
        Schema::create('archive_dispatch', function (Blueprint $table) {
            $table->id(); // Un ID auto-incrémenté pour cette entrée d'archive

            // Clé étrangère pour l'expéditeur
            $table->foreignId('user_id_send')
                  ->constrained('users') // Référence la table 'users'
                  ->onDelete('cascade'); // Optionnel: Si l'utilisateur est supprimé, ses envois sont supprimés

            // Clé étrangère pour le destinataire
            $table->foreignId('user_id_receive')
                  ->constrained('users') // Référence la table 'users'
                  ->onDelete('cascade'); // Optionnel: Si l'utilisateur est supprimé, les envois qu'il a reçus sont supprimés

            // Clé étrangère pour la combinaison entité-mémo
            // ATTENTION : Pour que cela fonctionne, la table 'entity_memo' DOIT avoir une colonne 'id' auto-incrémentée.
            $table->foreignId('entity_memo_id')
                  ->constrained('entity_memo') // Référence la table 'entity_memo'
                  ->onDelete('cascade'); // Optionnel: Si l'association entité-mémo est supprimée, l'archive est supprimée

            $table->timestamps(); // colonnes created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_entity_memo_pivot');
    }
};
