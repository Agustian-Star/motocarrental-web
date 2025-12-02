<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message\Message;
use Illuminate\Http\Request;

class MesssageController extends Controller
{
    public function index()
    {
        $message = Message::latest()->get();
        return view('admin.message.index', compact('message'));
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->back()->with([
            'message' => 'data berhasil dihapus',
            'alerty-type' => 'danger'
        ]);
    }
}
