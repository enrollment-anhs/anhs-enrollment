<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteContent extends Model
{
    protected $fillable = ['hero_image_path', 'mission', 'vision'];

    public static function current(): self
    {
        return static::query()->find(1) ?? new static([
            'mission' => 'Our mission is to provide quality education and empower students to achieve their full potential.',
            'vision' => 'To be a leading educational institution recognized for academic excellence, innovation, and commitment to student success.',
        ]);
    }

    public function heroImageUrl(): ?string
    {
        return $this->hero_image_path ? route('website.hero-image') : null;
    }
}
