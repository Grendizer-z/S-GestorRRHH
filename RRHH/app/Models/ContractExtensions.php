<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractExtensions extends Model
{
    use HasFactory;
    protected $fillable = [
        "contract_id",
        "extension_type",
        "new_end_date",
        "description"
    ];

    public function contract(): BelongsTo{
        return $this->belongsTo(Contract::class);
    }
}
