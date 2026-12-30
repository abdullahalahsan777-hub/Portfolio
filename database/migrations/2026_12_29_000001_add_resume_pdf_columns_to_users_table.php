<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('resume_pdf_file')->nullable()->after('bio');
            $table->string('resume_pdf_name')->nullable()->after('resume_pdf_file');
            $table->string('resume_pdf_size')->nullable()->after('resume_pdf_name');
            $table->timestamp('resume_pdf_updated_at')->nullable()->after('resume_pdf_size');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'resume_pdf_file',
                'resume_pdf_name',
                'resume_pdf_size',
                'resume_pdf_updated_at',
            ]);
        });
    }
};
