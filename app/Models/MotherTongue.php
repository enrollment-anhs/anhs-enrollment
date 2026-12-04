<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class MotherTongue extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /** @return list<string> */
    public static function names(): array
    {
        return [
            'Aklanon', 'Bikol', 'Cebuano', 'Chavacano', 'Filipino', 'Hiligaynon',
            'Ilocano', 'Ivatan', 'Kapampangan', 'Kinaray-a', 'Maguindanaon',
            'Maranao', 'Masbateño', 'Pangasinense', 'Sambal', 'Surigaonon',
            'Tagalog', 'Tausug', 'Tboli', 'Waray', 'Yakan',
        ];
    }

    /** @return Collection<int, string> */
    public static function options(): Collection
    {
        $options = self::query()->orderBy('name')->pluck('name');

        // Keep the form usable immediately after a schema-only migration; the
        // seeder persists this same list for normal deployments.
        return $options->isNotEmpty() ? $options : collect(self::names())->sort()->values();
    }
}
