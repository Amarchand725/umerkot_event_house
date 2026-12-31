<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'subtitle')) {
                $table->string('subtitle')->nullable()->after('name');
            }

            if (!Schema::hasColumn('packages', 'featured')) {
                $table->boolean('featured')->default(false)->after('subtitle');
            }

            if (!Schema::hasColumn('packages', 'features')) {
                $table->json('features')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['subtitle', 'featured', 'features'],
                fn (string $column) => Schema::hasColumn('packages', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
