@extends('layouts.app')
@section('title', 'Messages')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --purple-deep: #0f0a1e;
        --purple-mid: #2d1b69;
        --purple-primary: #7c3aed;
        --purple-light: #a78bfa;
        --purple-pale: #f5f3ff;
        --purple-accent: #c4b5fd;
        --gold: #f59e0b;
        --white: #ffffff;
        --gray-50: #fafafa;
        --gray-100: #f4f4f5;
        --gray-200: #e4e4e7;
        --gray-400: #a1a1aa;
        --gray-600: #52525b;
        --gray-800: #18181b;
        --sidebar-w: 260px;
        --topnav-h: 68px;
        --radius: 16px;
        --radius-sm: 10px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--gray-50); color: var(--gray-800); overflow: hidden; }

    /* SIDEBAR */
    .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--purple-deep); display: flex; flex-direction: column; z-index: 200; overflow: hidden; }
    .sidebar::before { content: ''; position: absolute; top: -60px; right: -60px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(124,58,237,0.35) 0%, transparent 70%); pointer-events: none; }
    .sidebar-logo { padding: 24px 24px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; flex-shrink: 0; }
    .logo-text { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; font-weight: 700; color: white; }
    .logo-sub { font-size: 0.65rem; color: var(--purple-accent); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; display: block; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 0 10px; margin-bottom: 6px; margin-top: 18px; }
    .nav-section-label:first-child { margin-top: 0; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: var(--radius-sm); color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
    .nav-item.active { background: linear-gradient(135deg, var(--purple-primary), #6d28d9); color: white; box-shadow: 0 4px 14px rgba(124,58,237,0.4); }
    .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }
    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(255,255,255,0.07); }
    .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.05); }
    .sidebar-user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 600; flex-shrink: 0; }
    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: white; line-height: 1.2; }
    .sidebar-user-role { font-size: 0.68rem; color: var(--purple-accent); }

    /* TOP NAV */
    .top-nav { position: fixed; top: 0; left: 0; right: 0; height: var(--topnav-h); background: var(--white); border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 28px 0 calc(var(--sidebar-w) + 28px); z-index: 100; box-shadow: var(--shadow-sm); }
    .top-nav-title { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-weight: 600; color: var(--purple-deep); }
    .top-nav-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 1px; }
    .nav-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; }

    /* CHAT LAYOUT */
    .chat-wrapper {
        margin-left: var(--sidebar-w);
        margin-top: var(--topnav-h);
        height: calc(100vh - var(--topnav-h));
        display: flex;
    }

    /* CONVERSATIONS LIST */
    .conversations-panel {
        width: 300px;
        flex-shrink: 0;
        background: white;
        border-right: 1px solid var(--gray-200);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .conversations-header {
        padding: 20px;
        border-bottom: 1px solid var(--gray-100);
    }

    .conversations-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem; font-weight: 700;
        color: var(--purple-deep); margin-bottom: 12px;
    }

    .search-conv {
        width: 100%; padding: 9px 14px 9px 36px;
        background: var(--gray-50); border: 1px solid var(--gray-200);
        border-radius: var(--radius-sm); font-size: 0.85rem;
        font-family: 'DM Sans', sans-serif; outline: none;
        position: relative;
    }

    .search-conv-wrapper { position: relative; }
    .search-conv-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--gray-400); font-size: 0.8rem; }

    .new-chat-section {
        padding: 12px 20px;
        border-bottom: 1px solid var(--gray-100);
    }

    .new-chat-label { font-size: 0.72rem; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; }

    .chat-partner {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 10px; border-radius: var(--radius-sm);
        cursor: pointer; transition: background 0.15s; text-decoration: none;
    }

    .chat-partner:hover { background: var(--purple-pale); }

    .partner-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 0.72rem; font-weight: 600; flex-shrink: 0;
    }

    .partner-name { font-size: 0.82rem; font-weight: 500; color: var(--gray-800); }
    .partner-role { font-size: 0.7rem; color: var(--gray-400); }

    .conversations-list { flex: 1; overflow-y: auto; }

    .conv-item {
        display: flex; align-items: center; gap: 12px;
        padding: 14px 20px; cursor: pointer;
        transition: background 0.15s; border-bottom: 1px solid var(--gray-100);
        text-decoration: none;
    }

    .conv-item:hover { background: var(--gray-50); }
    .conv-item.active { background: var(--purple-pale); }

    .conv-avatar {
        width: 42px; height: 42px; border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-deep), var(--purple-primary));
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 0.85rem; font-weight: 600; flex-shrink: 0;
        position: relative;
    }

    .conv-online {
        position: absolute; bottom: 1px; right: 1px;
        width: 10px; height: 10px; background: #22c55e;
        border-radius: 50%; border: 2px solid white;
    }

    .conv-info { flex: 1; min-width: 0; }
    .conv-name { font-size: 0.875rem; font-weight: 600; color: var(--gray-800); }
    .conv-last { font-size: 0.75rem; color: var(--gray-400); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .conv-unread { background: var(--purple-primary); color: white; font-size: 0.65rem; font-weight: 700; padding: 2px 7px; border-radius: 20px; flex-shrink: 0; }

    /* CHAT AREA */
    .chat-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        height: 100%;
        background: var(--gray-50);
    }

    .chat-header {
        padding: 16px 24px;
        background: white;
        border-bottom: 1px solid var(--gray-200);
        display: flex; align-items: center; gap: 14px;
        flex-shrink: 0;
    }

    .chat-header-avatar {
        width: 42px; height: 42px; border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 0.9rem; font-weight: 600;
    }

    .chat-header-name { font-weight: 600; color: var(--gray-800); font-size: 0.95rem; }
    .chat-header-status { font-size: 0.75rem; color: #22c55e; display: flex; align-items: center; gap: 4px; }
    .chat-header-status::before { content: ''; width: 7px; height: 7px; background: #22c55e; border-radius: 50%; display: inline-block; }

    /* MESSAGES */
    .messages-container {
        flex: 1; overflow-y: auto;
        padding: 24px; display: flex;
        flex-direction: column; gap: 12px;
    }

    .message-bubble { display: flex; gap: 10px; max-width: 70%; }
    .message-bubble.sent { align-self: flex-end; flex-direction: row-reverse; }
    .message-bubble.received { align-self: flex-start; }

    .bubble-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 0.7rem; font-weight: 600;
        flex-shrink: 0; align-self: flex-end;
    }

    .bubble-content { display: flex; flex-direction: column; gap: 4px; }

    .bubble-text {
        padding: 10px 14px; border-radius: 16px;
        font-size: 0.875rem; line-height: 1.5;
        word-break: break-word;
    }

    .sent .bubble-text {
        background: linear-gradient(135deg, var(--purple-primary), #6d28d9);
        color: white; border-bottom-right-radius: 4px;
    }

    .received .bubble-text {
        background: white; color: var(--gray-800);
        border: 1px solid var(--gray-200);
        border-bottom-left-radius: 4px;
        box-shadow: var(--shadow-sm);
    }

    .bubble-time { font-size: 0.7rem; color: var(--gray-400); }
    .sent .bubble-time { text-align: right; }

    /* EMPTY STATE */
    .chat-empty {
        flex: 1; display: flex; align-items: center;
        justify-content: center; flex-direction: column;
        gap: 12px; color: var(--gray-400); text-align: center;
        padding: 40px;
    }

    .chat-empty i { font-size: 3rem; opacity: 0.3; }
    .chat-empty h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: var(--purple-deep); }
    .chat-empty p { font-size: 0.875rem; }

    /* MESSAGE INPUT */
    .message-input-area {
        padding: 16px 24px;
        background: white;
        border-top: 1px solid var(--gray-200);
        display: flex; gap: 12px; align-items: flex-end;
        flex-shrink: 0;
    }

    .message-input {
        flex: 1; padding: 12px 16px;
        background: var(--gray-50); border: 1px solid var(--gray-200);
        border-radius: 24px; font-size: 0.9rem;
        font-family: 'DM Sans', sans-serif; color: var(--gray-800);
        outline: none; resize: none; max-height: 120px;
        transition: all 0.2s; line-height: 1.5;
    }

    .message-input:focus {
        border-color: var(--purple-accent);
        background: white;
        box-shadow: 0 0 0 3px rgba(196,181,253,0.2);
    }

    .send-btn {
        width: 44px; height: 44px; border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-primary), #6d28d9);
        color: white; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; transition: all 0.2s; flex-shrink: 0;
    }

    .send-btn:hover { transform: scale(1.08); box-shadow: 0 4px 14px rgba(124,58,237,0.4); }
    .send-btn:disabled { opacity: 0.5; cursor: not-allowed; }
