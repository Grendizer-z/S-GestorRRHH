<?php

namespace App\Models;

use Collator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    protected $fillable = [
        'collaborator_id',
        'contract_type',
        'start_',
        'end_',
        'salary',
        'status', 
    ];

    public function collaborator(): BelongsTo{
        return $this->belongsTo(Collaborator::class);
    }
}
