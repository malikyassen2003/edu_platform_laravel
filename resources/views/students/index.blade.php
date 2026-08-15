@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="background-color: #F7FAFC;">
                <div class="card-header bg-purple text-white">
                    <h2 class="mb-0"><i class="fas fa-comments"></i> الدردشة العامة</h2>
                </div>
                <div class="card-body">
                    <div id="messages" class="mb-3" style="max-height: 300px; overflow-y: auto;">
                        @foreach ($messages as $message)
                            <div class="alert alert-secondary mb-2">
                                <strong style="color: #6B46C1;">{{ $message->user->name }}:</strong> {{ $message->message }} <span style="color: #2D3748;">({{ $message->created_at->format('H:i') }})</span>
                            </div>
                        @endforeach
                    </div>

                    <form id="chat-form">
                        <div class="input-group mb-3">
                            <input type="text" id="message" class="form-control" placeholder="اكتب رسالتك..." required>
                            <button type="submit" class="btn btn-purple">إرسال</button>
                        </div>
                    </form>

                    <a href="{{ route('home') }}" class="btn btn-dark-blue mt-2">العودة إلى لوحة التحكم</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    // تهيئة Pusher
    const pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', {
        cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
        encrypted: true
    });

    document.addEventListener('DOMContentLoaded', function() {
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message');
        const messagesDiv = document.getElementById('messages');

        // إرسال الرسالة
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (message) {
                axios.post('{{ route('chat.send') }}', { message })
                    .then(response => {
                        if (response.data.success) {
                            messageInput.value = '';
                        } else {
                            console.error('فشل الإرسال:', response.data);
                        }
                    })
                    .catch(error => {
                        console.error('خطأ في الاتصال:', error);
                    });
            }
        });

        // الاستماع للحدث من قناة public-chat
        const channel = pusher.subscribe('public-chat');
        channel.bind('message-sent', function(e) {
            const newMessage = `<div class="alert alert-secondary mb-2">
                <strong style="color: #6B46C1;">${e.userName}:</strong> ${e.message} <span style="color: #2D3748;">(${e.timestamp})</span>
            </div>`;
            messagesDiv.innerHTML += newMessage;
            messagesDiv.scrollTop = messagesDiv.scrollHeight; // التمرير إلى الأسفل
        });
    });
</script>
@endsection