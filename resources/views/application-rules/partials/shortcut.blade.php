@php($appearance = $appearance ?? 'dark')
@php($className = $className ?? '')
<style>
    .application-rules-shortcut {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 36px;
        padding: 0 12px;
        border: 1px solid rgba(255,255,255,.30);
        border-radius: 9px;
        background: rgba(255,255,255,.12);
        color: #f8fbff;
        font-family: inherit;
        font-size: 10px;
        font-weight: 500;
        line-height: 1;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: none;
        transition: background .18s ease, border-color .18s ease, transform .18s ease;
    }
    .application-rules-shortcut:hover {
        color: #ffffff;
        border-color: rgba(255,255,255,.52);
        background: rgba(255,255,255,.20);
        transform: translateY(-1px);
        text-decoration: none;
    }
    .application-rules-shortcut[data-appearance="light"] {
        border-color: #d6e1ef;
        background: #ffffff;
        color: #294b73;
        box-shadow: 0 3px 10px rgba(22, 45, 76, .06);
    }
    .application-rules-shortcut[data-appearance="light"]:hover {
        border-color: #a9c2e2;
        background: #f6f9fd;
        color: #1d4ed8;
    }
    .application-rules-shortcut svg { width: 14px; height: 14px; flex: 0 0 14px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .superadmin-application-rules-shortcut {
        position: absolute;
        top: 50%;
        right: 156px;
        z-index: 5;
        transform: translateY(-50%);
    }
    /* Keep the Super Admin shortcut vertically centred on hover.
       The generic hover transform would otherwise replace translateY(-50%)
       and make this absolutely-positioned button jump downward. */
    .superadmin-application-rules-shortcut:hover,
    .superadmin-application-rules-shortcut:focus-visible,
    .superadmin-application-rules-shortcut:active {
        transform: translateY(-50%);
    }
    @media (max-width: 640px) {
        .application-rules-shortcut { min-height: 34px; padding: 0 9px; font-size: 9px; }
        .superadmin-application-rules-shortcut {
            top: auto;
            right: 116px;
            bottom: 14px;
            width: 36px;
            min-width: 36px;
            padding: 0;
            transform: none;
        }
        .superadmin-application-rules-shortcut:hover,
        .superadmin-application-rules-shortcut:focus-visible,
        .superadmin-application-rules-shortcut:active {
            transform: none;
        }
        .superadmin-application-rules-shortcut span { display: none; }
    }
</style>
<a class="application-rules-shortcut {{ $className }}" data-appearance="{{ $appearance }}" href="{{ route('application-rules.index') }}" title="View Application Assignment Rules" aria-label="View Application Assignment Rules">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3.75h8l4 4v12.5H6z"/><path d="M14 3.75v4h4M9 12h6M9 15.5h6M9 8.5h2"/></svg>
    <span>Application Rules</span>
</a>
