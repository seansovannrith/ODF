<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class WorkflowTemplate extends Model
{
    use Auditable;

    protected $fillable = ['name', 'reviewer_ids', 'final_approver_id', 'created_by'];

    protected function casts(): array
    {
        return [
            'reviewer_ids' => 'array',
            'final_approver_id' => 'integer',
            'created_by' => 'integer',
        ];
    }

    public function finalApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'final_approver_id');
    }
}
