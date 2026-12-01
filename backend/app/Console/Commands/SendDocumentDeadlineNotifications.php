<?php

namespace App\Console\Commands;

use App\Mail\DocumentDeadlineMail;
use App\Models\Document;
use App\Models\DocumentDeadlineNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendDocumentDeadlineNotifications extends Command
{
    protected $signature = 'odf:send-deadline-notifications';

    protected $description = 'Email upcoming review reminders and overdue notices to document creators';

    public function handle(): int
    {
        Document::query()
            ->where('is_complete', false)
            ->where('is_closed', false)
            ->whereNotNull('dateline')
            ->where('dateline', '>', now())
            ->where('dateline', '<=', now()->addHours(24))
            ->with(['currentComment.user', 'creator'])
            ->chunkById(100, function ($documents) {
                foreach ($documents as $document) {
                    $comment = $document->currentComment;
                    if ($comment) {
                        $this->sendOnce($document, $comment, 'reminder', $comment->user, 'Your review deadline is within 24 hours.');
                    }
                }
            });

        Document::query()
            ->where('is_complete', false)
            ->where('is_closed', false)
            ->whereNotNull('dateline')
            ->where('dateline', '<=', now())
            ->with(['currentComment.user', 'creator'])
            ->chunkById(100, function ($documents) {
                foreach ($documents as $document) {
                    $comment = $document->currentComment;
                    $creator = $document->creator;
                    if ($comment && $creator) {
                        $this->sendOnce($document, $comment, 'overdue', $creator, 'A document you registered is overdue and still awaiting review.');
                    }
                }
            });

        return self::SUCCESS;
    }

    protected function sendOnce(Document $document, $comment, string $type, $recipient, string $message): void
    {
        if (! $recipient || ! $recipient->email) {
            Log::warning('Skipped document deadline email because the recipient has no email address.', [
                'document_id' => $document->id,
                'notification_type' => $type,
                'recipient_user_id' => $recipient?->id,
            ]);
            return;
        }

        $notification = DocumentDeadlineNotification::firstOrCreate([
            'document_id' => $document->id,
            'comment_id' => $comment->id,
            'type' => $type,
        ]);

        if ($notification->sent_at) {
            return;
        }

        if ($type === 'overdue' && DocumentDeadlineNotification::query()
            ->where('document_id', $document->id)
            ->where('type', 'overdue')
            ->whereNotNull('sent_at')
            ->where('id', '!=', $notification->id)
            ->exists()) {
            return;
        }

        try {
            $code = $document->document_code ?: $document->incoming_code ?: '#'.$document->id;
            Mail::to($recipient->email)->send(new DocumentDeadlineMail(
                $recipient->name,
                $code,
                $message,
                rtrim((string) config('odf.frontend_url'), '/').'/documents/'.$document->id,
                $document->dateline->toDateTimeString(),
            ));

            $notification->update(['sent_at' => now()]);
        } catch (Throwable $exception) {
            Log::error('Failed to send document deadline email.', [
                'document_id' => $document->id,
                'notification_type' => $type,
                'recipient_user_id' => $recipient->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
