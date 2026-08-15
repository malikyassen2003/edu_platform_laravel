@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="background-color: #F7FAFC;">
                <div class="card-header bg-purple text-white">
                    <h2 class="mb-0"><i class="fas fa-comments"></i> الدردشة الحية</h2>
                </div>
                <div class="card-body">
                    <div id="messages" class="mb-3" style="max-height: 300px; overflow-y: auto;">
                        @foreach ($messages as $message)
                            <div class="alert alert-secondary mb-2">
                                <strong style="color: #6B46C1;">{{ $message->user->fullName() }}:</strong> {{ $message->message }} <span style="color: #2D3748;">({{ $message->created_at->format('H:i') }})</span>
                            </div>
                        @endforeach
                    </div>

                    <form id="chat-form">
                        <div class="input-group mb-3">
                            <input type="text" id="message" name="message" class="form-control" placeholder="اكتب رسالتك...">
                            <button type="submit" class="btn btn-purple">إرسال</button>
                        </div>
                    </form>

                    <a href="{{ route('home') }}" class="btn btn-dark-blue mt-2">العودة إلى لوحة التحكم</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message');
        const messagesDiv = document.getElementById('messages');

        if (!chatForm || !messageInput || !messagesDiv) {
            console.error('One or more DOM elements not found:', { chatForm, messageInput, messagesDiv });
            return;
        }

        chatForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (message) {
                axios.post('/chat/send', { message })
                    .then(response => {
                        if (response.data.success) {
                            messageInput.value = '';
                            console.log('Message sent:', response.data);
                        } else {
                            console.error('Failed to send message:', response.data);
                        }
                    })
                    .catch(error => {
                        console.error('Axios error:', error.response ? error.response.data : error.message);
                    });
            }
        });

        window.Echo.channel('public-chat').listen('.message-sent', (e) => {
            console.log('New message received:', e);
            const messageHtml = `<div class="alert alert-secondary mb-2"><strong style="color: #6B46C1;">${e.userName}:</strong> ${e.message} <span style="color: #2D3748;">(${e.timestamp})</span></div>`;
            messagesDiv.insertAdjacentHTML('beforeend', messageHtml);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });
    });
</script>
@endsection