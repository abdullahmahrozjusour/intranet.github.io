<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->string('department_role')->nullable()->after('type');
            $table->unsignedBigInteger('current_owner_id')->nullable()->after('department_role');
            $table->unsignedBigInteger('hod_id')->nullable()->after('current_owner_id');
            $table->unsignedBigInteger('manager_id')->nullable()->after('hod_id');
            $table->unsignedBigInteger('implementor_id')->nullable()->after('manager_id');
            $table->timestamp('approved_at')->nullable()->after('implementor_id');

            // Optional: add foreign keys if you want strict relational integrity
            $table->foreign('current_owner_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('hod_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('manager_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('implementor_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['current_owner_id']);
            $table->dropForeign(['hod_id']);
            $table->dropForeign(['manager_id']);
            $table->dropForeign(['implementor_id']);
            
            $table->dropColumn([
                'department_role',
                'current_owner_id',
                'hod_id',
                'manager_id',
                'implementor_id',
                'approved_at'
            ]);
        });
    }
};
