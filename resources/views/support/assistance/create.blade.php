@extends('layouts.app')

@section('title', 'Request Assistance')

@section('content')
@include('support.partials.styles')

<style>
    /* Support Centre — aligned with the main dashboard visual system */
    .support-page {
        --support-navy: #172b49;
        --support-blue: #2563eb;
        --support-text: #172b49;
        --support-muted: #8192aa;
        --support-border: #e0e8f2;
        width: 100%;
        max-width: none;
        min-height: 100vh;
        margin: 0;
        padding: 24px clamp(16px, 2.2vw, 32px) 34px;
        color: var(--support-text);
        background: #f3f6fa;
        box-sizing: border-box;
        overflow-x: clip;
        font-family: inherit;
        font-size: 11px;
        font-weight: 400;
    }

    .support-page *,
    .support-page *::before,
    .support-page *::after { box-sizing: border-box; }

    .support-page h1,
    .support-page h2,
    .support-page p { margin-top: 0; }

    .support-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 136px;
        margin-bottom: 19px;
        padding: 25px clamp(22px, 2.5vw, 36px);
        overflow: hidden;
        border: 1px solid rgba(120,158,207,.24);
        border-radius: 16px;
        background: linear-gradient(112deg, #172b49 0%, #1d3d66 54%, #284f7d 100%);
        box-shadow: 0 10px 26px rgba(22,48,82,.14), inset 0 1px 0 rgba(255,255,255,.06);
    }

    .support-hero::before,
    .support-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        pointer-events: none;
        border: 1px solid rgba(178,207,240,.10);
        border-radius: 50%;
    }

    .support-hero::before {
        width: 350px;
        height: 350px;
        top: -205px;
        right: 10%;
        box-shadow: 0 0 0 42px rgba(178,207,240,.045), 0 0 0 84px rgba(178,207,240,.025);
    }

    .support-hero::after {
        width: 250px;
        height: 250px;
        top: -155px;
        right: 25%;
        border-color: rgba(178,207,240,.075);
    }

    .support-hero > div { position: relative; z-index: 1; max-width: 760px; }

    .support-page .eyebrow {
        margin-bottom: 7px;
        color: #b9cde7;
        font-size: 9px;
        line-height: 1.3;
        font-weight: 500;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .support-page .support-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(23px, 2.2vw, 29px);
        line-height: 1.2;
        font-weight: 500;
        letter-spacing: -.025em;
    }

    .support-page .support-hero p:last-child {
        margin: 7px 0 0;
        color: #d5e2f2;
        font-size: 12px;
        line-height: 1.55;
        font-weight: 400;
    }

    .support-hero-tag {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
        padding: 8px 12px;
        border: 1px solid rgba(215,231,249,.22);
        border-radius: 999px;
        color: #d8e6f6;
        background: rgba(218,234,252,.09);
        font-size: 9px;
        font-weight: 400;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .support-alert {
        margin: 0 0 15px;
        padding: 11px 14px;
        border: 1px solid #cfe9dc;
        border-left: 3px solid #239b68;
        border-radius: 10px;
        color: #216b4d;
        background: #f2faf5;
        font-size: 10px;
        line-height: 1.5;
    }

    .support-grid {
        display: grid;
        grid-template-columns: minmax(290px, .82fr) minmax(0, 1.18fr);
        align-items: start;
        gap: 15px;
    }

    .support-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--support-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(37,65,103,.05);
    }

    .support-card-head {
        padding: 15px 17px 13px;
        border-bottom: 1px solid #edf2f8;
    }

    .support-page .support-card h2 {
        margin: 0;
        color: #172b49;
        font-size: 13px;
        line-height: 1.35;
        font-weight: 500;
        letter-spacing: -.01em;
    }

    .support-muted {
        margin: 5px 0 0;
        color: #8192aa;
        font-size: 9px;
        line-height: 1.5;
        font-weight: 400;
    }

    .support-card-body { padding: 15px 17px 17px; }

    .support-upload-zone {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 126px;
        padding: 18px;
        border: 1px dashed #9bb8df;
        border-radius: 10px;
        color: #315b91;
        background: #f7faff;
        text-align: center;
        cursor: pointer;
        transition: border-color .18s ease, background .18s ease;
    }
    .support-upload-zone.is-dragover { border-color: #2563eb; background: #edf4ff; }
    .support-upload-zone strong { font-size: 11px; font-weight: 500; }
    .support-upload-zone span { color: #8192aa; font-size: 9px; }
    .support-upload-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-top:9px; }
    .support-upload-button { border:1px solid #cbd9ec; border-radius:7px; padding:7px 10px; color:#315b91; background:#fff; font:inherit; font-size:10px; font-weight:500; cursor:pointer; }
    .support-upload-note { margin:7px 0 0; color:#8192aa; font-size:9px; line-height:1.5; }
    .support-upload-error { min-height:14px; margin:6px 0 0; color:#bd3f4b; font-size:9px; }
    .support-attachment-preview { display:grid; grid-template-columns:repeat(auto-fill,minmax(120px,1fr)); gap:9px; margin-top:11px; }
    .support-attachment-item { position:relative; min-width:0; padding:6px; border:1px solid #e0e8f2; border-radius:9px; background:#fff; }
    .support-attachment-item img { display:block; width:100%; height:82px; object-fit:cover; border-radius:6px; background:#f1f5f9; }
    .support-attachment-name { display:block; margin-top:6px; overflow:hidden; color:#526176; font-size:9px; text-overflow:ellipsis; white-space:nowrap; }
    .support-attachment-remove { position:absolute; top:10px; right:10px; display:grid; place-items:center; width:23px; height:23px; border:0; border-radius:50%; color:#fff; background:rgba(30,41,59,.78); font-size:15px; line-height:1; cursor:pointer; }
    .support-attachment-link { color:#315f9a; text-decoration:none; font-size:9px; }
    .support-attachment-link:hover { text-decoration:underline; }

    .support-field { margin-bottom: 14px; }

    .support-field label {
        display: block;
        margin-bottom: 6px;
        color: #344761;
        font-size: 10px;
        line-height: 1.4;
        font-weight: 500;
    }

    .support-page .support-field input,
    .support-page .support-field select,
    .support-page .support-field textarea {
        display: block;
        width: 100%;
        min-height: 39px;
        margin: 0;
        padding: 9px 11px;
        border: 1px solid #d7e1ef;
        border-radius: 8px;
        outline: none;
        color: #263750;
        background: #f8faff;
        font: inherit;
        font-size: 10px;
        font-weight: 400;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .support-page .support-field textarea {
        min-height: 122px;
        resize: vertical;
        line-height: 1.55;
    }

    .support-page .support-field input::placeholder,
    .support-page .support-field textarea::placeholder { color: #a0adbf; }

    .support-page .support-field input:focus,
    .support-page .support-field select:focus,
    .support-page .support-field textarea:focus {
        border-color: #8db6f5;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,99,235,.10);
    }

    .support-error {
        margin: 5px 0 0;
        color: #c2414b;
        font-size: 9px;
        line-height: 1.4;
    }

    .support-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        width: 100%;
        padding: 0 16px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        background: #2563eb;
        box-shadow: 0 3px 8px rgba(37,99,235,.18);
        font-family: inherit;
        font-size: 10px;
        font-weight: 500;
        cursor: pointer;
        transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
    }

    .support-primary:hover {
        transform: translateY(-1px);
        background: #1d4ed8;
        box-shadow: 0 5px 12px rgba(37,99,235,.22);
    }

    .support-primary:focus-visible {
        outline: 3px solid rgba(37,99,235,.22);
        outline-offset: 2px;
    }

    .support-empty {
        margin: 15px 17px 17px;
        padding: 18px 14px;
        border: 1px dashed #d8e3f0;
        border-radius: 10px;
        color: #8192aa;
        background: #f8faff;
        font-size: 10px;
        line-height: 1.55;
        text-align: center;
    }

    .support-table-wrap {
        width: 100%;
        overflow-x: auto;
        margin-top: 0 !important;
    }

    .support-table {
        width: 100%;
        min-width: 570px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .support-table thead th {
        padding: 11px 13px;
        border-bottom: 1px solid #dce7f5;
        color: #41658f;
        background: linear-gradient(90deg,#e5efff 0%,#edf4ff 58%,#f5f8ff 100%);
        font-size: 8px;
        line-height: 1.4;
        font-weight: 500;
        letter-spacing: .055em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .support-table tbody td {
        padding: 12px 13px;
        border-bottom: 1px solid #edf2f8;
        color: #526176;
        background: #fff;
        font-size: 9px;
        line-height: 1.5;
        font-weight: 400;
        vertical-align: middle;
    }

    .support-table tbody tr:last-child td { border-bottom: 0; }
    .support-table tbody tr:hover td { background: #f9fbff; }

    .support-table td strong {
        color: #1b2b45;
        font-size: 10px;
        font-weight: 500;
    }

    .support-table .support-muted {
        margin-top: 3px;
        overflow-wrap: anywhere;
    }

    .support-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 22px;
        padding: 3px 8px;
        border: 1px solid #e4eaf2;
        border-radius: 999px;
        color: #64748b;
        background: #f3f6fa;
        font-size: 8px;
        line-height: 1.2;
        font-weight: 500;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .support-status.pending,
    .support-status.open {
        border-color: #f4e4bf;
        color: #a76a08;
        background: #fff8e8;
    }

    .support-status.acknowledged,
    .support-status.in_progress {
        border-color: #d5e4fa;
        color: #315f9a;
        background: #f0f6ff;
    }

    .support-status.resolved,
    .support-status.closed {
        border-color: #d5eadf;
        color: #18794e;
        background: #edf8f1;
    }

    .support-pagination {
        padding: 12px 14px 14px;
        border-top: 1px solid #edf2f8;
        color: #64748b;
        font-size: 9px;
    }

    .support-pagination nav { display: flex; justify-content: center; }
    .support-pagination svg { width: 14px; height: 14px; }
    .support-pagination a,
    .support-pagination span { font-size: 9px; }

    @media (max-width: 1050px) {
        .support-grid { grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); }
    }

    @media (max-width: 800px) {
        .support-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
        .support-page { padding: 16px 12px 24px; }
        .support-hero {
            align-items: flex-start;
            flex-direction: column;
            min-height: 0;
            gap: 13px;
            padding: 21px 19px;
        }
        .support-hero-tag { align-self: flex-start; }
        .support-card-head { padding: 13px 14px 11px; }
        .support-card-body { padding: 13px 14px 15px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .support-page *,
        .support-page *::before,
        .support-page *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }

    /* Typography scale aligned with the Team Performance dashboard */
    .support-page .support-hero h1 {
        font-size: clamp(25px, 2.2vw, 30px);
    }

    .support-page .support-hero p:last-child {
        font-size: 12px;
        line-height: 1.5;
    }

    .support-page .support-card h2 {
        font-size: 13px;
    }

    .support-page .support-muted {
        font-size: 10px;
        line-height: 1.45;
    }

    .support-page .support-field label {
        font-size: 10px;
    }

    .support-page .support-field input,
    .support-page .support-field select,
    .support-page .support-field textarea {
        font-size: 11px;
    }

    .support-page .support-table thead th {
        font-size: 8px;
    }

    .support-page .support-table tbody td {
        font-size: 10px;
    }

    .support-page .support-table td strong {
        font-size: 11px;
    }

    .support-page .support-status {
        font-size: 8px;
    }

    .support-page .support-pagination,
    .support-page .support-pagination a,
    .support-page .support-pagination span {
        font-size: 9px;
    }

</style>

<div class="support-page">
    <div class="support-hero">
        <div>
            <p class="eyebrow">Support Centre</p>
            <h1>Request Assistance</h1>
            <p>Send your query to one administrator. They can acknowledge your request, contact you and mark it resolved.</p>
        </div>
        <span class="support-hero-tag">Assistance Desk</span>
    </div>

    @if (session('success'))
        <div class="support-alert" role="status">{{ session('success') }}</div>
    @endif

    <div class="support-grid">
        <section class="support-card" aria-labelledby="supportRaiseTitle">
            <div class="support-card-head">
                <h2 id="supportRaiseTitle">Raise a new request</h2>
                <p class="support-muted">Select the person you need help from and explain the issue clearly.</p>
            </div>

            <div class="support-card-body">
                @if ($administrators->isEmpty())
                    <div class="support-empty" style="margin:0;">No active administrators are available right now. Please contact your team through your existing channel.</div>
                @else
                    <form method="POST" action="{{ route('support.assistance.store') }}" enctype="multipart/form-data" id="assistance-request-form">
                        @csrf
                        <input type="hidden" name="attachments_integrity" id="assistance-attachments-integrity" value="[]">
                        <div class="support-field">
                            <label for="recipient_user_id">Send request to</label>
                            <select id="recipient_user_id" name="recipient_user_id" required>
                                <option value="">Choose an administrator</option>
                                @foreach ($administrators as $administrator)
                                    @php
                                        $adminRole = $administrator->role instanceof \BackedEnum ? $administrator->role->value : (string) $administrator->role;
                                        $adminDesignation = [
                                            'super_admin' => 'Super Admin',
                                            'admin' => 'Admin / TL',
                                            'qa' => 'QA',
                                            'mis' => 'MIS',
                                        ][$adminRole] ?? 'Administrator';
                                    @endphp
                                    <option value="{{ $administrator->id }}" @selected(old('recipient_user_id') == $administrator->id)>
                                        {{ $administrator->name }} — {{ $adminDesignation }}
                                    </option>
                                @endforeach
                            </select>
                            @error('recipient_user_id') <p class="support-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="support-field">
                            <label for="subject">Subject</label>
                            <input id="subject" name="subject" type="text" maxlength="160" value="{{ old('subject') }}" placeholder="e.g. Application update issue" required>
                            @error('subject') <p class="support-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="support-field">
                            <label for="issue">Explain your query / reason</label>
                            <textarea id="issue" name="issue" maxlength="5000" minlength="5" placeholder="Describe what you need help with..." required>{{ old('issue') }}</textarea>
                            @error('issue') <p class="support-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="support-field" style="margin-top:4px;">
                            <label>Attach screenshots <span style="color:#8192aa;font-weight:400;">(optional)</span></label>
                            <input type="file" id="assistance-attachments" name="attachments[]" accept="image/png,image/jpeg,image/webp" multiple hidden>
                            <div class="support-upload-zone" id="assistance-upload-zone" role="button" tabindex="0" aria-controls="assistance-attachments" aria-label="Choose or paste screenshots">
                                <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/><path d="M12 8v4m-2-2h4"/></svg>
                                <strong>Drop screenshots here</strong>
                                <span>Or browse files / paste a screenshot using Ctrl + V</span>
                                <div class="support-upload-actions">
                                    <button type="button" class="support-upload-button" id="assistance-browse-button">Browse screenshots</button>
                                </div>
                            </div>
                            <p class="support-upload-note">Maximum 3 images · PNG, JPG or WEBP · 5 MB per image. Screenshots are automatically deleted after 72 hours.</p>
                            <p class="support-upload-error" id="assistance-upload-error" role="alert" aria-live="polite"></p>
                            <div class="support-attachment-preview" id="assistance-attachment-preview"></div>
                            @error('attachments') <p class="support-error">{{ $message }}</p> @enderror
                            @error('attachments.*') <p class="support-error">{{ $message }}</p> @enderror
                        </div>

                        <button class="support-primary" type="submit">Send assistance request</button>
                    </form>
                @endif
            </div>
        </section>

        <section class="support-card" aria-labelledby="supportRequestsTitle">
            <div class="support-card-head">
                <h2 id="supportRequestsTitle">My assistance requests</h2>
                <p class="support-muted">Track the status of requests you have sent.</p>
            </div>

            @if ($requests->isEmpty())
                <div class="support-empty">You have not raised any assistance requests yet.</div>
            @else
                <div class="support-card-body" style="padding-bottom:0;">
                    <div class="support-table-wrap">
                        <table class="support-table">
                            <thead>
                                <tr><th>Request</th><th>Sent to</th><th>Attachments</th><th>Status</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->subject }}</strong>
                                            <div class="support-muted" style="max-width:280px;">{{ \Illuminate\Support\Str::limit($item->issue, 95) }}</div>
                                        </td>
                                        <td>
                                            {{ $item->recipient_name }}
                                            <div class="support-muted">{{ str_replace('_', ' ', strtoupper($item->recipient_role)) }}</div>
                                        </td>
                                        <td>
                                            @if ($item->attachments->isNotEmpty())
                                                @foreach ($item->attachments as $attachment)
                                                    <a class="support-attachment-link" style="display:block;margin:2px 0;" href="{{ route('support.attachments.view', $attachment) }}" target="_blank" rel="noopener">{{ $attachment->original_name }}</a>
                                                @endforeach
                                            @else
                                                <span class="support-muted">—</span>
                                            @endif
                                        </td>
                                        <td><span class="support-status {{ $item->status }}">{{ $item->status }}</span></td>
                                        <td>{{ $item->created_at?->format('d M Y, h:i A') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="support-pagination">{{ $requests->links() }}</div>
            @endif
        </section>
    </div>
</div>

<script>
(() => {
    const input = document.getElementById('assistance-attachments');
    const zone = document.getElementById('assistance-upload-zone');
    const browse = document.getElementById('assistance-browse-button');
    const preview = document.getElementById('assistance-attachment-preview');
    const error = document.getElementById('assistance-upload-error');
    const form = document.getElementById('assistance-request-form');
    if (!input || !zone || !browse || !preview || !error || !form) return;

    const allowedTypes = ['image/png', 'image/jpeg', 'image/webp'];
    const maxBytes = 5 * 1024 * 1024;
    const maxFiles = 3;
    let previewUrls = [];
    let filesBeforePicker = [];

    const currentFiles = () => Array.from(input.files || []);
    const setError = (message) => { error.textContent = message || ''; };

    function setFiles(files) {
        const transfer = new DataTransfer();
        files.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;
        renderPreviews();
    }

    function addFiles(incoming, baseFiles = currentFiles()) {
        const accepted = [...baseFiles];
        const rejected = [];
        Array.from(incoming || []).forEach((file) => {
            if (!allowedTypes.includes(file.type)) {
                rejected.push(file.name + ': unsupported image type');
                return;
            }
            if (file.size > maxBytes) {
                rejected.push(file.name + ': larger than 5 MB');
                return;
            }
            if (accepted.length >= maxFiles) {
                rejected.push(file.name + ': maximum 3 screenshots');
                return;
            }
            accepted.push(file);
        });
        setFiles(accepted);
        setError(rejected.join(' · '));
    }

    function renderPreviews() {
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
        previewUrls = [];
        preview.replaceChildren();
        currentFiles().forEach((file, index) => {
            const card = document.createElement('div');
            card.className = 'support-attachment-item';
            const image = document.createElement('img');
            const url = URL.createObjectURL(file);
            previewUrls.push(url);
            image.src = url;
            image.alt = 'Screenshot preview ' + (index + 1);
            const name = document.createElement('span');
            name.className = 'support-attachment-name';
            name.textContent = file.name + ' · ' + (file.size / 1024 / 1024).toFixed(2) + ' MB';
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'support-attachment-remove';
            remove.setAttribute('aria-label', 'Remove ' + file.name);
            remove.textContent = '×';
            remove.addEventListener('click', () => {
                const next = currentFiles();
                next.splice(index, 1);
                setFiles(next);
                setError('');
            });
            card.append(image, remove, name);
            preview.append(card);
        });
    }

    browse.addEventListener('click', () => {
        filesBeforePicker = currentFiles();
        input.click();
    });
    zone.addEventListener('click', (event) => {
        if (event.target.closest('button')) return;
        filesBeforePicker = currentFiles();
        input.click();
    });
    zone.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            input.click();
        }
    });
    input.addEventListener('change', () => {
        const newlySelected = Array.from(input.files || []);
        addFiles([...filesBeforePicker, ...newlySelected], filesBeforePicker);
        filesBeforePicker = [];
    });
    ['dragenter', 'dragover'].forEach((name) => zone.addEventListener(name, (event) => {
        event.preventDefault();
        zone.classList.add('is-dragover');
    }));
    ['dragleave', 'drop'].forEach((name) => zone.addEventListener(name, (event) => {
        event.preventDefault();
        zone.classList.remove('is-dragover');
    }));
    zone.addEventListener('drop', (event) => addFiles(event.dataTransfer.files));
    async function normalizePastedImage(blob, index) {
        // Re-decode clipboard pixels and export a fresh PNG. Some clipboard providers
        // expose an image/png Blob whose original byte stream is malformed/incomplete.
        // Re-encoding in the browser prevents that byte stream from being saved as a
        // .png file that later fails in the browser and in desktop image viewers.
        if (typeof createImageBitmap !== 'function') {
            throw new Error('This browser cannot safely process pasted screenshots. Please use Browse files.');
        }

        let bitmap;
        try {
            bitmap = await createImageBitmap(blob);
            const width = bitmap.width;
            const height = bitmap.height;
            if (!width || !height || width * height > 40000000) {
                throw new Error('The pasted screenshot dimensions are not supported.');
            }

            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const context = canvas.getContext('2d');
            if (!context) throw new Error('The pasted screenshot could not be processed.');
            context.drawImage(bitmap, 0, 0);

            const normalizedBlob = await new Promise((resolve, reject) => {
                canvas.toBlob((result) => {
                    if (result) resolve(result);
                    else reject(new Error('The pasted screenshot could not be encoded.'));
                }, 'image/png');
            });

            if (normalizedBlob.size > maxBytes) {
                throw new Error('The pasted screenshot is larger than 5 MB after processing.');
            }

            return new File(
                [normalizedBlob],
                'pasted-screenshot-' + Date.now() + '-' + index + '.png',
                { type: 'image/png', lastModified: Date.now() }
            );
        } finally {
            if (bitmap && typeof bitmap.close === 'function') bitmap.close();
        }
    }

    document.addEventListener('paste', (event) => {
        const clipboardImages = Array.from(event.clipboardData?.items || [])
            .filter((item) => item.kind === 'file' && allowedTypes.includes(item.type))
            .map((item) => item.getAsFile())
            .filter(Boolean);

        if (!clipboardImages.length) return;

        // Prevent the browser's normal paste action immediately; decoding is async.
        event.preventDefault();
        (async () => {
            const normalizedImages = [];
            const pasteErrors = [];
            for (let index = 0; index < clipboardImages.length; index += 1) {
                try {
                    normalizedImages.push(await normalizePastedImage(clipboardImages[index], index));
                } catch (pasteError) {
                    pasteErrors.push(pasteError?.message || 'A pasted screenshot could not be processed.');
                }
            }

            if (normalizedImages.length) addFiles(normalizedImages);
            if (pasteErrors.length) {
                const existingError = error.textContent ? error.textContent + ' · ' : '';
                setError(existingError + pasteErrors.join(' · '));
            }
        })();
    });
    const integrityField = document.getElementById('assistance-attachments-integrity');
    let integrityReadyToSubmit = false;
    let calculatingIntegrity = false;

    async function sha256File(file) {
        const buffer = await file.arrayBuffer();
        const digest = await window.crypto.subtle.digest('SHA-256', buffer);
        return Array.from(new Uint8Array(digest), (byte) => byte.toString(16).padStart(2, '0')).join('');
    }

    form.addEventListener('submit', async (event) => {
        if (integrityReadyToSubmit) {
            integrityReadyToSubmit = false;
            return;
        }

        const files = currentFiles();
        if (files.length > maxFiles || files.some((file) => !allowedTypes.includes(file.type) || file.size > maxBytes)) {
            event.preventDefault();
            setError('Please check the screenshot format, size and maximum of 3 files before submitting.');
            return;
        }

        if (!files.length) {
            if (integrityField) integrityField.value = '[]';
            return;
        }

        event.preventDefault();
        if (calculatingIntegrity) return;
        calculatingIntegrity = true;
        setError('Verifying screenshot files…');

        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) submitButton.disabled = true;

        try {
            if (!window.crypto || !window.crypto.subtle || !integrityField) {
                throw new Error('This browser cannot verify screenshot uploads. Please use an up-to-date Chrome or Edge browser.');
            }

            const manifest = await Promise.all(files.map(async (file) => ({
                size: file.size,
                type: file.type,
                sha256: await sha256File(file),
            })));

            integrityField.value = JSON.stringify(manifest);
            setError('');
            integrityReadyToSubmit = true;
            form.requestSubmit();
        } catch (verificationError) {
            setError(verificationError?.message || 'The screenshot could not be verified. Please select it again.');
            if (submitButton) submitButton.disabled = false;
            calculatingIntegrity = false;
        }
    });
    window.addEventListener('beforeunload', () => previewUrls.forEach((url) => URL.revokeObjectURL(url)));
})();
</script>

@endsection
