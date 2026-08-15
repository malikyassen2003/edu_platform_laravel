<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\MyEvent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:chat', ['only' => ['index', 'sendMessage']]);
    }

    public function index($receiverId)
    {
        $receiver = User::findOrFail($receiverId);
        $isTeacher = Auth::user()->hasRole('teacher');
        $messages = Message::where(function ($q) use ($receiverId) {
            $q->where('user_id', Auth::id())->where('receiver_id', $receiverId);
        })->orWhere(function ($q) use ($receiverId) {
            $q->where('user_id', $receiverId)->where('receiver_id', Auth::id());
        })->orderBy('created_at', 'asc')->get();

        Message::where('receiver_id', Auth::id())->where('user_id', $receiverId)->update(['read_at' => now()]);

        // تحديد الطلاب أو المعلمين بناءً على الدور
        $contacts = $isTeacher ? User::where('role', 'student')->get() : User::where('role', 'teacher')->get();

        return view('chat.index', compact('messages', 'receiver', 'contacts'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required_without:attachment|string|max:1000',
            'attachment' => 'required_without:message|image|max:2048',
            'receiver_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        $receiverId = $request->input('receiver_id');

        // تحقق إن المرسل معلم ويراسل طالب، أو طالب ويراسل معلم
        $isTeacher = $user->hasRole('teacher');
        $receiver = User::findOrFail($receiverId);
        if ($isTeacher && !$receiver->hasRole('student')) {
            return response()->json(['success' => false, 'error' => 'يمكنك التواصل مع الطلاب فقط'], 403);
        }
        if (!$isTeacher && !$receiver->hasRole('teacher')) {
            return response()->json(['success' => false, 'error' => 'يمكنك التواصل مع المعلمين فقط'], 403);
        }

        $data = [
            'user_id' => $user->id,
            'receiver_id' => $receiverId,
            'message' => $request->input('message', ''),
        ];

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('messages', 'public');
        }

        $newMessage = Message::create($data);

        event(new MyEvent($data['message'], $user->first_name . ' ' . $user->last_name, $newMessage->created_at->format('H:i'), $receiverId));

        // إشعار للمستلم
        $receiver->notify(new \App\Notifications\NewMessageNotification($newMessage));

        return response()->json(['success' => true]);
    }
}