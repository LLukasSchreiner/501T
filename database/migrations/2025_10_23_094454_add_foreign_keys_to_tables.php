<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Foreign keys pour projects
        Schema::table('projects', function (Blueprint $table) {
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Foreign keys pour project_user
        Schema::table('project_user', function (Blueprint $table) {
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Foreign keys pour sprints
        Schema::table('sprints', function (Blueprint $table) {
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
        });

        // Foreign keys pour epics
        Schema::table('epics', function (Blueprint $table) {
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
        });

        // Foreign keys pour tasks
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('epic_id')->references('id')->on('epics')->onDelete('set null');
            $table->foreign('sprint_id')->references('id')->on('sprints')->onDelete('set null');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });

        // Foreign keys pour courses
        Schema::table('courses', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Foreign keys pour course_task
        Schema::table('course_task', function (Blueprint $table) {
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
        });

        // Foreign keys pour comments
        Schema::table('comments', function (Blueprint $table) {
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Foreign keys pour attachments
        Schema::table('attachments', function (Blueprint $table) {
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('cascade');
        });

        // Foreign keys pour deadlines
        Schema::table('deadlines', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
        });

        Schema::table('project_user', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropForeign(['user_id']);
        });

        Schema::table('sprints', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
        });

        Schema::table('epics', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropForeign(['epic_id']);
            $table->dropForeign(['sprint_id']);
            $table->dropForeign(['assigned_to']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('course_task', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['task_id']);
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['task_id']);
            $table->dropForeign(['user_id']);
        });

        Schema::table('attachments', function (Blueprint $table) {
            $table->dropForeign(['uploaded_by']);
        });

        Schema::table('deadlines', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['project_id']);
        });
    }
};