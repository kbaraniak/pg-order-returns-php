<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'role')) {
                    $table->string('role', 30)->default('customer')->index();
                }
                if (! Schema::hasColumn('users', 'is_active')) {
                    $table->boolean('is_active')->default(true)->index();
                }
            });
        }

        if (Schema::hasTable('reklamacje')) {
            Schema::table('reklamacje', function (Blueprint $table) {
                if (! Schema::hasColumn('reklamacje', 'admin_status')) {
                    $table->string('admin_status', 30)->default('needs_review')->index();
                }
                if (! Schema::hasColumn('reklamacje', 'seller_response')) {
                    $table->text('seller_response')->nullable();
                }
                if (! Schema::hasColumn('reklamacje', 'admin_decision')) {
                    $table->string('admin_decision', 30)->nullable();
                }
                if (! Schema::hasColumn('reklamacje', 'resolved_at')) {
                    $table->timestamp('resolved_at')->nullable();
                }
                if (! Schema::hasColumn('reklamacje', 'resolved_by')) {
                    $table->string('resolved_by', 64)->nullable();
                }
            });
        }

        if (Schema::hasTable('zwroty')) {
            Schema::table('zwroty', function (Blueprint $table) {
                if (! Schema::hasColumn('zwroty', 'admin_status')) {
                    $table->string('admin_status', 30)->default('needs_review')->index();
                }
                if (! Schema::hasColumn('zwroty', 'seller_response')) {
                    $table->text('seller_response')->nullable();
                }
                if (! Schema::hasColumn('zwroty', 'admin_decision')) {
                    $table->string('admin_decision', 30)->nullable();
                }
                if (! Schema::hasColumn('zwroty', 'resolved_at')) {
                    $table->timestamp('resolved_at')->nullable();
                }
                if (! Schema::hasColumn('zwroty', 'resolved_by')) {
                    $table->string('resolved_by', 64)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'role')) {
                    $table->dropColumn('role');
                }
                if (Schema::hasColumn('users', 'is_active')) {
                    $table->dropColumn('is_active');
                }
            });
        }

        if (Schema::hasTable('reklamacje')) {
            Schema::table('reklamacje', function (Blueprint $table) {
                foreach (['admin_status', 'seller_response', 'admin_decision', 'resolved_at', 'resolved_by'] as $column) {
                    if (Schema::hasColumn('reklamacje', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('zwroty')) {
            Schema::table('zwroty', function (Blueprint $table) {
                foreach (['admin_status', 'seller_response', 'admin_decision', 'resolved_at', 'resolved_by'] as $column) {
                    if (Schema::hasColumn('zwroty', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
