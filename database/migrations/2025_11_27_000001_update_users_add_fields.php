<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('type', ['doctor', 'patient', 'admin'])->default('patient')->after('password');
            $table->string('gender')->nullable()->after('type');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->text('address')->nullable()->after('date_of_birth');
            $table->string('phone')->nullable()->after('address');
            $table->string('patient_id')->nullable()->unique()->after('phone');
            $table->unsignedBigInteger('assigned_doctor_id')->nullable()->after('patient_id');
            $table->foreign('assigned_doctor_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'assigned_doctor_id')) {
                $table->dropForeign(['assigned_doctor_id']);
            }
            $table->dropColumn(['type','gender','date_of_birth','address','phone','patient_id','assigned_doctor_id']);
        });
    }
};
