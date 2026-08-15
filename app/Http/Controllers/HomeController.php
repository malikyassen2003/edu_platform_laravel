<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $unreadMessagesCount = Message::where('receiver_id', Auth::id())->whereNull('read_at')->count();
        return view('home', compact('unreadMessagesCount'));
    }
}