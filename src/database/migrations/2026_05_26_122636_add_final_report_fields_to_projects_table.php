<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->longText('problem_analysis')->nullable()->after('description');
            $table->longText('system_requirements')->nullable()->after('problem_analysis');
            $table->longText('architecture_explanation')->nullable()->after('system_requirements');
            $table->longText('diagram_description')->nullable()->after('architecture_explanation');
            $table->string('diagram_url')->nullable()->after('diagram_description');
            $table->string('report_file_url')->nullable()->after('diagram_url');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'problem_analysis',
                'system_requirements',
                'architecture_explanation',
                'diagram_description',
                'diagram_url',
                'report_file_url',
            ]);
        });
    }
};