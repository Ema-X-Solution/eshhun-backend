<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Document extends Model
{
    use HasFactory;
    protected $fillable = [ 'name', 'type', 'status', 'is_required', 'has_expiry_date' ];

    protected $casts = [
        'status' => 'integer',
        'has_expiry_date' => 'integer',
        'is_required' => 'integer',
    ];

    /**
     * The document name in the current locale. The stored English name is the
     * source of truth; the translation map is keyed by its slug, so a renamed
     * or untranslated document simply falls back to what is stored.
     *
     * @return string|null
     */
    public function getLocalizedNameAttribute()
    {
        $slug = Str::slug((string) $this->name);

        if ($slug === '') {
            return $this->name;
        }

        $key = 'documents.' . $slug;
        $translated = __($key);

        return $translated === $key ? $this->name : $translated;
    }

    public function driverDocument()
    {
        return $this->hasMany(DriverDocument::class, 'document_id', 'id' );
    }
}
