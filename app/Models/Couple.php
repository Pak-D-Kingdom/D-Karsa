<?php

namespace App\Models;

use App\Services\TemplateManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Couple extends Model
{
    protected $fillable = [
        'slug', 'category', 'sub_category', 'theme', 'package_name', 'event_heading',
        'groom_name', 'groom_fullname', 'groom_birth_order', 'groom_father', 'groom_mother', 'groom_city', 'groom_photo',
        'bride_name', 'bride_fullname', 'bride_birth_order', 'bride_father', 'bride_mother', 'bride_city', 'cp_phone_1', 'cp_phone_2', 'bride_photo',
        'display_order', 'cover_photo', 'wedding_date', 'venue_name', 'quote',
        'bank_name_1', 'bank_account_1', 'bank_holder_1',
        'bank_name_2', 'bank_account_2', 'bank_holder_2',
        'gift_address', 'music_url', 'thank_you_note', 'story', 'dresscode', 'dresscode_colors',
        'status', 'is_in_catalog',
        'customer_name', 'customer_phone', 'customer_access_token',
        'amount', 'invoice_number', 'payment_status', 'payment_method', 'paid_at', 'payment_token',
    ];

    protected $casts = [
        'wedding_date' => 'date',
        'paid_at' => 'datetime',
        'is_in_catalog' => 'boolean',
        'amount' => 'integer',
    ];

    protected $hidden = [
        'customer_access_token',
    ];

    protected static function booted(): void
    {
        static::creating(function (Couple $couple): void {
            if (empty($couple->customer_access_token)) {
                $couple->customer_access_token = Str::random(64);
            }
        });
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    /**
     * Accessor untuk nama kedua orang tua mempelai pria
     */
    public function getGroomParentsAttribute(): ?string
    {
        return TemplateManager::formatParentNames(
            $this->groom_father,
            $this->groom_mother,
            'Bapak & Ibu Keluarga Mempelai Pria'
        );
    }

    /**
     * Accessor untuk nama kedua orang tua mempelai wanita
     */
    public function getBrideParentsAttribute(): ?string
    {
        return TemplateManager::formatParentNames(
            $this->bride_father,
            $this->bride_mother,
            'Bapak & Ibu Keluarga Mempelai Wanita'
        );
    }

    /**
     * Accessor untuk foto cover undangan (menggunakan cover undangan pengguna atau fallback ke default template)
     */
    public function getCoverPhotoUrlAttribute(): string
    {
        $fallback = TemplateManager::getDefaultCoverImage($this->theme ?? $this->category ?? 'chibi-red');

        return TemplateManager::resolvePhotoUrl($this->cover_photo, $fallback);
    }

    /**
     * Accessor alias untuk bank utama (kompatibilitas antar template)
     */
    public function getBankNameAttribute(): ?string
    {
        return $this->bank_name_1;
    }

    public function getAccountNumberAttribute(): ?string
    {
        return $this->bank_account_1;
    }

    public function getAccountNameAttribute(): ?string
    {
        return $this->bank_holder_1;
    }

    /**
     * Accessor alamat venue utama dari event pertama
     */
    public function getVenueAddressAttribute(): ?string
    {
        return $this->events->first()?->address ?? null;
    }
}
