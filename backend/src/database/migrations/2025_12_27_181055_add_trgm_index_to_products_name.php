<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Extensión necesaria para búsquedas rápidas con ILIKE
        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');

        // Índice para acelerar búsquedas por nombre
        DB::statement('
            CREATE INDEX IF NOT EXISTS products_name_trgm_idx
            ON products
            USING gin (name gin_trgm_ops)
        ');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS products_name_trgm_idx');
    }
};
