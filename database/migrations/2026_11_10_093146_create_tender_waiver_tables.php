<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tender_waivers', function (Blueprint $table) {
            $table->id();
            $table->softDeletes();
            $table->foreignId('requester_id')->constrained('users');
            $table->string('status', 32)->default('draft')->index();
            $table->string('title', 255);
            // Draft content; immutable submitted content belongs to revisions.
            $table->json('draft_data');
            $table->unsignedInteger('current_version')->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['requester_id', 'status']);
        });

        Schema::create('tender_waiver_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tender_waiver_id')->constrained('tender_waivers');
            $table->unsignedInteger('version');
            $table->foreignId('submitted_by')->constrained('users');
            $table->string('title', 255);
            $table->json('form_data');
            // Snapshot of the four assignees and their role labels.
            $table->json('approval_plan');
            $table->timestamp('submitted_at');
            $table->unique(['tender_waiver_id', 'version'], 'tw_revision_unique');
        });

        Schema::create('tender_waiver_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('revision_id')->constrained('tender_waiver_revisions');
            $table->foreignId('assignee_id')->constrained('users');
            $table->string('step', 32);
            $table->unsignedTinyInteger('position');
            // waiting, pending, approved, returned, rejected, cancelled
            $table->string('status', 24)->default('waiting');
            $table->foreignId('acted_by')->nullable()->constrained('users');
            $table->string('actor_name', 255)->nullable();
            $table->text('comment')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();
            $table->unique(['revision_id', 'position'], 'tw_task_position_unique');
            $table->unique(['revision_id', 'step'], 'tw_task_step_unique');
            $table->index(['assignee_id', 'status'], 'tw_task_inbox_index');
        });

        Schema::create('tender_waiver_attachments', function (Blueprint $table) {
            $table->id();
            $table->softDeletes();
            $table->foreignId('tender_waiver_id')->constrained('tender_waivers');
            $table->foreignId('uploaded_by')->constrained('users');
            // Paths are random private storage keys, never public URLs.
            $table->string('disk', 32)->default('local');
            $table->string('path', 255)->unique();
            $table->string('original_name', 255);
            $table->string('mime_type', 127);
            $table->unsignedBigInteger('size_bytes');
            $table->char('sha256', 64);
            $table->timestamps();
        });

        // Preserve the exact attachment set for each submitted revision.
        Schema::create('tender_waiver_revision_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('revision_id')->constrained('tender_waiver_revisions');
            $table->foreignId('attachment_id')->constrained('tender_waiver_attachments');
            $table->unique(['revision_id', 'attachment_id'], 'tw_revision_file_unique');
        });

        Schema::create('tender_waiver_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tender_waiver_id')->constrained('tender_waivers');
            $table->foreignId('revision_id')->nullable()->constrained('tender_waiver_revisions');
            $table->foreignId('actor_id')->constrained('users');
            $table->string('actor_name', 255);
            $table->string('action', 40);
            $table->text('comment')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['tender_waiver_id', 'created_at'], 'tw_event_history_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tender_waiver_events');
        Schema::dropIfExists('tender_waiver_revision_files');
        Schema::dropIfExists('tender_waiver_attachments');
        Schema::dropIfExists('tender_waiver_tasks');
        Schema::dropIfExists('tender_waiver_revisions');
        Schema::dropIfExists('tender_waivers');
    }
};
