@extends('layouts.app')

@section('content')
@include('support.partials.styles')

<?php
    $currentUser = auth()->user();
    $currentRole = $currentUser->role instanceof \App\UserRole
        ? $currentUser->role->value
        : (string) $currentUser->role;
    $isCounsellor = $currentRole === 'counsellor';

    $formatRole = static function ($role): string {
        $value = $role instanceof \App\UserRole ? $role->value : (string) $role;

        return match ($value) {
            'super_admin' => 'Super Admin',
            'admin' => 'Admin / TL',
            'qa' => 'QA',
            'mis' => 'MIS',
            'counsellor' => 'Counsellor',
            default => ucfirst(str_replace('_', ' ', $value)),
        };
    };

    $directoryPeople = [];

    foreach ($administrators as $person) {
        $nameParts = preg_split('/\s+/', trim((string) $person->name), -1, PREG_SPLIT_NO_EMPTY);
        $initials = mb_strtoupper(
            mb_substr($nameParts[0] ?? '?', 0, 1)
            . (count($nameParts) > 1 ? mb_substr($nameParts[count($nameParts) - 1], 0, 1) : '')
        );

        $directoryPeople[] = [
            'id' => (int) $person->id,
            'name' => (string) $person->name,
            'role' => $formatRole($person->role),
            'type' => 'administration',
            'initials' => $initials,
            'existing' => $conversationsByParticipant->get((int) $person->id),
        ];
    }

    if (! $isCounsellor) {
        foreach ($counsellors as $person) {
            $nameParts = preg_split('/\s+/', trim((string) $person->name), -1, PREG_SPLIT_NO_EMPTY);
            $initials = mb_strtoupper(
                mb_substr($nameParts[0] ?? '?', 0, 1)
                . (count($nameParts) > 1 ? mb_substr($nameParts[count($nameParts) - 1], 0, 1) : '')
            );

            $directoryPeople[] = [
                'id' => (int) $person->id,
                'name' => (string) $person->name,
                'role' => 'Counsellor',
                'type' => 'counsellor',
                'initials' => $initials,
                'existing' => $conversationsByParticipant->get((int) $person->id),
            ];
        }
    }

    $directoryCount = count($directoryPeople);
?>

