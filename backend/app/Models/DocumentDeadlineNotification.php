<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentDeadlineNotification extends Model
{
    protected $fillable = ['document_id', 'comment_id', 'type', 'sent_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }
}
