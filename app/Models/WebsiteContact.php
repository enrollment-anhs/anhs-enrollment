<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebsiteContact extends Model
{
    public const ICONS = ['phone', 'email', 'location', 'clock', 'globe'];

    protected $fillable = ['contact_type', 'contact_information', 'icon', 'icon_path', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function iconUrl(): ?string
    {
        return $this->icon_path ? route('website.contact-icon', $this) : null;
    }

    public function informationItems(): HasMany
    {
        return $this->hasMany(WebsiteContactInformation::class)->orderBy('sort_order')->orderBy('id');
    }
}
