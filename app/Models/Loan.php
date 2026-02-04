<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Tool;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tool_id',
        'user_id',
        'approved_by',
        'loan_date',
        'return_date',
        'status',
        'fine'
    ];

    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