<style>
    .sc2-page [hidden] { display: none !important; }

    .sc2-page {
        --sc2-blue: #185adb;
        --sc2-blue-dark: #1247b7;
        --sc2-blue-soft: #edf4ff;
        --sc2-ink: #15233b;
        --sc2-muted: #68778e;
        --sc2-line: #e2e9f3;
        --sc2-surface: #ffffff;
        max-width: 1440px;
        margin: 0 auto;
        padding: 28px 24px 42px;
        color: var(--sc2-ink);
    }

    .sc2-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 22px;
    }

    .sc2-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .sc2-heading-icon,
    .sc2-section-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        color: var(--sc2-blue);
        background: #eaf1ff;
        border: 1px solid #dce8ff;
    }

    .sc2-heading-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
    }

    .sc2-heading h1 {
        margin: 0;
        color: #122344;
        font-size: clamp(23px, 2.2vw, 30px);
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.035em;
    }

    .sc2-subtitle {
        margin-top: 6px;
        color: var(--sc2-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .sc2-primary-btn,
    .sc2-outline-btn,
    .sc2-filter-btn,
    .sc2-page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        transition: background .16s ease, border-color .16s ease, box-shadow .16s ease, transform .16s ease;
    }

    .sc2-primary-btn {
        border: 1px solid var(--sc2-blue);
        color: #fff;
        background: var(--sc2-blue);
        box-shadow: 0 5px 12px rgba(24, 90, 219, .16);
    }

    .sc2-primary-btn:hover {
        color: #fff;
        background: var(--sc2-blue-dark);
        border-color: var(--sc2-blue-dark);
        transform: translateY(-1px);
    }

    .sc2-panel {
        margin-bottom: 20px;
        padding: 22px;
        background: var(--sc2-surface);
        border: 1px solid var(--sc2-line);
        border-radius: 17px;
        box-shadow: 0 7px 24px rgba(28, 55, 98, .055);
    }

    .sc2-panel-head {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 19px;
    }

    .sc2-section-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
    }

    .sc2-panel-head h2 {
        margin: 0;
        color: #142546;
        font-size: 19px;
        line-height: 1.25;
        font-weight: 730;
        letter-spacing: -.02em;
    }

    .sc2-panel-head p {
        margin: 4px 0 0;
        color: var(--sc2-muted);
        font-size: 12px;
        line-height: 1.45;
    }

    .sc2-directory-tools {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 17px;
    }

    .sc2-search-wrap {
        position: relative;
        flex: 1 1 340px;
        min-width: 180px;
    }

    .sc2-search-icon {
        position: absolute;
        top: 50%;
        left: 14px;
        color: #8492a8;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .sc2-search {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 14px 10px 42px;
        color: var(--sc2-ink);
        background: #fff;
        border: 1px solid #cfd9e8;
        border-radius: 11px;
        outline: none;
        font-size: 13px;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, .025);
    }

    .sc2-search:focus {
        border-color: #7ea7f7;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .sc2-filter-set {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
        flex: 0 0 auto;
    }

    .sc2-filter-btn {
        min-height: 39px;
        padding: 8px 14px;
        color: #43536c;
        background: #fff;
        border: 1px solid #d7e0ec;
        font-weight: 600;
    }

    .sc2-filter-btn:hover {
        color: var(--sc2-blue);
        border-color: #a8c4fb;
        background: #f8fbff;
    }

    .sc2-filter-btn.active {
        color: #fff;
        background: var(--sc2-blue);
        border-color: var(--sc2-blue);
        box-shadow: 0 4px 10px rgba(24, 90, 219, .15);
    }

    .sc2-directory-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 11px;
    }

    .sc2-person-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 11px;
        min-width: 0;
        padding: 12px 13px;
        background: #fff;
        border: 1px solid #dfe7f2;
        border-radius: 13px;
        transition: border-color .16s ease, background .16s ease, transform .16s ease, box-shadow .16s ease;
    }

    .sc2-person-card:hover {
        background: #fbfdff;
        border-color: #b9cff5;
        box-shadow: 0 5px 14px rgba(36, 75, 135, .06);
        transform: translateY(-1px);
    }

    .sc2-person-info {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .sc2-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        color: #164dbb;
        background: linear-gradient(145deg, #e8f0ff, #d8e6ff);
        border: 1px solid #d7e5ff;
        border-radius: 50%;
        font-size: 13px;
        font-weight: 750;
        letter-spacing: .015em;
    }

    .sc2-person-copy { min-width: 0; }
    .sc2-person-name {
        overflow: hidden;
        color: #172944;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.35;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sc2-person-role {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        margin-top: 5px;
        padding: 3px 8px;
        color: #28528f;
        background: #edf4ff;
        border-radius: 999px;
        font-size: 10px;
        line-height: 1.2;
        font-weight: 600;
        white-space: nowrap;
    }

    .sc2-card-action { flex: 0 0 auto; }
    .sc2-outline-btn {
        min-height: 35px;
        padding: 7px 11px;
        color: var(--sc2-blue);
        background: #fff;
        border: 1px solid #b8cdf4;
        font-size: 11px;
        font-weight: 700;
    }

    .sc2-outline-btn:hover {
        color: #fff;
        background: var(--sc2-blue);
        border-color: var(--sc2-blue);
    }

    .sc2-outline-btn.open {
        color: #fff;
        background: var(--sc2-blue);
        border-color: var(--sc2-blue);
    }

    .sc2-directory-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 16px;
    }

    .sc2-result-count {
        color: var(--sc2-muted);
        font-size: 12px;
    }

    .sc2-pagination {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .sc2-page-btn {
        min-width: 34px;
        min-height: 34px;
        padding: 6px 9px;
        color: #465975;
        background: #fff;
        border: 1px solid #d8e1ed;
        font-size: 12px;
    }

    .sc2-page-btn:hover:not(:disabled) {
        color: var(--sc2-blue);
        border-color: #a9c5fa;
    }

    .sc2-page-btn.active {
        color: #fff;
        background: var(--sc2-blue);
        border-color: var(--sc2-blue);
    }

    .sc2-page-btn:disabled {
        opacity: .42;
        cursor: not-allowed;
    }

    .sc2-empty {
        padding: 28px 18px;
        color: var(--sc2-muted);
        background: #fbfdff;
        border: 1px dashed #cbd7e7;
        border-radius: 13px;
        text-align: center;
        font-size: 13px;
    }

    .sc2-conversations-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 13px;
    }

    .sc2-conversation-filters {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .sc2-conversation-filter {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 36px;
        padding: 7px 12px;
        color: #53627a;
        background: #fff;
        border: 1px solid #dce4ef;
        border-radius: 999px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 650;
        transition: all .15s ease;
    }

    .sc2-conversation-filter:hover {
        color: var(--sc2-blue);
        border-color: #adc7f7;
        text-decoration: none;
    }

    .sc2-conversation-filter.active {
        color: #fff;
        background: var(--sc2-blue);
        border-color: var(--sc2-blue);
    }

    .sc2-filter-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        color: #35588f;
        background: #eaf1ff;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 750;
    }

    .sc2-conversation-filter.active .sc2-filter-count {
        color: #1748a6;
        background: #fff;
    }

    .sc2-conversation-list {
        display: flex;
        flex-direction: column;
        border-top: 1px solid var(--sc2-line);
    }

    .sc2-conversation-row {
        display: grid;
        grid-template-columns: minmax(190px, 1fr) minmax(150px, 1.8fr) auto;
        align-items: center;
        gap: 18px;
        min-width: 0;
        padding: 13px 7px;
        color: inherit;
        border-bottom: 1px solid var(--sc2-line);
        text-decoration: none;
        transition: background .15s ease;
    }

    .sc2-conversation-row:hover {
        color: inherit;
        background: #f8fbff;
        text-decoration: none;
    }

    .sc2-conversation-person {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .sc2-conversation-person .sc2-avatar {
        width: 39px;
        height: 39px;
        flex-basis: 39px;
    }

    .sc2-conversation-name {
        overflow: hidden;
        color: #172944;
        font-size: 13px;
        font-weight: 720;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sc2-conversation-role {
        display: inline-flex;
        margin-top: 4px;
        padding: 3px 8px;
        color: #315b98;
        background: #edf4ff;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 600;
    }

    .sc2-conversation-status {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        padding-left: 17px;
        border-left: 1px solid #dbe4f0;
        color: #718097;
        font-size: 12px;
    }

    .sc2-conversation-status span:last-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sc2-status-dot {
        width: 8px;
        height: 8px;
        flex: 0 0 8px;
        background: #b8c4d5;
        border-radius: 50%;
    }

    .sc2-status-dot.unread { background: #2463df; }
    .sc2-conversation-end {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        color: #718097;
        font-size: 11px;
        white-space: nowrap;
    }

    .sc2-star {
        color: #e6a21a;
        font-size: 17px;
        line-height: 1;
    }

    .sc2-expiry-note {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
        padding: 11px 13px;
        color: #395782;
        background: #f0f5ff;
        border: 1px solid #e0eaff;
        border-radius: 11px;
        font-size: 12px;
        line-height: 1.45;
    }

    .sc2-alert {
        margin-bottom: 15px;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 13px;
    }

    .sc2-alert-success { color: #17603e; background: #eaf8f0; border: 1px solid #c9ecd8; }
    .sc2-alert-danger { color: #9f2828; background: #fff0f0; border: 1px solid #f3d0d0; }

    .sc2-pagination-links { margin-top: 15px; }

    @media (max-width: 1050px) {
        .sc2-directory-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .sc2-conversation-row { grid-template-columns: minmax(175px, 1fr) minmax(120px, 1.2fr) auto; gap: 12px; }
    }

    @media (max-width: 720px) {
        .sc2-page { padding: 18px 13px 30px; }
        .sc2-header { align-items: flex-start; }
        .sc2-heading-icon { width: 46px; height: 46px; border-radius: 13px; }
        .sc2-header .sc2-primary-btn { min-height: 38px; padding: 8px 11px; }
        .sc2-panel { padding: 16px; border-radius: 14px; }
        .sc2-directory-tools { align-items: stretch; flex-direction: column; }
        .sc2-search-wrap { flex-basis: auto; }
        .sc2-filter-set { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 2px; }
        .sc2-filter-btn { white-space: nowrap; }
        .sc2-conversations-head { align-items: flex-start; flex-direction: column; }
        .sc2-conversation-filters { width: 100%; }
        .sc2-conversation-row { grid-template-columns: minmax(0, 1fr) auto; gap: 8px; }
        .sc2-conversation-status { grid-column: 1 / -1; grid-row: 2; margin-left: 50px; padding-left: 0; border-left: 0; }
        .sc2-conversation-end { grid-column: 2; grid-row: 1; }
    }

    @media (max-width: 520px) {
        .sc2-page { padding-right: 10px; padding-left: 10px; }
        .sc2-heading { gap: 10px; }
        .sc2-heading h1 { font-size: 22px; }
        .sc2-subtitle { max-width: 240px; font-size: 11px; }
        .sc2-directory-grid { grid-template-columns: minmax(0, 1fr); }
        .sc2-person-card { padding: 10px; }
        .sc2-directory-footer { align-items: flex-start; flex-direction: column; }
        .sc2-pagination { width: 100%; justify-content: flex-end; }
        .sc2-panel-head h2 { font-size: 17px; }
    }


    /* ==============================================================
       PRIVATE CHATS — MATCH COUNSELLORS MANAGEMENT PAGE
       Visual-only overrides. PHP, Blade logic, routes and JavaScript
       below remain unchanged.
       ============================================================== */
    .sc2-page {
        max-width: 1600px !important;
        padding: 10px 10px 30px !important;
        color: #172b49 !important;
        background: linear-gradient(180deg, #f7f9ff 0%, #f0f5ff 100%) !important;
        border-radius: 16px;
        font-size: 12px !important;
        line-height: 1.45 !important;
    }

    .sc2-page,
    .sc2-page * {
        box-sizing: border-box;
        font-weight: 400 !important;
    }

    /* Compact navy-to-blue dashboard header. */
    .sc2-page .sc2-header {
        position: relative !important;
        isolation: isolate !important;
        overflow: hidden !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 18px !important;
        min-height: 112px !important;
        margin: 0 0 17px !important;
        padding: 19px 24px !important;
        border: 1px solid #294d80 !important;
        border-radius: 14px !important;
        background: linear-gradient(110deg, #172f52 0%, #21477f 57%, #315efb 100%) !important;
        box-shadow: 0 8px 21px rgba(23, 45, 80, .12) !important;
    }

    .sc2-page .sc2-header::before,
    .sc2-page .sc2-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        pointer-events: none;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
    }

    .sc2-page .sc2-header::before {
        width: 245px;
        height: 245px;
        top: -145px;
        right: 12%;
        box-shadow: 0 0 0 22px rgba(255,255,255,.035), 0 0 0 45px rgba(255,255,255,.02);
    }

    .sc2-page .sc2-header::after {
        width: 165px;
        height: 165px;
        right: -38px;
        bottom: -118px;
        background: rgba(255,255,255,.035);
    }

    .sc2-page .sc2-heading {
        position: relative;
        z-index: 1;
        gap: 12px !important;
    }

    .sc2-page .sc2-heading-icon {
        width: 42px !important;
        height: 42px !important;
        flex-basis: 42px !important;
        border: 1px solid rgba(255,255,255,.24) !important;
        border-radius: 11px !important;
        color: #e7f0ff !important;
        background: rgba(255,255,255,.10) !important;
    }

    .sc2-page .sc2-heading-icon svg {
        width: 21px !important;
        height: 21px !important;
    }

    .sc2-page .sc2-heading h1 {
        margin: 0 !important;
        color: #fff !important;
        font-size: clamp(22px, 2.1vw, 27px) !important;
        font-weight: 500 !important;
        line-height: 1.2 !important;
        letter-spacing: -.025em !important;
    }

    .sc2-page .sc2-subtitle {
        margin-top: 5px !important;
        color: #e2ebf8 !important;
        font-size: 10px !important;
        font-weight: 400 !important;
        line-height: 1.5 !important;
    }

    .sc2-page .sc2-primary-btn {
        position: relative;
        z-index: 1;
        min-height: 34px !important;
        padding: 7px 11px !important;
        border: 1px solid rgba(219,234,254,.36) !important;
        border-radius: 8px !important;
        color: #fff !important;
        background: rgba(255,255,255,.12) !important;
        box-shadow: none !important;
        font-size: 9px !important;
        font-weight: 500 !important;
    }

    .sc2-page .sc2-primary-btn:hover {
        color: #fff !important;
        border-color: rgba(219,234,254,.62) !important;
        background: rgba(255,255,255,.20) !important;
        transform: translateY(-1px);
    }

    /* White panels and compact section headings. */
    .sc2-page .sc2-panel {
        margin-bottom: 17px !important;
        padding: 16px 17px !important;
        border: 1px solid #dce7f7 !important;
        border-radius: 13px !important;
        background: #fff !important;
        box-shadow: 0 5px 15px rgba(27,48,87,.04) !important;
    }

    .sc2-page .sc2-panel-head {
        gap: 10px !important;
        margin-bottom: 14px !important;
    }

    .sc2-page .sc2-section-icon {
        width: 35px !important;
        height: 35px !important;
        flex-basis: 35px !important;
        border: 1px solid #dce7f7 !important;
        border-radius: 9px !important;
        color: #315efb !important;
        background: #edf4ff !important;
    }

    .sc2-page .sc2-section-icon svg {
        width: 19px !important;
        height: 19px !important;
    }

    .sc2-page .sc2-panel-head h2 {
        color: #172b49 !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        line-height: 1.3 !important;
        letter-spacing: -.01em !important;
    }

    .sc2-page .sc2-panel-head p {
        margin-top: 3px !important;
        color: #8191a8 !important;
        font-size: 9px !important;
        font-weight: 400 !important;
        line-height: 1.45 !important;
    }

    /* Search and directory filters. */
    .sc2-page .sc2-directory-tools {
        gap: 10px !important;
        margin-bottom: 12px !important;
    }

    .sc2-page .sc2-search {
        min-height: 38px !important;
        padding: 8px 11px 8px 36px !important;
        border: 1px solid #dce5f2 !important;
        border-radius: 8px !important;
        color: #263b59 !important;
        background: #fff !important;
        box-shadow: none !important;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .sc2-page .sc2-search::placeholder { color: #9aa9bf !important; }
    .sc2-page .sc2-search:focus {
        border-color: #86a1ff !important;
        box-shadow: 0 0 0 3px rgba(49,94,251,.11) !important;
    }

    .sc2-page .sc2-search-icon { left: 11px !important; color: #8193b1 !important; }
    .sc2-page .sc2-search-icon svg { width: 15px !important; height: 15px !important; }

    .sc2-page .sc2-filter-set { gap: 6px !important; }

    .sc2-page .sc2-filter-btn {
        min-height: 31px !important;
        padding: 6px 9px !important;
        border: 1px solid #dce5f2 !important;
        border-radius: 7px !important;
        color: #587093 !important;
        background: #fff !important;
        font-size: 9px !important;
        font-weight: 500 !important;
    }

    .sc2-page .sc2-filter-btn.active {
        color: #fff !important;
        border-color: #315efb !important;
        background: #315efb !important;
        box-shadow: 0 3px 8px rgba(49,94,251,.14) !important;
    }

    /* People directory cards. */
    .sc2-page .sc2-directory-grid { gap: 9px !important; }

    .sc2-page .sc2-person-card {
        gap: 9px !important;
        padding: 10px 11px !important;
        border: 1px solid #e0e9f6 !important;
        border-radius: 10px !important;
        background: linear-gradient(130deg, #f8faff 0%, #fff 82%) !important;
        box-shadow: none !important;
    }

    .sc2-page .sc2-person-card:hover {
        border-color: #c8daf8 !important;
        background: #f5f8ff !important;
        box-shadow: 0 4px 11px rgba(37,99,235,.055) !important;
        transform: translateY(-1px);
    }

    .sc2-page .sc2-person-info { gap: 9px !important; }

    .sc2-page .sc2-avatar {
        width: 34px !important;
        height: 34px !important;
        flex-basis: 34px !important;
        border: 1px solid #d4e2f8 !important;
        border-radius: 9px !important;
        color: #2458c6 !important;
        background: linear-gradient(135deg, #eaf2ff, #dce9ff) !important;
        font-size: 10px !important;
        font-weight: 500 !important;
    }

    .sc2-page .sc2-person-name,
    .sc2-page .sc2-conversation-name {
        color: #172b49 !important;
        font-size: 10px !important;
        font-weight: 500 !important;
        line-height: 1.35 !important;
    }

    .sc2-page .sc2-person-role,
    .sc2-page .sc2-conversation-role {
        margin-top: 4px !important;
        padding: 3px 7px !important;
        border-radius: 999px !important;
        color: #31558d !important;
        background: #edf4ff !important;
        font-size: 8px !important;
        font-weight: 400 !important;
    }

    .sc2-page .sc2-outline-btn {
        min-height: 29px !important;
        padding: 6px 9px !important;
        border: 1px solid #cbdcf8 !important;
        border-radius: 7px !important;
        color: #2458c6 !important;
        background: #fff !important;
        font-size: 9px !important;
        font-weight: 500 !important;
    }

    .sc2-page .sc2-outline-btn:hover,
    .sc2-page .sc2-outline-btn.open {
        color: #fff !important;
        border-color: #315efb !important;
        background: #315efb !important;
    }

    .sc2-page .sc2-directory-footer { margin-top: 12px !important; }
    .sc2-page .sc2-result-count { color: #8191a8 !important; font-size: 9px !important; }

    .sc2-page .sc2-page-btn {
        min-width: 28px !important;
        min-height: 28px !important;
        padding: 5px 7px !important;
        border: 1px solid #dce5f2 !important;
        border-radius: 7px !important;
        color: #587093 !important;
        background: #fff !important;
        font-size: 9px !important;
        font-weight: 500 !important;
    }

    .sc2-page .sc2-page-btn.active {
        color: #fff !important;
        border-color: #315efb !important;
        background: #315efb !important;
    }

    .sc2-page .sc2-empty {
        padding: 23px 14px !important;
        border: 1px dashed #cbdcff !important;
        border-radius: 10px !important;
        color: #647895 !important;
        background: #f7faff !important;
        font-size: 10px !important;
    }

    /* Conversation filter pills and list. */
    .sc2-page .sc2-conversations-head {
        gap: 12px !important;
        margin-bottom: 10px !important;
    }

    .sc2-page .sc2-conversation-filters { gap: 5px !important; }

    .sc2-page .sc2-conversation-filter {
        min-height: 29px !important;
        gap: 5px !important;
        padding: 5px 8px !important;
        border: 1px solid #dce7f7 !important;
        color: #587093 !important;
        background: #fff !important;
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .sc2-page .sc2-conversation-filter.active {
        color: #fff !important;
        border-color: #315efb !important;
        background: #315efb !important;
    }

    .sc2-page .sc2-filter-count {
        min-width: 17px !important;
        height: 17px !important;
        padding: 0 4px !important;
        color: #31558d !important;
        background: #edf4ff !important;
        font-size: 8px !important;
        font-weight: 500 !important;
    }

    .sc2-page .sc2-conversation-filter.active .sc2-filter-count {
        color: #2458c6 !important;
        background: #fff !important;
    }

    .sc2-page .sc2-conversation-list { border-top-color: #e3ebf6 !important; }

    .sc2-page .sc2-conversation-row {
        grid-template-columns: minmax(170px, 1fr) minmax(130px, 1.5fr) auto !important;
        gap: 12px !important;
        padding: 10px 6px !important;
        border-bottom-color: #e7edf6 !important;
    }

    .sc2-page .sc2-conversation-row:hover { background: #f6f9ff !important; }
    .sc2-page .sc2-conversation-person { gap: 9px !important; }
    .sc2-page .sc2-conversation-person .sc2-avatar { width: 32px !important; height: 32px !important; flex-basis: 32px !important; }

    .sc2-page .sc2-conversation-status {
        gap: 7px !important;
        padding-left: 12px !important;
        border-left-color: #e0e8f3 !important;
        color: #8191a8 !important;
        font-size: 9px !important;
    }

    .sc2-page .sc2-status-dot { width: 7px !important; height: 7px !important; flex-basis: 7px !important; }
    .sc2-page .sc2-status-dot.unread { background: #315efb !important; }
    .sc2-page .sc2-conversation-end { gap: 8px !important; color: #8191a8 !important; font-size: 9px !important; }
    .sc2-page .sc2-star { font-size: 14px !important; }

    .sc2-page .sc2-expiry-note {
        gap: 8px !important;
        margin-top: 12px !important;
        padding: 9px 11px !important;
        border: 1px solid #dce7f7 !important;
        border-radius: 9px !important;
        color: #587093 !important;
        background: #f3f7ff !important;
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .sc2-page .sc2-expiry-note svg { flex: 0 0 15px; width: 15px !important; height: 15px !important; }
    .sc2-page .sc2-alert { margin-bottom: 12px !important; padding: 9px 12px !important; border-radius: 9px !important; font-size: 10px !important; }
    .sc2-page .sc2-pagination-links { margin-top: 12px !important; }

    @media (max-width: 1050px) {
        .sc2-page .sc2-directory-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    }

    @media (max-width: 720px) {
        .sc2-page { padding: 7px 5px 24px !important; }
        .sc2-page .sc2-header { align-items: flex-start !important; flex-direction: column !important; gap: 12px !important; padding: 17px !important; }
        .sc2-page .sc2-header .sc2-primary-btn { align-self: flex-start; }
        .sc2-page .sc2-panel { padding: 14px !important; }
        .sc2-page .sc2-directory-tools { align-items: stretch !important; flex-direction: column !important; }
        .sc2-page .sc2-search-wrap { flex-basis: auto !important; }
        .sc2-page .sc2-filter-set { flex-wrap: nowrap !important; overflow-x: auto; padding-bottom: 2px; }
        .sc2-page .sc2-filter-btn { white-space: nowrap; }
        .sc2-page .sc2-conversations-head { align-items: flex-start !important; flex-direction: column !important; }
        .sc2-page .sc2-conversation-filters { width: 100%; }
        .sc2-page .sc2-conversation-row { grid-template-columns: minmax(0, 1fr) auto !important; gap: 7px !important; }
        .sc2-page .sc2-conversation-status { grid-column: 1 / -1; grid-row: 2; margin-left: 41px; padding-left: 0 !important; border-left: 0 !important; }
        .sc2-page .sc2-conversation-end { grid-column: 2; grid-row: 1; }
    }

    @media (max-width: 520px) {
        .sc2-page { padding-right: 4px !important; padding-left: 4px !important; }
        .sc2-page .sc2-heading { gap: 9px !important; }
        .sc2-page .sc2-heading-icon { width: 37px !important; height: 37px !important; flex-basis: 37px !important; }
        .sc2-page .sc2-heading h1 { font-size: 20px !important; }
        .sc2-page .sc2-subtitle { max-width: 250px; font-size: 9px !important; }
        .sc2-page .sc2-directory-grid { grid-template-columns: minmax(0, 1fr) !important; }
        .sc2-page .sc2-person-card { padding: 9px !important; }
        .sc2-page .sc2-directory-footer { align-items: flex-start !important; flex-direction: column !important; }
        .sc2-page .sc2-pagination { width: 100%; justify-content: flex-end; }
        .sc2-page .sc2-panel-head h2 { font-size: 13px !important; }
    }

</style>

<div class="sc2-page">
    <header class="sc2-header">
        <div class="sc2-heading">
            <span class="sc2-heading-icon" aria-hidden="true">
                <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8z" />
                </svg>
            </span>
            <div>
                <h1>Private Chats</h1>
                <div class="sc2-subtitle">Secure one-to-one conversations · Messages expire after 72 hours</div>
            </div>
        </div>
        <a class="sc2-primary-btn" href="#sc2-start-chat">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
            New chat
        </a>
    </header>

    <?php if (session('success')): ?>
        <div class="sc2-alert sc2-alert-success" role="status"><?= e(session('success')) ?></div>
    <?php endif; ?>

    <?php if ($errors->any()): ?>
        <div class="sc2-alert sc2-alert-danger" role="alert"><?= e($errors->first()) ?></div>
    <?php endif; ?>

    <section class="sc2-panel" id="sc2-start-chat">
        <div class="sc2-panel-head">
            <span class="sc2-section-icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M20 8v6M17 11h6" />
                </svg>
            </span>
            <div>
                <h2>Start a private chat</h2>
                <p><?= $isCounsellor
                    ? 'Choose an active administration member to begin a one-to-one conversation.'
                    : 'Begin a one-to-one conversation with an active administration member or counsellor.' ?></p>
            </div>
        </div>

        <div class="sc2-directory-tools">
            <label class="sc2-search-wrap" aria-label="Search people">
                <span class="sc2-search-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                </span>
                <input id="sc2-people-search" class="sc2-search" type="search" placeholder="Search people by name or role…" autocomplete="off">
            </label>

            <div class="sc2-filter-set" role="group" aria-label="Filter people">
                <button type="button" class="sc2-filter-btn active" data-people-filter="all" aria-pressed="true">All people</button>
                <button type="button" class="sc2-filter-btn" data-people-filter="administration" aria-pressed="false">Administration</button>
                <?php if (! $isCounsellor): ?>
                    <button type="button" class="sc2-filter-btn" data-people-filter="counsellor" aria-pressed="false">Counsellors</button>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($directoryCount > 0): ?>
            <div class="sc2-directory-grid" id="sc2-directory-grid">
                <?php foreach ($directoryPeople as $person): ?>
                    <article
                        class="sc2-person-card"
                        data-directory-person
                        data-person-type="<?= e($person['type']) ?>"
                        data-person-search="<?= e(mb_strtolower($person['name'] . ' ' . $person['role'])) ?>"
                    >
                        <div class="sc2-person-info">
                            <span class="sc2-avatar" aria-hidden="true"><?= e($person['initials']) ?></span>
                            <div class="sc2-person-copy">
                                <div class="sc2-person-name" title="<?= e($person['name']) ?>"><?= e($person['name']) ?></div>
                                <span class="sc2-person-role"><?= e($person['role']) ?></span>
                            </div>
                        </div>
                        <div class="sc2-card-action">
                            <?php if ($person['existing']): ?>
                                <a class="sc2-outline-btn open" href="<?= e(route('support.chats.show', $person['existing'])) ?>">Open chat</a>
                            <?php else: ?>
                                <form method="POST" action="<?= e(route('support.chats.start')) ?>">
                                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="recipient_user_id" value="<?= (int) $person['id'] ?>">
                                    <button class="sc2-outline-btn" type="submit">Message</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="sc2-empty" id="sc2-no-people" hidden>No matching people found. Try another name or filter.</div>
            <div class="sc2-directory-footer">
                <div class="sc2-result-count" id="sc2-result-count">Showing <?= min(6, $directoryCount) ?> of <?= $directoryCount ?> people</div>
                <nav class="sc2-pagination" id="sc2-directory-pagination" aria-label="People pages"></nav>
            </div>
        <?php else: ?>
            <div class="sc2-empty">
                <?= $isCounsellor
                    ? 'No active administration members are available right now.'
                    : 'No active people are available for private chat right now.' ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="sc2-panel">
        <div class="sc2-conversations-head">
            <div class="sc2-panel-head" style="margin:0">
                <span class="sc2-section-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8z" />
                    </svg>
                </span>
                <div>
                    <h2>Your conversations</h2>
                    <p>Your recent private conversations with eligible participants.</p>
                </div>
            </div>

            <nav class="sc2-conversation-filters" aria-label="Conversation filters">
                <?php foreach (['all' => 'All', 'unread' => 'Unread', 'read' => 'Read', 'starred' => 'Starred'] as $key => $label): ?>
                    <a
                        class="sc2-conversation-filter<?= $filter === $key ? ' active' : '' ?>"
                        href="<?= e(route('support.chats.index', ['filter' => $key])) ?>"
                        <?= $filter === $key ? 'aria-current="page"' : '' ?>
                    >
                        <?= e($label) ?>
                        <span class="sc2-filter-count"><?= (int) ($filterCounts[$key] ?? 0) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <?php if ($conversations->count() > 0): ?>
            <div class="sc2-conversation-list">
                <?php foreach ($conversations as $conversation): ?>
                    <?php
                        $other = $conversation->otherParticipant;
                        $lastMessageAt = $conversation->last_message_at;
                        $readAt = $conversation->participant_last_read_at;
                        $isUnread = $lastMessageAt && (! $readAt || $lastMessageAt->gt($readAt));
                        $isStarred = $conversation->participant_starred_at !== null;
                        $otherRole = $other?->role instanceof \App\UserRole
                            ? $other->role->value
                            : (string) ($other?->role ?? '');
                        $otherName = $other?->name ?? 'Unavailable participant';
                        $otherParts = preg_split('/\s+/', trim((string) $otherName), -1, PREG_SPLIT_NO_EMPTY);
                        $otherInitials = mb_strtoupper(
                            mb_substr($otherParts[0] ?? '?', 0, 1)
                            . (count($otherParts) > 1 ? mb_substr($otherParts[count($otherParts) - 1], 0, 1) : '')
                        );
                    ?>
                    <a class="sc2-conversation-row" href="<?= e(route('support.chats.show', $conversation)) ?>">
                        <div class="sc2-conversation-person">
                            <span class="sc2-avatar" aria-hidden="true"><?= e($otherInitials) ?></span>
                            <div style="min-width:0">
                                <div class="sc2-conversation-name"><?= e($otherName) ?></div>
                                <span class="sc2-conversation-role"><?= e($formatRole($otherRole)) ?></span>
                            </div>
                        </div>

                        <div class="sc2-conversation-status">
                            <span class="sc2-status-dot<?= $isUnread ? ' unread' : '' ?>" aria-hidden="true"></span>
                            <span><?= $isUnread ? 'New message waiting' : 'Private conversation' ?></span>
                        </div>

                        <div class="sc2-conversation-end">
                            <?php if ($isStarred): ?><span class="sc2-star" title="Starred" aria-label="Starred">★</span><?php endif; ?>
                            <span><?= $lastMessageAt ? e($lastMessageAt->format('d M, h:i A')) : 'Conversation started' ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($conversations->hasPages()): ?>
                <div class="sc2-pagination-links"><?= $conversations->links() ?></div>
            <?php endif; ?>
        <?php else: ?>
            <div class="sc2-empty">
                No conversations found for this filter. Start a private chat using the directory above.
            </div>
        <?php endif; ?>

        <div class="sc2-expiry-note">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
            <span>Messages automatically disappear 72 hours after sending. Only the two conversation participants can access a private chat.</span>
        </div>
    </section>
</div>

<script>
(function () {
    const grid = document.getElementById('sc2-directory-grid');
    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('[data-directory-person]'));
    const search = document.getElementById('sc2-people-search');
    const filterButtons = Array.from(document.querySelectorAll('[data-people-filter]'));
    const resultCount = document.getElementById('sc2-result-count');
    const pagination = document.getElementById('sc2-directory-pagination');
    const emptyState = document.getElementById('sc2-no-people');
    const pageSize = 6;
    let activeFilter = 'all';
    let currentPage = 1;

    function matchingCards() {
        const term = (search?.value || '').trim().toLocaleLowerCase();
        return cards.filter((card) => {
            const typeMatches = activeFilter === 'all' || card.dataset.personType === activeFilter;
            const searchMatches = !term || (card.dataset.personSearch || '').includes(term);
            return typeMatches && searchMatches;
        });
    }

    function makePageButton(label, page, options = {}) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'sc2-page-btn' + (options.active ? ' active' : '');
        button.textContent = label;
        button.disabled = Boolean(options.disabled);
        if (options.active) button.setAttribute('aria-current', 'page');
        button.addEventListener('click', () => {
            currentPage = page;
            render();
        });
        return button;
    }

    function render() {
        const matches = matchingCards();
        const total = matches.length;
        const pageCount = Math.max(1, Math.ceil(total / pageSize));
        currentPage = Math.min(currentPage, pageCount);
        const startIndex = (currentPage - 1) * pageSize;
        const endIndex = Math.min(startIndex + pageSize, total);
        const visible = new Set(matches.slice(startIndex, endIndex));

        cards.forEach((card) => {
            card.hidden = !visible.has(card);
        });

        if (emptyState) emptyState.hidden = total !== 0;
        if (resultCount) {
            resultCount.textContent = total === 0
                ? 'Showing 0 people'
                : `Showing ${startIndex + 1}–${endIndex} of ${total} people`;
        }

        if (!pagination) return;
        pagination.replaceChildren();
        if (pageCount <= 1) return;

        pagination.appendChild(makePageButton('‹', Math.max(1, currentPage - 1), {
            disabled: currentPage === 1
        }));

        for (let page = 1; page <= pageCount; page += 1) {
            pagination.appendChild(makePageButton(String(page), page, {
                active: page === currentPage
            }));
        }

        pagination.appendChild(makePageButton('›', Math.min(pageCount, currentPage + 1), {
            disabled: currentPage === pageCount
        }));
    }

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.peopleFilter || 'all';
            currentPage = 1;
            filterButtons.forEach((candidate) => {
                const selected = candidate === button;
                candidate.classList.toggle('active', selected);
                candidate.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
            render();
        });
    });

    search?.addEventListener('input', () => {
        currentPage = 1;
        render();
    });

    render();
})();
</script>
@endsection
