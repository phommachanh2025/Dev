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
        Schema::create('project_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('task_id')->nullable()->constrained('project_tasks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Comment content
            $table->text('comment');

            // Threading support
            $table->foreignId('parent_comment_id')->nullable()->comment('For replies');
            $table->foreign('parent_comment_id')->references('id')->on('project_comments')->onDelete('cascade');

            // Mentions
            $table->json('mentioned_users')->nullable()->comment('Array of user IDs mentioned in comment');

            // Attachments
            $table->json('attachments')->nullable()->comment('Array of file paths if comment has attachments');

            // Edited tracking
            $table->boolean('is_edited')->default(false);
            $table->datetime('edited_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('project_id');
            $table->index('task_id');
            $table->index('user_id');
            $table->index('parent_comment_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_comments');
    }
};