</style>

<!-- SIDEBAR -->

<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="logo-text">LearnHub</div>
            <span class="logo-sub">{{ auth()->user()->role === 'tutor' ? 'Tutor Portal' : 'Student Portal' }}</span>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-item"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="#" class="nav-item"><i class="bi bi-calendar3"></i> My Lessons</a>
        @if(auth()->user()->role === 'student')
            <a href="{{ route('student.tutors') }}" class="nav-item"><i class="bi bi-people-fill"></i> Find Tutors</a>
        @endif
        <a href="{{ route('messages.index') }}" class="nav-item active"><i class="bi bi-chat-dots-fill"></i> Messages</a>
        <div class="nav-section-label">Account</div>
        <a href="{{ route('profile.edit') }}" class="nav-item"><i class="bi bi-person-fill"></i> Profile</a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
            @csrf
            <button type="submit" style="width:100%;padding:10px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:10px;color:#a1a1aa;font-size:0.85rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<!-- TOP NAV -->

<div class="top-nav">
    <div>
        <div class="top-nav-title">Messages</div>
        <div class="top-nav-sub">Chat with your {{ auth()->user()->role === 'student' ? 'tutors' : 'students' }}</div>
    </div>
    <div class="nav-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
</div>

<!-- CHAT WRAPPER -->

