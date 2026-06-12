<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->unique(['student_id', 'class_id']);
            $table->timestamps();
        });

        if (Schema::hasColumn('students', 'class_id')) {
            foreach (DB::table('students')->whereNotNull('class_id')->get() as $student) {
                DB::table('class_student')->insertOrIgnore([
                    'student_id' => $student->id,
                    'class_id' => $student->class_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            Schema::table('students', function (Blueprint $table) {
                $table->dropForeign(['class_id']);
                $table->dropColumn('class_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('class_id')
                ->nullable()
                ->after('address')
                ->constrained('classes')
                ->nullOnDelete();
        });

        foreach (DB::table('class_student')->get() as $row) {
            DB::table('students')
                ->where('id', $row->student_id)
                ->whereNull('class_id')
                ->update(['class_id' => $row->class_id]);
        }

        Schema::dropIfExists('class_student');
    }
};
