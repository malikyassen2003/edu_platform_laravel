@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="background-color: #F7FAFC;">
                <div class="card-header bg-purple text-white" style="background-color: #6B46C1;">
                    <h2 class="mb-0"><i class="fas fa-comments"></i> الدردشة العامة</h2>
                </div>
                <div class="card-body">
                    <div id="messages" class="mb-3" style="max-height: 300px; overflow-y: auto;">
                        @foreach ($messages as $message)
                            <div class="alert alert-secondary mb-2">
                                <strong style="color: #6B46C1;">{{ $message->user ? $message->user->first_name . ' ' . $message->user->last_name : 'Guest' }}:</strong> {{ $message->message }} <span style="color: #2D3748;">({{ $message->created_at->format('H:i') }})</span>
                            </div>
                        @endforeach
                    </div>

                    <form id="chat-form">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="text" id="user_name" name="user_name" class="form-control mb-2" placeholder="اسمك (اختياري)" value="{{ Auth::check() ? Auth::user()->first_name . ' ' . Auth::user()->last_name : '' }}">
                            <input type="text" id="message" name="message" class="form-control" placeholder="اكتب رسالتك..." required>
                            <button type="submit" class="btn btn-purple" style="background-color: #6B46C1; color: white;">إرسال</button>
                        </div>
                    </form>

                    <a href="{{ route('home') }}" class="btn btn-dark-blue mt-2" style="background-color: #2D3748; color: white;">العودة إلى لوحة التحكم</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatForm = document.getElementById('chat-form');
        const userNameInput = document.getElementById('user_name');
        const messageInput = document.getElementById('message');
        const messagesDiv = document.getElementById('messages');

        if (!chatForm || !messageInput || !messagesDiv) {
            console.error('Required elements (chat-form, message, messages) not found.');
            return;
        }

        if (typeof axios === 'undefined' || typeof window.Echo === 'undefined') {
            console.error('Axios or Echo is not loaded. Check the build process or app.js. Fallback URL:', document.querySelector('script[src*="app"]')?.src || 'Not loaded');
            return;
        }

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            const userName = userNameInput.value.trim() || 'Guest_' + Math.floor(Math.random() * 9000 + 1000);
            if (message) {
                axios.post('{{ route('chat.send') }}', {
                    message: message,
                    user_name: userName,
                    _token: '{{ csrf_token() }}'
                })
                .then(response => {
                    if (response.data.success) {
                        messageInput.value = '';
                        userNameInput.value = userName;
                        console.log('Message sent successfully:', response.data);
                    } else {
                        console.error('فشل الإرسال:', response.data);
                    }
                })
                .catch(error => {
                    console.error('خطأ في الاتصال:', error.response ? error.response.data : error.message);
                });
            }
        });

        window.Echo.channel('public-chat')
            .listen('.message-sent', (e) => {
                console.log('New message received:', e); // تسجيل للتحقق
                const messageHtml = `<div class="alert alert-secondary mb-2"><strong style="color: #6B46C1;">${e.userName}:</strong> ${e.message} <span style="color: #2D3748;">(${e.timestamp})</span></div>`;
                messagesDiv.insertAdjacentHTML('beforeend', messageHtml);
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            });
    });
</script>
@endsection