<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'book_id')) {
                $table->unsignedBigInteger('book_id')->after('id');
            }
            if (!Schema::hasColumn('loans', 'member_id')) {
                $table->unsignedBigInteger('member_id')->after('book_id');
            }
            if (!Schema::hasColumn('loans', 'loan_date')) {
                $table->date('loan_date')->after('member_id');
            }
            if (!Schema::hasColumn('loans', 'due_date')) {
                $table->date('due_date')->after('loan_date');
            }
            if (!Schema::hasColumn('loans', 'return_date')) {
                $table->date('return_date')->nullable()->after('due_date');
            }
            if (!Schema::hasColumn('loans', 'status')) {
                $table->string('status')->default('Borrowed')->after('return_date');
            }

          
            $table->index('book_id');
            $table->index('member_id');

            
            try {
                $table->foreign('book_id')->references('id')->on('books')->onDelete('cascade');
            } catch (\Throwable $e) {}

            try {
                $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            } catch (\Throwable $e) {}
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            try { $table->dropForeign(['book_id']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['member_id']); } catch (\Throwable $e) {}

            try { $table->dropIndex(['book_id']); } catch (\Throwable $e) {}
            try { $table->dropIndex(['member_id']); } catch (\Throwable $e) {}

            if (Schema::hasColumn('loans', 'book_id')) $table->dropColumn('book_id');
            if (Schema::hasColumn('loans', 'member_id')) $table->dropColumn('member_id');
            if (Schema::hasColumn('loans', 'loan_date')) $table->dropColumn('loan_date');
            if (Schema::hasColumn('loans', 'due_date')) $table->dropColumn('due_date');
            if (Schema::hasColumn('loans', 'return_date')) $table->dropColumn('return_date');
            if (Schema::hasColumn('loans', 'status')) $table->dropColumn('status');
        });
    }
};