<div class="chat-wrapper">


<!-- CONVERSATIONS PANEL -->
<div class="conversations-panel">
    <div class="conversations-header">
        <div class="conversations-title">Chats</div>
        <div class="search-conv-wrapper">
            <i class="bi bi-search search-conv-icon"></i>
            <input type="text" class="search-conv" placeholder="Search conversations...">
        </div>
    </div>

    <!-- New Chat Partners -->
    @if(isset($chatPartners) && $chatPartners->count() > 0)
    <div class="new-chat-section">
        <div class="new-chat-label">
            {{ auth()->user()->role === 'student' ? 'Available Tutors' : 'Your Students' }}
        </div>
        @foreach($chatPartners->take(5) as $partner)
            <a href="{{ route('messages.show', $partner->id) }}" class="chat-partner">
                <div class="partner-avatar">{{ strtoupper(substr($partner->name, 0, 2)) }}</div>
                <div>
                    <div class="partner-name">{{ $partner->name }}</div>
                    <div class="partner-role">{{ ucfirst($partner->role) }}</div>
                </div>
            </a>
        @endforeach
    </div>
    @endif

    <!-- Conversations -->
    <div class="conversations-list">
        @forelse($conversations as $conv)
            <a href="{{ route('messages.show', $conv->id) }}"
               class="conv-item {{ isset($user) && $user->id === $conv->id ? 'active' : '' }}">
                <div class="conv-avatar">
                    {{ strtoupper(substr($conv->name, 0, 2)) }}
                    <div class="conv-online"></div>
                </div>
                <div class="conv-info">
                    <div class="conv-name">{{ $conv->name }}</div>
                    <div class="conv-last">Click to open chat</div>
                </div>
            </a>
        @empty
            <div style="padding: 20px; text-align: center; color: var(--gray-400); font-size: 0.85rem;">
                No conversations yet
            </div>
        @endforelse
    </div>
</div>

