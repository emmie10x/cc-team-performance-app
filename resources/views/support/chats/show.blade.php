@extends('layouts.app')

@section('content')
@include('support.partials.styles')

@php
    $otherRole = $otherParticipant->role instanceof \App\UserRole
        ? $otherParticipant->role->value
        : (string) $otherParticipant->role;

    $roleLabels = [
        'super_admin' => 'Super Admin',
        'admin' => 'Admin / TL',
        'qa' => 'QA',
        'mis' => 'MIS',
        'counsellor' => 'Counsellor',
    ];

    $otherRoleLabel = $roleLabels[$otherRole] ?? ucfirst(str_replace('_', ' ', $otherRole));
    $otherInitials = collect(preg_split('/\s+/', trim($otherParticipant->name ?? '?')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->implode('');
    $previousMessageDate = null;
@endphp

<style>
    .sc-chat-fullscreen {
        --sc-blue: #155eef;
        --sc-blue-dark: #1048bd;
        --sc-ink: #12264b;
        --sc-muted: #647895;
        --sc-border: #dce6f4;
        width: 100%;
        height: calc(100dvh - 12px);
        min-height: 560px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
        color: var(--sc-ink);
        background: #f3f7ff;
        border-radius: 0;
    }

    .sc-chat-topbar {
        flex: 0 0 66px;
        min-height: 66px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 0 clamp(16px, 2.2vw, 34px);
        color: #fff;
        background: linear-gradient(105deg, #103b83 0%, #1555b6 58%, #1768d7 100%);
        box-shadow: 0 4px 16px rgba(14, 55, 125, .16);
        position: relative;
        z-index: 1;
    }
    .sc-chat-topbar::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: .16;
        background: linear-gradient(145deg, transparent 58%, rgba(255,255,255,.28) 58%, transparent 82%);
    }
    .sc-chat-topbar-left,
    .sc-chat-topbar-right { display: flex; align-items: center; gap: 13px; min-width: 0; position: relative; z-index: 1; }
    .sc-chat-back {
        display: inline-flex;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 12px;
        color: #fff;
        background: rgba(255,255,255,.10);
        text-decoration: none;
        font-size: 21px;
        line-height: 1;
        transition: background .18s ease;
    }
    .sc-chat-back:hover { background: rgba(255,255,255,.2); color: #fff; }
    .sc-chat-top-title { min-width: 0; }
    .sc-chat-top-title h1 { margin: 0; color: #fff; font-size: 19px; line-height: 1.2; font-weight: 750; letter-spacing: -.01em; }
    .sc-chat-top-subtitle { margin-top: 4px; color: rgba(255,255,255,.82); font-size: 11px; line-height: 1.3; }
    .sc-chat-all-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 8px 14px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 11px;
        background: rgba(255,255,255,.12);
        color: #fff;
        text-decoration: none;
        white-space: nowrap;
        font-size: 12px;
        font-weight: 700;
        transition: background .18s ease;
    }
    .sc-chat-all-link:hover { background: rgba(255,255,255,.22); color: #fff; }

    .sc-chat-partnerbar {
        flex: 0 0 auto;
        min-height: 88px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 13px clamp(18px, 2.4vw, 38px);
        background: #fff;
        border-bottom: 1px solid var(--sc-border);
    }
    .sc-chat-partner { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .sc-chat-partner-avatar {
        width: 50px;
        height: 50px;
        flex: 0 0 50px;
        display: grid;
        place-items: center;
        border: 1px solid #d8e6ff;
        border-radius: 50%;
        background: linear-gradient(145deg, #e7f0ff, #d9e8ff);
        color: #174db6;
        font-size: 15px;
        font-weight: 800;
    }
    .sc-chat-partner-details { min-width: 0; }
    .sc-chat-partner-name { overflow-wrap: anywhere; color: #142b55; font-size: 16px; line-height: 1.25; font-weight: 750; }
    .sc-chat-partner-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; margin-top: 5px; color: #6d7f9b; font-size: 11px; }
    .sc-chat-online-indicator { display: inline-flex; align-items: center; gap: 6px; color: #25834d; font-weight: 650; }
    .sc-chat-online-dot { width: 8px; height: 8px; border-radius: 50%; background: #16a34a; box-shadow: 0 0 0 3px rgba(22,163,74,.10); }
    .sc-chat-online-indicator.is-offline { color: #7b8798; font-weight: 500; }
    .sc-chat-online-indicator.is-offline .sc-chat-online-dot { background: #a5b0bf; box-shadow: none; }
    .sc-chat-star-form { margin: 0; }
    .sc-chat-star-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 13px;
        border: 1px solid #d4e0f1;
        border-radius: 11px;
        background: #fff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background .18s ease, border-color .18s ease;
    }
    .sc-chat-star-btn:hover { background: #f4f8ff; border-color: #a9c7f5; }
    .sc-chat-star-btn.is-starred { color: #a66b00; background: #fffbeb; border-color: #f1d18d; }

    .sc-chat-board {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
        gap: 22px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 24px clamp(18px, 5vw, 76px) 28px;
        background:
            radial-gradient(ellipse at 50% 0%, rgba(255,255,255,.98) 0%, rgba(249,252,255,.95) 48%, rgba(237,244,255,.92) 100%);
        scroll-behavior: smooth;
    }
    .sc-chat-date-divider {
        align-self: center;
        margin: 0 0 2px;
        padding: 7px 14px;
        border: 1px solid #dce7fb;
        border-radius: 999px;
        background: #eaf1ff;
        color: #49648e;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .01em;
    }
    .sc-chat-message-row {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        align-self: flex-start;
        max-width: min(78%, 920px);
    }
    .sc-chat-message-row.mine { align-self: flex-end; justify-content: flex-end; }
    .sc-chat-message-avatar {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        margin-bottom: 3px;
        border: 1px solid #d9e7ff;
        border-radius: 50%;
        background: #e6efff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 800;
    }
    .sc-chat-message-stack { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; }
    .sc-chat-message-row.mine .sc-chat-message-stack { align-items: flex-end; }
    .sc-chat-message-bubble {
        max-width: 100%;
        min-width: 116px;
        padding: 13px 16px 10px;
        border: 1px solid #dfe7f2;
        border-radius: 17px 17px 17px 6px;
        background: #fff;
        box-shadow: 0 4px 13px rgba(20, 48, 91, .045);
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }
    .sc-chat-message-row.mine .sc-chat-message-bubble {
        border-color: #c4d9ff;
        border-radius: 17px 17px 6px 17px;
        background: linear-gradient(145deg, #eef5ff 0%, #e3eeff 100%);
        box-shadow: 0 4px 14px rgba(37,99,235,.075);
    }
    .sc-chat-message-sender { margin-bottom: 6px; color: #315b9c; font-size: 11px; font-weight: 800; }
    .sc-chat-message-row.mine .sc-chat-message-sender { color: #155eef; }
    .sc-chat-message-body { color: #1e2f4d; font-size: 14px; line-height: 1.55; }
    .sc-chat-message-meta { display: flex; align-items: center; justify-content: flex-end; gap: 6px; margin-top: 7px; min-height: 14px; }
    .sc-chat-message-time { color: #8598b5; font-size: 10px; white-space: nowrap; }
    .sc-chat-message-ticks { color: #8a9bb2; font-size: 13px; line-height: 1; letter-spacing: -4px; padding-right: 3px; font-weight: 800; }
    .sc-chat-message-ticks.is-read { color: #1670ee; }
    .sc-chat-empty-state { margin: auto; padding: 38px 20px; color: #718096; text-align: center; font-size: 13px; }
    .sc-chat-empty-icon { width: 54px; height: 54px; display: grid; place-items: center; margin: 0 auto 13px; border-radius: 17px; background: #eaf2ff; color: #2563eb; font-size: 23px; }

    .sc-chat-compose-area {
        flex: 0 0 auto;
        padding: 13px clamp(14px, 2vw, 30px) 12px;
        border-top: 1px solid #dfe8f5;
        background: rgba(255,255,255,.98);
        box-shadow: 0 -4px 16px rgba(18,44,86,.025);
    }
    .sc-chat-composer { display: flex; align-items: flex-end; gap: 10px; }
    .sc-chat-composer-field { flex: 1; min-width: 0; }
    .sc-chat-composer textarea {
        display: block;
        width: 100%;
        min-height: 50px;
        max-height: 116px;
        resize: none;
        box-sizing: border-box;
        border: 1px solid #cddcf0;
        border-radius: 14px;
        padding: 14px 16px;
        background: #fbfdff;
        color: #172033;
        font: inherit;
        font-size: 14px;
        line-height: 1.45;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }
    .sc-chat-composer textarea:focus { border-color: #8db5f7; background: #fff; box-shadow: 0 0 0 3px rgba(37,99,235,.08); }
    .sc-chat-composer textarea::placeholder { color: #91a1b8; }
    .sc-chat-send {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-width: 104px;
        min-height: 50px;
        padding: 11px 18px;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #1766ef, #124bd0);
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 5px 14px rgba(26,91,218,.19);
        transition: filter .18s ease, transform .18s ease;
    }
    .sc-chat-send:hover { filter: brightness(.97); transform: translateY(-1px); }
    .sc-chat-send:disabled { opacity: .65; cursor: wait; transform: none; }
    .sc-chat-expiry-note { display: flex; align-items: center; gap: 8px; margin-top: 9px; padding: 8px 11px; border-radius: 9px; background: #edf4ff; color: #526987; font-size: 10px; line-height: 1.4; }
    .sc-chat-expiry-note strong { color: #405979; font-weight: 750; }
    .sc-chat-status { min-height: 14px; margin: 4px 2px 0; color: #64748b; font-size: 10px; }

    @media (max-width: 760px) {
        .sc-chat-fullscreen { height: calc(100dvh - 8px); min-height: 470px; }
        .sc-chat-topbar { flex-basis: 58px; min-height: 58px; padding: 0 12px; gap: 8px; }
        .sc-chat-back { width: 35px; height: 35px; flex-basis: 35px; border-radius: 10px; }
        .sc-chat-topbar-left { gap: 9px; }
        .sc-chat-top-title h1 { font-size: 16px; }
        .sc-chat-top-subtitle { font-size: 9px; }
        .sc-chat-all-link { min-height: 34px; padding: 7px 9px; font-size: 10px; }
        .sc-chat-partnerbar { min-height: 72px; padding: 10px 12px; gap: 8px; }
        .sc-chat-partner { gap: 9px; }
        .sc-chat-partner-avatar { width: 42px; height: 42px; flex-basis: 42px; font-size: 13px; }
        .sc-chat-partner-name { font-size: 13px; }
        .sc-chat-partner-meta { font-size: 10px; gap: 5px; margin-top: 4px; }
        .sc-chat-star-btn { min-height: 33px; padding: 6px 9px; font-size: 10px; }
        .sc-chat-board { gap: 15px; padding: 16px 10px 18px; }
        .sc-chat-message-row { max-width: 92%; gap: 7px; }
        .sc-chat-message-avatar { width: 27px; height: 27px; flex-basis: 27px; font-size: 9px; }
        .sc-chat-message-bubble { min-width: 92px; padding: 10px 12px 8px; border-radius: 14px 14px 14px 5px; }
        .sc-chat-message-sender { font-size: 10px; margin-bottom: 5px; }
        .sc-chat-message-body { font-size: 12px; line-height: 1.5; }
        .sc-chat-message-time { font-size: 9px; }
        .sc-chat-message-ticks { font-size: 12px; }
        .sc-chat-compose-area { padding: 9px 9px 8px; }
        .sc-chat-composer { gap: 7px; }
        .sc-chat-composer textarea { min-height: 45px; max-height: 94px; padding: 11px 12px; font-size: 12px; border-radius: 11px; }
        .sc-chat-send { min-width: 68px; min-height: 44px; padding: 8px 10px; font-size: 11px; border-radius: 10px; }
        .sc-chat-expiry-note { margin-top: 7px; padding: 6px 8px; font-size: 9px; }
        .sc-chat-status { font-size: 9px; }
    }
    @media (max-width: 380px) {
        .sc-chat-top-subtitle { display: none; }
        .sc-chat-all-link span { display: none; }
        .sc-chat-all-link { min-width: 34px; }
        .sc-chat-partner-meta .sc-chat-meta-divider { display: none; }
        .sc-chat-partner-meta { max-width: 190px; }
    }
</style>

<div class="sc-chat-fullscreen">
    <div class="sc-chat-topbar">
        <div class="sc-chat-topbar-left">
            <a class="sc-chat-back" href="{{ route('support.chats.index') }}" aria-label="Back to all chats">←</a>
            <div class="sc-chat-top-title">
                <h1>Private Chat</h1>
                <div class="sc-chat-top-subtitle">One-to-one conversation · Messages expire after 72 hours</div>
            </div>
        </div>
        <div class="sc-chat-topbar-right">
            <a class="sc-chat-all-link" href="{{ route('support.chats.index') }}"><span aria-hidden="true">☷</span><span>All chats</span></a>
        </div>
    </div>

    <main class="sc-chat-main" style="display:flex;flex:1 1 auto;min-height:0;flex-direction:column;overflow:hidden;background:#fff;">
        <header class="sc-chat-partnerbar">
            <div class="sc-chat-partner">
                <div class="sc-chat-partner-avatar">{{ mb_strtoupper($otherInitials ?: '?') }}</div>
                <div class="sc-chat-partner-details">
                    <div class="sc-chat-partner-name">{{ $otherParticipant->name }}</div>
                    <div class="sc-chat-partner-meta">
                        <span>{{ $otherRoleLabel }}</span>
                        <span class="sc-chat-meta-divider" aria-hidden="true">·</span>
                        <span id="scChatPresence" class="sc-chat-online-indicator {{ $otherIsOnline ? '' : 'is-offline' }}" aria-live="polite">
                            <span class="sc-chat-online-dot" aria-hidden="true"></span>
                            <span id="scChatPresenceText">{{ $otherIsOnline ? 'Online' : 'Offline' }}</span>
                        </span>
                    </div>
                </div>
            </div>
            <form class="sc-chat-star-form" method="POST" action="{{ route('support.chats.star', $conversation) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="return_to" value="chat">
                <button class="sc-chat-star-btn {{ $isStarred ? 'is-starred' : '' }}" type="submit" aria-label="{{ $isStarred ? 'Remove star from conversation' : 'Star conversation' }}">
                    <span aria-hidden="true">{{ $isStarred ? '★' : '☆' }}</span>
                    <span>{{ $isStarred ? 'Starred' : 'Star' }}</span>
                </button>
            </form>
        </header>

        <div
            id="scChatMessages"
            class="sc-chat-board"
            data-current-user="{{ auth()->id() }}"
            data-messages-url="{{ route('support.chats.messages', $conversation) }}"
            aria-live="polite"
            aria-label="Chat messages"
        >
            @forelse ($messages as $message)
                @php
                    $mine = (int) $message->sender_user_id === (int) auth()->id();
                    $senderName = $mine ? 'You' : ($message->sender?->name ?? 'Former user');
                    $senderInitial = mb_strtoupper(mb_substr($senderName, 0, 1));
                    $messageDate = $message->created_at?->format('Y-m-d');
                    $messageRead = (bool) ($message->is_read_by_recipient ?? false);
                @endphp
                @if ($messageDate !== $previousMessageDate)
                    <div class="sc-chat-date-divider">{{ $message->created_at?->format('d F Y') }}</div>
                    @php($previousMessageDate = $messageDate)
                @endif
                <div class="sc-chat-message-row {{ $mine ? 'mine' : '' }}" data-message-id="{{ $message->id }}">
                    @unless ($mine)
                        <div class="sc-chat-message-avatar">{{ $senderInitial }}</div>
                    @endunless
                    <div class="sc-chat-message-stack">
                        <div class="sc-chat-message-bubble">
                            <div class="sc-chat-message-sender">{{ $senderName }}</div>
                            <div class="sc-chat-message-body">{{ $message->body }}</div>
                            <div class="sc-chat-message-meta">
                                <span class="sc-chat-message-time">{{ $message->created_at?->format('h:i A') }}</span>
                                @if ($mine)
                                    <span class="sc-chat-message-ticks {{ $messageRead ? 'is-read' : '' }}" title="{{ $messageRead ? 'Read by recipient' : 'Sent' }}" aria-label="{{ $messageRead ? 'Read by recipient' : 'Sent' }}">{{ $messageRead ? '✓✓' : '✓' }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="sc-chat-empty-state">
                    <div class="sc-chat-empty-icon" aria-hidden="true">✉</div>
                    <strong>This is the beginning of your conversation.</strong>
                    <div style="margin-top:5px">Send a private message to get started.</div>
                </div>
            @endforelse
        </div>

        <footer class="sc-chat-compose-area">
            <form id="scChatForm" class="sc-chat-composer" method="POST" action="{{ route('support.chats.messages.store', $conversation) }}">
                @csrf
                <div class="sc-chat-composer-field">
                    <textarea id="scChatBody" name="body" rows="1" maxlength="3000" placeholder="Write a private message…" required aria-label="Write a private message"></textarea>
                </div>
                <button id="scChatSend" class="sc-chat-send" type="submit"><span>Send</span><span aria-hidden="true">➤</span></button>
            </form>
            <div class="sc-chat-expiry-note">
                <span aria-hidden="true">ⓘ</span>
                <span><strong>Messages automatically disappear 72 hours after sending.</strong> Only the two participants can access this conversation.</span>
            </div>
            <div id="scChatStatus" class="sc-chat-status" role="status" aria-live="polite"></div>
        </footer>
    </main>
</div>

<script>
(() => {
    const board = document.getElementById('scChatMessages');
    const form = document.getElementById('scChatForm');
    const textarea = document.getElementById('scChatBody');
    const sendButton = document.getElementById('scChatSend');
    const status = document.getElementById('scChatStatus');
    const presence = document.getElementById('scChatPresence');
    const presenceText = document.getElementById('scChatPresenceText');
    if (!board || !form || !textarea || !sendButton) return;

    const currentUserId = Number(board.dataset.currentUser);
    const messagesUrl = board.dataset.messagesUrl;
    const csrf = form.querySelector('input[name="_token"]')?.value || '';
    let polling = false;

    const asDate = (value) => {
        if (!value) return null;
        const date = new Date(value);
        return Number.isNaN(date.getTime()) ? null : date;
    };

    const timeLabel = (value) => {
        const date = asDate(value);
        if (!date) return '';
        return new Intl.DateTimeFormat('en-IN', { hour: '2-digit', minute: '2-digit' }).format(date);
    };

    const dateKey = (date) => [date.getFullYear(), date.getMonth(), date.getDate()].join('-');
    const dateLabel = (date) => new Intl.DateTimeFormat('en-IN', {
        day: '2-digit', month: 'long', year: 'numeric'
    }).format(date);
    const initials = (name) => {
        const clean = String(name || '?').trim();
        return clean ? clean.charAt(0).toUpperCase() : '?';
    };

    const updatePresence = (online) => {
        if (!presence || !presenceText) return;
        presence.classList.toggle('is-offline', !online);
        presenceText.textContent = online ? 'Online' : 'Offline';
    };

    const makeMessage = (message) => {
        const mine = Number(message.sender_id) === currentUserId;
        const senderName = mine ? 'You' : (message.sender_name || 'Conversation partner');
        const row = document.createElement('div');
        row.className = 'sc-chat-message-row' + (mine ? ' mine' : '');
        row.dataset.messageId = String(message.id);

        if (!mine) {
            const avatar = document.createElement('div');
            avatar.className = 'sc-chat-message-avatar';
            avatar.textContent = initials(senderName);
            row.append(avatar);
        }

        const stack = document.createElement('div');
        stack.className = 'sc-chat-message-stack';
        const bubble = document.createElement('div');
        bubble.className = 'sc-chat-message-bubble';

        const sender = document.createElement('div');
        sender.className = 'sc-chat-message-sender';
        sender.textContent = senderName;

        const body = document.createElement('div');
        body.className = 'sc-chat-message-body';
        body.textContent = message.body || '';

        const meta = document.createElement('div');
        meta.className = 'sc-chat-message-meta';
        const time = document.createElement('span');
        time.className = 'sc-chat-message-time';
        time.textContent = timeLabel(message.created_at);
        meta.append(time);

        if (mine) {
            const read = Boolean(message.is_read);
            const ticks = document.createElement('span');
            ticks.className = 'sc-chat-message-ticks' + (read ? ' is-read' : '');
            ticks.textContent = read ? '✓✓' : '✓';
            ticks.title = read ? 'Read by recipient' : 'Sent';
            ticks.setAttribute('aria-label', ticks.title);
            meta.append(ticks);
        }

        bubble.append(sender, body, meta);
        stack.append(bubble);
        row.append(stack);
        return row;
    };

    const renderMessages = (items) => {
        const sorted = [...items].sort((a, b) => Number(a.id) - Number(b.id));
        const previousScrollTop = board.scrollTop;
        const nearBottom = board.scrollHeight - board.scrollTop - board.clientHeight < 120;
        board.replaceChildren();

        if (!sorted.length) {
            const empty = document.createElement('div');
            empty.className = 'sc-chat-empty-state';
            const icon = document.createElement('div');
            icon.className = 'sc-chat-empty-icon';
            icon.textContent = '✉';
            const title = document.createElement('strong');
            title.textContent = 'This is the beginning of your conversation.';
            const text = document.createElement('div');
            text.style.marginTop = '5px';
            text.textContent = 'Send a private message to get started.';
            empty.append(icon, title, text);
            board.append(empty);
            return;
        }

        let lastDateKey = null;
        sorted.forEach((item) => {
            const parsedDate = asDate(item.created_at);
            if (parsedDate) {
                const key = dateKey(parsedDate);
                if (key !== lastDateKey) {
                    const divider = document.createElement('div');
                    divider.className = 'sc-chat-date-divider';
                    divider.textContent = dateLabel(parsedDate);
                    board.append(divider);
                    lastDateKey = key;
                }
            }
            board.append(makeMessage(item));
        });

        board.scrollTop = nearBottom ? board.scrollHeight : previousScrollTop;
    };

    const loadMessages = async () => {
        if (polling || document.visibilityState === 'hidden') return;
        polling = true;
        try {
            const response = await fetch(messagesUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                cache: 'no-store'
            });
            if (response.status === 403 || response.status === 404) {
                window.location.href = @json(route('support.chats.index'));
                return;
            }
            if (!response.ok) return;
            const payload = await response.json();
            renderMessages(payload.messages || []);
            updatePresence(Boolean(payload.other_online));
        } catch (error) {
            // Keep the conversation visible during temporary network interruptions.
        } finally {
            polling = false;
        }
    };

    const resizeComposer = () => {
        textarea.style.height = 'auto';
        textarea.style.height = Math.min(textarea.scrollHeight, 116) + 'px';
    };

    textarea.addEventListener('input', resizeComposer);
    textarea.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const body = textarea.value.trim();
        if (!body) return;

        sendButton.disabled = true;
        status.textContent = 'Sending…';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                },
                body: new URLSearchParams({ body })
            });
            if (response.status === 403 || response.status === 404) {
                window.location.href = @json(route('support.chats.index'));
                return;
            }
            if (response.status === 422) {
                const payload = await response.json();
                status.textContent = payload.errors?.body?.[0] || 'Please check your message and try again.';
                return;
            }
            if (!response.ok) {
                status.textContent = 'Message could not be sent. Please try again.';
                return;
            }
            textarea.value = '';
            resizeComposer();
            status.textContent = '';
            await loadMessages();
            textarea.focus();
        } catch (error) {
            status.textContent = 'Connection problem. Please try again.';
        } finally {
            sendButton.disabled = false;
        }
    });

    board.scrollTop = board.scrollHeight;
    loadMessages();
    window.setInterval(loadMessages, 5000);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') loadMessages();
    });
})();
</script>
@endsection
