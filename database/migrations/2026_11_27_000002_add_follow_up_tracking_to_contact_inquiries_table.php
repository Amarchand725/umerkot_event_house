<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('contact_inquiries')) {
            return;
        }

        Schema::table('contact_inquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_inquiries', 'status')) {
                $table->string('status', 20)->default('pending');
            }

            if (!Schema::hasColumn('contact_inquiries', 'reply_notes')) {
                $table->text('reply_notes')->nullable();
            }

            if (!Schema::hasColumn('contact_inquiries', 'replied_at')) {
                $table->timestamp('replied_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('contact_inquiries')) {
            return;
        }

        Schema::table('contact_inquiries', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['status', 'reply_notes', 'replied_at'],
                fn (string $column) => Schema::hasColumn('contact_inquiries', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
