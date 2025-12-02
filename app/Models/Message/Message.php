<?php

namespace App\Models;
namespace App\Http\Controllers\Admin;
namespace App\Models\Message;
use Illuminate\Database\Eloquent;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
   //use HasFactory;

    protected $guarded = ['id','created_at', 'updated_at'];
}
