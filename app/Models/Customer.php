<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'table_id', 'logged_in_at', 'logged_out_at'];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}