<!-- CHAT AREA -->
<div class="chat-area">
    @if(isset($user))
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="chat-header-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <div>
                <div class="chat-header-name">{{ $user->name }}</div>
                <div class="chat-header-status">Online</div>
            </div>
        </div>

        <!-- Messages -->
        <div class="messages-container" id="messagesContainer">
            @forelse($messages ?? [] as $message)
                <div class="message-bubble {{ $message->sender_id === auth()->id() ? 'sent' : 'received' }}"
                     data-id="{{ $message->id }}">
                    @if($message->sender_id !== auth()->id())
                        <div class="bubble-avatar">{{ strtoupper(substr($message->sender->name, 0, 2)) }}</div>
                    @endif
                    <div class="bubble-content">
                        <div class="bubble-text">{{ $message->content }}</div>
                        <div class="bubble-time">{{ $message->created_at->format('g:i A') }}</div>
                    </div>
                </div>
            @empty
                <div style="text-align:center; color: var(--gray-400); font-size:0.875rem; margin-top: 40px;">
                    Start the conversation with {{ $user->name }}!
                </div>
            @endforelse
        </div>

        <!-- Message Input -->
        <div class="message-input-area">
            <textarea
                class="message-input"
                id="messageInput"
                placeholder="Type a message..."
                rows="1"
            ></textarea>
            <button class="send-btn" id="sendBtn" onclick="sendMessage()">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>

    @else
        <!-- Empty State -->
        <div class="chat-empty">
            <i class="bi bi-chat-dots"></i>
            <h3>Your Messages</h3>
            <p>Select a conversation or start a new chat from the list on the left.</p>
        </div>
    @endif
</div>


</div>

@if(isset($user))

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

<script>
    const authUserId = {{ auth()->id() }};
    const receiverId = {{ $user->id }};
    const sendUrl = '{{ route('messages.send', $user->id) }}';
    const csrfToken = '{{ csrf_token() }}';

    // Scroll to bottom
    function scrollToBottom() {
        const container = document.getElementById('messagesContainer');
        container.scrollTop = container.scrollHeight;
    }

    scrollToBottom();

    // Auto-resize textarea
    const input = document.getElementById('messageInput');
    input.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 120) + 'px';
    });

    // Send on Enter (Shift+Enter for newline)
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Send message
    async function sendMessage() {
        const content = input.value.trim();
        if (!content) return;

        const btn = document.getElementById('sendBtn');
        btn.disabled = true;
        input.value = '';
        input.style.height = 'auto';

        // Optimistic UI - add message immediately
        appendMessage({
            content: content,
            sender_id: authUserId,
            created_at: new Date().toLocaleTimeString('en-US', {hour: 'numeric', minute:'2-digit'}),
        }, true);

        try {
            const response = await fetch(sendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ content })
            });

            const data = await response.json();
            if (!data.success) console.error('Failed to send message');
        } catch (error) {
            console.error('Error:', error);
        }

        btn.disabled = false;
        input.focus();
    }

    // Append message to chat
    function appendMessage(message, isSent) {
        const container = document.getElementById('messagesContainer');
        const div = document.createElement('div');
        div.className = `message-bubble ${isSent ? 'sent' : 'received'}`;
        div.innerHTML = `
            ${!isSent ? `<div class="bubble-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>` : ''}
            <div class="bubble-content">
                <div class="bubble-text">${escapeHtml(message.content)}</div>
                <div class="bubble-time">${message.created_at}</div>
            </div>
        `;
        container.appendChild(div);
        scrollToBottom();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    // Laravel Echo / Reverb for real-time
    window.Pusher = Pusher;

    const echo = new Echo({
        broadcaster: 'reverb',
        key: '{{ env('REVERB_APP_KEY') }}',
        wsHost: '{{ env('REVERB_HOST', '127.0.0.1') }}',
        wsPort: {{ env('REVERB_PORT', 8080) }},
        wssPort: {{ env('REVERB_PORT', 8080) }},
        forceTLS: false,
        enabledTransports: ['ws'],
    });

    const ids = [authUserId, receiverId].sort((a, b) => a - b);
    const channelName = `chat.${ids[0]}.${ids[1]}`;

    echo.private(channelName)
        .listen('MessageSent', (data) => {
            if (data.sender_id !== authUserId) {
                appendMessage(data, false);
            }
        });
</script>

@endif

@endsection