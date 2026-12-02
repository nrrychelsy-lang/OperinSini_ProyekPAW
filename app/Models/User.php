<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Nama route halaman utama sesuai role. */
    public function homeRoute(): string
    {
        return $this->isAdmin() ? 'admin.dashboard' : 'catalog.index';
    }

    /** Link WhatsApp (wa.me) dengan nomor dinormalisasi ke format 62xxx. */
    public function whatsappLink(string $text = ''): ?string
    {
        $n = preg_replace('/\D/', '', (string) $this->phone);
        if ($n === '') {
            return null;
        }
        if (str_starts_with($n, '0')) {
            $n = '62' . substr($n, 1);
        } elseif (str_starts_with($n, '8')) {
            $n = '62' . $n;
        }
        return 'https://wa.me/' . $n . ($text ? '?text=' . rawurlencode($text) : '');
    }
}
