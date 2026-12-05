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
        Schema::create('email_dispatches', function (Blueprint $table) {
            $table->id();
            $table->string('email_id', 32)->unique(); // Unique across entire DB: SIDxxxxx, UIDxxxxx, AIDxxxxx
            $table->string('recipient_type', 20)->index(); // subscriber, user, admin
            $table->unsignedBigInteger('recipient_ref_id')->nullable();
            $table->string('recipient_name', 191)->nullable();
            $table->string('recipient_email', 191)->index();
            $table->string('audience_group', 20)->default('all'); // subscribers, users, admins, all
            $table->string('subject', 255);
            $table->longText('body_html');
            $table->string('status', 20)->default('unsend')->index(); // send, unsend, failed
            $table->unsignedInteger('attempts')->default(0);
            $table->text('error_message')->nullable();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_attempted_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_dispatches');
    }
};
