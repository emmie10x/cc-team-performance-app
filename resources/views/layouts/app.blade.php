<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CC Team Performance')</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('head')
</head>

<body>

<div class="app">

    @include('partials.sidebar')

    <main class="main">

        <div class="page-shell">

            @yield('content')

        </div>

    </main>

</div>

{{-- Automatic notifications: badge updates and toast popups --}}
@auth
<script>
(function () {
    'use strict';

    const pollUrl = @json(route('notifications.poll'));
    const notificationsUrl = @json(route('notifications.center.index'));

    const badge = document.querySelector('[data-notification-badge]');

    // Browser-tab title and favicon notification indicator.
const baseTabTitle = document.title.replace(/^\(\d+\+?\)\s*/, '');

let notificationFavicon = document.querySelector('link[rel~="icon"]');

const originalFaviconHref = notificationFavicon
    ? notificationFavicon.href
    : null;

if (!notificationFavicon) {
    notificationFavicon = document.createElement('link');
    notificationFavicon.rel = 'icon';
    document.head.appendChild(notificationFavicon);
}

function makeNotificationFavicon(unreadCount) {
    const label = unreadCount > 99
        ? '99+'
        : String(unreadCount);

    const badgeMarkup = unreadCount > 0
        ? `
            <circle cx="49" cy="15" r="14" fill="#dc2626"/>
            <text
                x="49"
                y="19"
                text-anchor="middle"
                font-family="Arial, sans-serif"
                font-size="${label.length > 2 ? 8 : label.length === 2 ? 10 : 13}"
                font-weight="700"
                fill="#ffffff"
            >${label}</text>
        `
        : '';

    const svg = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
            <rect x="4" y="4" width="56" height="56" rx="14" fill="#eff6ff"/>
            <path
                d="M32 13c-8 0-12 6-12 15v8l-5 7h34l-5-7v-8c0-9-4-15-12-15"
                fill="none"
                stroke="#1d4ed8"
                stroke-width="4"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <path
                d="M26 49c1 4 3 5 6 5s5-1 6-5"
                fill="none"
                stroke="#1d4ed8"
                stroke-width="4"
                stroke-linecap="round"
            />
            ${badgeMarkup}
        </svg>
    `;

    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
}

function updateTabIndicator(unreadCount) {
    const count = Math.max(0, Number(unreadCount) || 0);

    // Display the unread count in the browser tab title.
    document.title = count > 0
        ? '(' + (count > 99 ? '99+' : count) + ') ' + baseTabTitle
        : baseTabTitle;

    // Display the red number badge on the browser tab icon.
    if (count > 0 || !originalFaviconHref) {
        notificationFavicon.href = makeNotificationFavicon(count);
    } else {
        notificationFavicon.href = originalFaviconHref;
    }
}

    // Avoid overlapping requests if a previous poll is slow.
    let pollInProgress = false;
    let lastCheckedAt = Math.floor(Date.now() / 1000);

    const seenEventIds = new Set();
    const MAX_SEEN_IDS = 500;
    const privateChatSeenKey = 'cc-private-chat-notification-seen-v2-' + @json(auth()->id());
    const privateChatSeenIds = new Set();

    try {
        const storedChatIds = JSON.parse(localStorage.getItem(privateChatSeenKey) || '[]');
        if (Array.isArray(storedChatIds)) {
            storedChatIds.forEach(function (id) { privateChatSeenIds.add(String(id)); });
        }
    } catch (storageError) {
        // Private chat notification deduplication still works for this page load.
    }

    function rememberPrivateChatEvent(eventId) {
        if (!eventId) return;
        privateChatSeenIds.add(String(eventId));
        while (privateChatSeenIds.size > MAX_SEEN_IDS) {
            privateChatSeenIds.delete(privateChatSeenIds.values().next().value);
        }
        try {
            localStorage.setItem(privateChatSeenKey, JSON.stringify(Array.from(privateChatSeenIds)));
        } catch (storageError) {
            // Storage may be unavailable in private browsing; in-memory dedupe remains active.
        }
    }

    // Create a popup container without changing the page layout.
    const toastStack = document.createElement('div');

    toastStack.id = 'notificationToastStack';
    toastStack.setAttribute('aria-live', 'polite');
    toastStack.setAttribute('aria-relevant', 'additions');

    Object.assign(toastStack.style, {
        position: 'fixed',
        top: '18px',
        right: '18px',
        zIndex: '99999',
        width: 'min(380px, calc(100vw - 36px))',
        display: 'flex',
        flexDirection: 'column',
        gap: '8px',
        maxHeight: 'calc(100vh - 36px)',
        overflowY: 'auto',
        padding: '2px',
        pointerEvents: 'none'
    });

    document.body.appendChild(toastStack);

    // One-time setup control for browser desktop notifications.
const desktopAlertSetup = document.createElement('button');

desktopAlertSetup.type = 'button';
desktopAlertSetup.id = 'desktopNotificationSetup';

Object.assign(desktopAlertSetup.style, {
    position: 'fixed',
    right: '18px',
    bottom: '18px',
    zIndex: '99998',
    padding: '11px 16px',
    border: '0',
    borderRadius: '9px',
    background: '#0f172a',
    color: '#ffffff',
    fontSize: '12px',
    fontWeight: '700',
    cursor: 'pointer',
    boxShadow: '0 5px 18px rgba(15, 23, 42, 0.2)'
});

document.body.appendChild(desktopAlertSetup);

function updateDesktopAlertSetup() {
    if (!('Notification' in window)) {
        desktopAlertSetup.style.display = 'none';
        return;
    }

    if (Notification.permission === 'granted') {
        desktopAlertSetup.style.display = 'none';
        return;
    }

    desktopAlertSetup.style.display = 'block';

    desktopAlertSetup.textContent =
        Notification.permission === 'denied'
            ? 'Desktop alerts blocked — check browser settings'
            : 'Enable desktop alerts';
}

desktopAlertSetup.addEventListener('click', async function () {
    if (!('Notification' in window)) {
        return;
    }

    if (Notification.permission === 'denied') {
        alert(
            'Chrome has blocked notifications for this site. ' +
            'Open the site settings from the icon next to the address bar, ' +
            'allow Notifications, and reload this page.'
        );
        return;
    }

    try {
        await Notification.requestPermission();
    } catch (error) {
        console.warn('Could not request notification permission.', error);
    }

    updateDesktopAlertSetup();
});

updateDesktopAlertSetup();

    function updateSupportBadge(selector, count) {
        const element = document.querySelector(selector);
        if (!element) return;

        const unread = Math.max(0, Number(count) || 0);
        element.textContent = unread > 99 ? '99+' : String(unread);
        element.style.display = unread > 0 ? 'inline-flex' : 'none';
        element.setAttribute('aria-label', unread + ' unread Support Centre items');
        element.title = unread + ' unread Support Centre items';
    }

    function updateBadge(count) {
    const unread = Math.max(0, Number(count) || 0);

    // Update the red badge in the sidebar.
    if (badge) {
        badge.textContent = unread > 99
            ? '99+'
            : String(unread);

        badge.style.display = unread > 0
            ? 'inline-flex'
            : 'none';

        badge.setAttribute(
            'aria-label',
            unread + ' unread notifications'
        );

        const badgeLink = badge.closest('a');

        if (badgeLink) {
            badgeLink.title = unread > 0
                ? 'Notifications (' + unread + ' unread)'
                : 'Notifications';
        }
    }

    // Update the browser-tab title and favicon too.
    updateTabIndicator(unread);
}

    function showToast(event) {
        const card = document.createElement('div');

        Object.assign(card.style, {
            pointerEvents: 'auto',
            background: '#ffffff',
            color: '#0f172a',
            border: '1px solid #dbe3ef',
            borderLeft: '4px solid #2563eb',
            borderRadius: '12px',
            padding: '14px 15px',
            boxShadow: '0 12px 36px rgba(15, 23, 42, 0.18)',
            fontFamily: 'inherit',
            animation: 'notificationToastIn 180ms ease-out'
        });

        const header = document.createElement('div');

        Object.assign(header.style, {
            display: 'flex',
            justifyContent: 'space-between',
            alignItems: 'flex-start',
            gap: '12px',
            marginBottom: '6px'
        });

        const title = document.createElement('strong');
        title.textContent = event.title || 'New notification';

        Object.assign(title.style, {
            fontSize: '14px',
            lineHeight: '1.4'
        });

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.textContent = '×';
        closeButton.setAttribute('aria-label', 'Dismiss notification');

        Object.assign(closeButton.style, {
            border: '0',
            background: 'transparent',
            color: '#64748b',
            fontSize: '22px',
            lineHeight: '1',
            cursor: 'pointer',
            padding: '0 2px'
        });

        const subtitle = document.createElement('div');
        subtitle.textContent = event.subtitle || '';
        subtitle.style.cssText =
            'font-size:12px;color:#475569;margin-bottom:6px;';

        const message = document.createElement('div');
        message.textContent = event.message || '';
        message.style.cssText =
            'font-size:13px;line-height:1.5;overflow-wrap:anywhere;';

        const link = document.createElement('a');
        link.href = event.url || notificationsUrl;
        link.textContent = event.link_text || 'View notifications';

        link.style.cssText =
            'display:inline-block;margin-top:10px;color:#1d4ed8;' +
            'font-size:12px;font-weight:700;text-decoration:none;';

        header.append(title, closeButton);
        card.append(header);

        if (subtitle.textContent) {
            card.appendChild(subtitle);
        }

        card.append(message, link);
        while (toastStack.children.length >= 3) {
            toastStack.removeChild(toastStack.firstElementChild);
        }
        toastStack.appendChild(card);

        function dismiss() {
            card.remove();
        }

        closeButton.addEventListener('click', dismiss);

        // Keep the popup visible long enough to read.
        window.setTimeout(dismiss, 9000);
    }

    function showDesktopNotification(event) {
    if (
        !('Notification' in window) ||
        Notification.permission !== 'granted'
    ) {
        return;
    }

    const body = [
        event.subtitle || '',
        event.message || ''
    ].filter(Boolean).join('\n');

    const desktopNotification = new Notification(
        event.title || 'CC Team Performance',
        {
            body: body,
            tag: String(event.id || 'cc-notification')
        }
    );

    desktopNotification.onclick = function () {
        window.focus();
        window.location.href = event.url || notificationsUrl;
        desktopNotification.close();
    };
}

    async function pollNotifications() {
        if (pollInProgress || document.visibilityState === 'prerender') {
            return;
        }

        pollInProgress = true;

        try {
            const url = new URL(pollUrl, window.location.origin);
            url.searchParams.set('since', String(lastCheckedAt));

            const response = await fetch(url.toString(), {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.status === 401 || response.status === 419) {
                return;
            }

            if (!response.ok) {
                throw new Error('Notification polling failed.');
            }

            const data = await response.json();

            updateBadge(data.unread_count);

            const events = Array.isArray(data.events)
                ? data.events
                : [];

            events.forEach(function (event) {
    if (!event.id || seenEventIds.has(String(event.id))) {
        return;
    }

    seenEventIds.add(String(event.id));

    if (document.hidden) {
        // A different browser tab is currently active.
        showDesktopNotification(event);
    } else {
        // The dashboard is currently visible.
        showToast(event);
    }
});

            // Separate Support Centre badge counts; these do not change the
            // existing Notifications Centre unread counter.
            const supportUnread = data.support_unread || {};
            updateSupportBadge('[data-support-assistance-badge]', supportUnread.assistance);
            updateSupportBadge('[data-support-chat-badge]', supportUnread.chats);

            const supportEvents = Array.isArray(data.support_events)
                ? data.support_events
                : [];

            const isPrivateChatEvent = function (event) {
                const id = String(event.id || '');
                return event.event_type === 'private_chat'
                    || id.indexOf('support-chat-message-') === 0
                    || id.indexOf('support-chat-conversation-') === 0;
            };

            const privateChatEvents = supportEvents.filter(isPrivateChatEvent);
            const otherSupportEvents = supportEvents.filter(function (event) {
                return !isPrivateChatEvent(event);
            });

            const activeConversation = window.location.pathname.match(/^\/support\/chats\/(\d+)$/);
            const freshPrivateChatEvents = [];

            privateChatEvents.forEach(function (event) {
                const eventId = String(event.id || '');
                if (!eventId || seenEventIds.has(eventId) || privateChatSeenIds.has(eventId)) {
                    return;
                }

                seenEventIds.add(eventId);
                rememberPrivateChatEvent(eventId);

                // A message already visible in the open conversation does not need a toast.
                if (event.conversation_id && activeConversation
                    && Number(activeConversation[1]) === Number(event.conversation_id)
                    && !document.hidden) {
                    return;
                }

                freshPrivateChatEvents.push(event);
            });

            if (freshPrivateChatEvents.length > 0) {
                const latestPrivateChatEvent = freshPrivateChatEvents.slice().sort(function (a, b) {
                    return String(b.created_at || '').localeCompare(String(a.created_at || ''));
                })[0];
                const totalNewMessages = freshPrivateChatEvents.reduce(function (sum, event) {
                    return sum + Math.max(1, Number(event.message_count) || 1);
                }, 0);
                const conversationCount = freshPrivateChatEvents.length;
                const digestEvent = {
                    id: 'support-chat-digest-' + freshPrivateChatEvents.map(function (event) { return event.id; }).sort().join('|'),
                    title: totalNewMessages > 1 ? 'New Private Chat Messages' : 'New Private Chat Message',
                    subtitle: totalNewMessages + ' new message' + (totalNewMessages === 1 ? '' : 's')
                        + ' across ' + conversationCount + ' conversation' + (conversationCount === 1 ? '' : 's'),
                    message: conversationCount === 1
                        ? (latestPrivateChatEvent.message || 'You have a new private chat message.')
                        : 'You have new messages in several private conversations. Open Private Chats to review them.',
                    url: conversationCount === 1
                        ? latestPrivateChatEvent.url
                        : @json(route('support.chats.index')),
                    link_text: conversationCount === 1 ? 'Open Private Chat' : 'Open Private Chats'
                };

                if (document.hidden) {
                    showDesktopNotification(digestEvent);
                } else {
                    showToast(digestEvent);
                }
            }

            otherSupportEvents.forEach(function (event) {
                if (!event.id || seenEventIds.has(String(event.id))) {
                    return;
                }

                seenEventIds.add(String(event.id));
                if (document.hidden) {
                    showDesktopNotification(event);
                } else {
                    showToast(event);
                }
            });

            // Prevent an unbounded set on long-running dashboard tabs.
            while (seenEventIds.size > MAX_SEEN_IDS) {
                const oldestId = seenEventIds.values().next().value;
                seenEventIds.delete(oldestId);
            }

            if (Number.isFinite(Number(data.server_time))) {
                lastCheckedAt = Number(data.server_time);
            } else {
                lastCheckedAt = Math.floor(Date.now() / 1000);
            }
        } catch (error) {
            // A temporary network error must not stop future polls.
            console.warn('Notification check failed; will retry.', error);
        } finally {
            pollInProgress = false;
        }
    }

    // Give the popup a small entrance animation.
    const style = document.createElement('style');

    style.textContent = `
        @keyframes notificationToastIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            #notificationToastStack * {
                animation: none !important;
            }
        }
    `;

    document.head.appendChild(style);

    // Check once on load and then every 15 seconds.
    pollNotifications();
    window.setInterval(pollNotifications, 15000);

    // Refresh promptly when the user returns to this tab.
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            pollNotifications();
        }
    });
})();
</script>
@endauth


{{-- One private notebook per authenticated account, available on every app page. --}}
@auth
    @include('notes.widget')
@endauth

@stack('scripts')

</body>
</html>