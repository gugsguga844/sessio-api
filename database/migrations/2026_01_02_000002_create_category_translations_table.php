<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('category_translations')) {
            Schema::create('category_translations', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('locale', 10);
                $table->json('dictionary');
                $table->timestamps();

                $table->unique(['category_id', 'locale']);

                $table->foreign('category_id')
                    ->references('id')
                    ->on('categories')
                    ->onDelete('cascade');
            });
        }

        $now = now();

        $global = [
            'entities' => [
                'client' => ['singular' => 'Cliente', 'plural' => 'Clientes'],
                'session' => ['singular' => 'Sessão', 'plural' => 'Sessões'],
                'time_block' => ['singular' => 'Bloqueio', 'plural' => 'Bloqueios'],
            ],
        ];

        DB::table('category_translations')->updateOrInsert(
            ['category_id' => null, 'locale' => 'pt-BR'],
            ['dictionary' => json_encode($global), 'created_at' => $now, 'updated_at' => $now]
        );

        $psychology = [
            'entities' => [
                'client' => ['singular' => 'Paciente', 'plural' => 'Pacientes'],
            ],
        ];

        DB::table('category_translations')->updateOrInsert(
            ['category_id' => 1, 'locale' => 'pt-BR'],
            ['dictionary' => json_encode($psychology), 'created_at' => $now, 'updated_at' => $now]
        );

        $aesthetics = [
            'entities' => [
                'client' => ['singular' => 'Cliente', 'plural' => 'Clientes'],
            ],
        ];

        DB::table('category_translations')->updateOrInsert(
            ['category_id' => 2, 'locale' => 'pt-BR'],
            ['dictionary' => json_encode($aesthetics), 'created_at' => $now, 'updated_at' => $now]
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('category_translations');
    }
};
