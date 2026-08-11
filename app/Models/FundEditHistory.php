<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FundEditHistory extends Model
{
    protected $fillable = ['user_id', 'edited_by', 'currency', 'old_balance', 'new_balance'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}
