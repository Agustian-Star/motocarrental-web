<?php

namespace App\Models;
namespace App\Http\Controllers\Admin;
namespace App\Models\Motors;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motors extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
