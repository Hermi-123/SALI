<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    #[Fillable(['name', 'email', 'phone', 'message', 'source', 'is_read'])]
    protected $casts = [
        'is_read' => 'boolean',
    ];
}
