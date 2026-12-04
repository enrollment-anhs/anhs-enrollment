<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteContactInformation extends Model
{
    protected $fillable = ['website_contact_id', 'information', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(WebsiteContact::class, 'website_contact_id');
    }
}
