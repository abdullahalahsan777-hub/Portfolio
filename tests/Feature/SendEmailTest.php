<?php

namespace Tests\Feature;

use App\Jobs\SendCustomEmailJob;
use App\Models\EmailDispatch;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SendEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_send_email_index_and_create_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);
        Subscriber::create(['email' => 'sub@example.com', 'name' => 'Sub One', 'status' => 'active']);

        $indexResponse = $this->actingAs($admin, 'admin')->get(route('admin.send-email.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee(route('admin.send-email.create'));

        $createResponse = $this->actingAs($admin, 'admin')->get(route('admin.send-email.create'));
        $createResponse->assertOk();
        $createResponse->assertSee('sub@example.com');
    }

    public function test_admin_can_queue_emails_with_unique_type_prefixed_ids(): void
    {
        Queue::fake();

        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);
        $user = User::factory()->create(['role' => 'user', 'email' => 'client@example.com']);
        $sub = Subscriber::create(['email' => 'sub@example.com', 'name' => 'Sub One', 'status' => 'active']);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.send-email.send'), [
            'audience_group' => 'all',
            'recipients' => [
                'admin:' . $admin->id,
                'user:' . $user->id,
                'subscriber:' . $sub->id,
            ],
            'subject' => 'Platform Launch Update',
            'body' => '<p>Hello <strong>World</strong>!</p>',
        ]);

        $response->assertRedirect(route('admin.send-email.index'));
        $this->assertDatabaseCount('email_dispatches', 3);

        $adminLog = EmailDispatch::where('recipient_type', 'admin')->firstOrFail();
        $userLog = EmailDispatch::where('recipient_type', 'user')->firstOrFail();
        $subLog = EmailDispatch::where('recipient_type', 'subscriber')->firstOrFail();

        $this->assertStringStartsWith('AID', $adminLog->email_id);
        $this->assertStringStartsWith('UID', $userLog->email_id);
        $this->assertStringStartsWith('SID', $subLog->email_id);

        Queue::assertPushed(SendCustomEmailJob::class, 3);
    }

    public function test_job_marks_valid_email_as_send_and_invalid_email_as_failed(): void
    {
        $validDispatch = EmailDispatch::create([
            'email_id' => EmailDispatch::generateUniqueEmailId('subscriber'),
            'recipient_type' => 'subscriber',
            'recipient_name' => 'Valid Sub',
            'recipient_email' => 'valid@example.com',
            'audience_group' => 'subscribers',
            'subject' => 'Newsletter',
            'body_html' => '<p>Design content</p>',
            'status' => EmailDispatch::STATUS_UNSEND,
            'attempts' => 0,
        ]);

        $invalidDispatch = EmailDispatch::create([
            'email_id' => EmailDispatch::generateUniqueEmailId('user'),
            'recipient_type' => 'user',
            'recipient_name' => 'Broken Email',
            'recipient_email' => 'not-an-email-address',
            'audience_group' => 'users',
            'subject' => 'Newsletter',
            'body_html' => '<p>Design content</p>',
            'status' => EmailDispatch::STATUS_UNSEND,
            'attempts' => 0,
        ]);

        (new SendCustomEmailJob($validDispatch->id))->handle();
        (new SendCustomEmailJob($invalidDispatch->id))->handle();

        $validDispatch->refresh();
        $invalidDispatch->refresh();

        $this->assertSame(EmailDispatch::STATUS_SEND, $validDispatch->status);
        $this->assertSame(1, $validDispatch->attempts);
        $this->assertNotNull($validDispatch->sent_at);

        $this->assertSame(EmailDispatch::STATUS_FAILED, $invalidDispatch->status);
        $this->assertSame(1, $invalidDispatch->attempts);
    }

    public function test_server_exception_marks_unsend_and_allows_resend(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $dispatch = EmailDispatch::create([
            'email_id' => EmailDispatch::generateUniqueEmailId('subscriber'),
            'recipient_type' => 'subscriber',
            'recipient_name' => 'Retry Sub',
            'recipient_email' => 'retry@example.com',
            'audience_group' => 'subscribers',
            'subject' => 'Server Check',
            'body_html' => '<p>Important notice</p>',
            'status' => EmailDispatch::STATUS_UNSEND,
            'attempts' => 0,
            'sent_by' => $admin->id,
        ]);

        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new \RuntimeException('Connection could not be established with host smtp.gmail.com'));

        (new SendCustomEmailJob($dispatch->id))->handle();
        $dispatch->refresh();

        $this->assertSame(EmailDispatch::STATUS_UNSEND, $dispatch->status);
        $this->assertSame(1, $dispatch->attempts);

        Queue::fake();
        $resendResponse = $this->actingAs($admin, 'admin')
            ->post(route('admin.send-email.resend', $dispatch));

        $resendResponse->assertRedirect();
        Queue::assertPushed(SendCustomEmailJob::class, function (SendCustomEmailJob $job) use ($dispatch) {
            return $job->emailDispatchId === $dispatch->id;
        });
    }

    public function test_single_page_preview_and_render_show_email_design(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $dispatch = EmailDispatch::create([
            'email_id' => 'SID12548',
            'recipient_type' => 'subscriber',
            'recipient_name' => 'Sarah Connor',
            'recipient_email' => 'sarah@example.com',
            'audience_group' => 'subscribers',
            'subject' => 'Special Edition Design',
            'body_html' => '<h2>Featured Update</h2><p>Custom Summernote Block</p>',
            'status' => EmailDispatch::STATUS_SEND,
            'attempts' => 1,
            'sent_by' => $admin->id,
        ]);

        $showResponse = $this->actingAs($admin, 'admin')
            ->get(route('admin.send-email.show', $dispatch));
        $showResponse->assertOk();
        $showResponse->assertSee('SID12548');
        $showResponse->assertSee('Special Edition Design');

        $renderResponse = $this->actingAs($admin, 'admin')
            ->get(route('admin.send-email.render', $dispatch));
        $renderResponse->assertOk();
        $renderResponse->assertSee('SID12548');
        $renderResponse->assertSee('Custom Summernote Block');
    }
}
