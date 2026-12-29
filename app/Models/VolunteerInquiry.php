<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VolunteerInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'month',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'month' => 'integer',
            'read_at' => 'datetime',
        ];
    }

    public function markRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }
}
