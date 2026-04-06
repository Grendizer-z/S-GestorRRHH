<?php

namespace App\Models;

use Collator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Contract extends Model
{
    use HasFactory;
    protected $fillable = [
        'collaborator_id',
        'contract_type',
        'start_date',
        'end_date',
        'position',
        'salary',
        'status', 
    ];

    public function collaborator(): BelongsTo{
        return $this->belongsTo(Collaborator::class);
    }

    public function contract_extensions(): HasMany{
        return $this->hasMany(ContractExtensions::class);
    }

    public function contract_termination(): HasOne{
        return $this->hasOne(contract_termination::class);
    }
}
