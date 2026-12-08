@extends('layouts.app')

@section('title', 'Request Assistance')

@section('content')
@include('support.partials.styles')
<div class="support-page">
    <div class="support-hero">
        <div>
            <p class="eyebrow">Support Centre</p>
            <h1>Request Assistance</h1>
            <p>Send your query to one administrator. They can acknowledge your request, contact you and mark it resolved.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="support-alert">{{ session('success') }}</div>
    @endif

    <div class="support-grid">
        <section class="support-card">
            <h2>Raise a new request</h2>
            <p class="support-muted">Select the person you need help from and explain the issue clearly.</p>

            @if ($administrators->isEmpty())
                <div class="support-empty" style="margin-top:16px;">No active administrators are available right now. Please contact your team through your existing channel.</div>
            @else
                <form method="POST" action="{{ route('support.assistance.store') }}">
                    @csrf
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

                    <button class="support-primary" type="submit">Send assistance request</button>
                </form>
            @endif
        </section>

        <section class="support-card">
            <h2>My assistance requests</h2>
            <p class="support-muted">Track the status of requests you have sent.</p>
            @if ($requests->isEmpty())
                <div class="support-empty" style="margin-top:16px;">You have not raised any assistance requests yet.</div>
            @else
                <div class="support-table-wrap" style="margin-top:12px;">
                    <table class="support-table">
                        <thead><tr><th>Request</th><th>Sent to</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                        @foreach ($requests as $item)
                            <tr>
                                <td><strong>{{ $item->subject }}</strong><div class="support-muted" style="margin-top:4px;max-width:280px;">{{ \Illuminate\Support\Str::limit($item->issue, 95) }}</div></td>
                                <td>{{ $item->recipient_name }}<div class="support-muted">{{ str_replace('_', ' ', strtoupper($item->recipient_role)) }}</div></td>
                                <td><span class="support-status {{ $item->status }}">{{ $item->status }}</span></td>
                                <td>{{ $item->created_at?->format('d M Y, h:i A') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="support-pagination">{{ $requests->links() }}</div>
            @endif
        </section>
    </div>
</div>
@endsection
