<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmerQuery extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'status', 'reply', 'replied_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function repliedBy()
    {
        return $this->belongsTo(User::class, 'replied_by');
    }
}
