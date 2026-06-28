<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->unsignedTinyInteger('course_number');
            $table->timestamps();
        });

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('alter table groups add constraint groups_course_number_check check (course_number between 1 and 6)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
