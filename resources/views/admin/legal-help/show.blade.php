@extends('admin.layout.app')

@section('title', $legalRequest->request_number)
@section('page-title', $legalRequest->request_number)
@section('page-subtitle', 'Legal request detail')

@push('styles')
<style>
    /* =========================================
       LEGAL HELP DETAIL - MINIMAL ADMIN UI
    ========================================= */

    .lhd-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .lhd-page * {
        box-sizing: border-box;
    }

    /* Back link */

    .lhd-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 18px;
        color: #64748b;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .lhd-back:hover {
        color: #2563eb;
    }

    /* Alert */

    .lhd-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
        line-height: 1.6;
    }

    .lhd-alert i {
        margin-top: 3px;
    }

    .lhd-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Layout */

    .lhd-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        align-items: start;
    }

    @media (min-width: 1024px) {
        .lhd-grid {
            grid-template-columns: 380px 1fr;
        }
    }

    .lhd-col {
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
    }

    /* Cards */

    .lhd-card {
        padding: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .lhd-card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 16px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
    }

    .lhd-card-title i {
        color: #3376f2;
        font-size: 13px;
    }

    /* Request summary */

    .lhd-req-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 12px;
    }

    .lhd-req-id {
        display: inline-flex;
        align-items: center;
        padding: 4px 9px;
        border: 1px solid #dbeafe;
        border-radius: 5px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
    }

    .lhd-req-title {
        margin: 0 0 8px;
        color: #0f172a;
        font-size: 17px;
        font-weight: 600;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .lhd-req-desc {
        margin: 0;
        color: #475569;
        font-size: 13px;
        line-height: 1.75;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .lhd-dl {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin: 18px 0 0;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .lhd-dl dt {
        margin-bottom: 4px;
        color: #94a3b8;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .lhd-dl dd {
        margin: 0;
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    /* Pills */

    .lhd-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .lhd-pill-red    { border-color: #fecaca; background: #fef2f2; color: #b91c1c; }
    .lhd-pill-orange { border-color: #fde68a; background: #fffbeb; color: #92400e; }
    .lhd-pill-green  { border-color: #bbf7d0; background: #f0fdf4; color: #166534; }
    .lhd-pill-blue   { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
    .lhd-pill-gray   { border-color: #e2e8f0; background: #f8fafc; color: #475569; }

    /* Forms */

    .lhd-label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    .lhd-field {
        display: block;
        width: 100%;
        min-height: 38px;
        padding: 8px 11px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .lhd-field::placeholder {
        color: #94a3b8;
    }

    .lhd-field:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.12);
    }

    textarea.lhd-field {
        resize: vertical;
        line-height: 1.6;
    }

    .lhd-form-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .lhd-form-row .lhd-field {
        flex: 1;
        margin-bottom: 0;
    }

    /* Buttons */

    .lhd-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 16px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .lhd-btn:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.16);
        outline-offset: 2px;
    }

    .lhd-btn-primary {
        border-color: #3376f2;
        background: #3376f2;
        color: #ffffff;
    }

    .lhd-btn-primary:hover {
        border-color: #2563eb;
        background: #2563eb;
    }

    .lhd-btn-outline {
        border-color: #e2e8f0;
        background: #ffffff;
        color: #475569;
    }

    .lhd-btn-outline:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    .lhd-btn-block {
        width: 100%;
    }

    /* Chat */

    .lhd-chat {
        display: flex;
        flex-direction: column;
        gap: 14px;
        height: 380px;
        padding: 16px;
        margin-bottom: 16px;
        overflow-x: hidden;
        overflow-y: scroll;
        border: 1px solid #f1f5f9;
        border-radius: 8px;
        background: #f8fafc;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }

    .lhd-chat::-webkit-scrollbar {
        width: 8px;
    }

    .lhd-chat::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 8px;
    }

    .lhd-chat::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 8px;
    }

    .lhd-chat::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .lhd-msg-row {
        display: flex;
    }

    .lhd-msg-row.mine {
        justify-content: flex-end;
    }

    .lhd-msg-row.theirs {
        justify-content: flex-start;
    }

    .lhd-bubble {
        max-width: 75%;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .lhd-bubble.mine {
        border-bottom-right-radius: 4px;
        background: #3376f2;
        color: #ffffff;
    }

    .lhd-bubble.theirs {
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
        background: #ffffff;
        color: #334155;
    }

    .lhd-sender {
        margin-bottom: 3px;
        font-size: 11px;
        font-weight: 600;
        opacity: 0.85;
    }

    .lhd-attachment {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        font-size: 12px;
        text-decoration: none;
    }

    .lhd-attachment:hover {
        text-decoration: underline;
    }

    .lhd-bubble.mine .lhd-attachment {
        color: #dbe7ff;
    }

    .lhd-bubble.theirs .lhd-attachment {
        color: #2563eb;
    }

    .lhd-time {
        margin-top: 5px;
        font-size: 10.5px;
        opacity: 0.7;
    }

    .lhd-chat-form {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .lhd-chat-form input[type="text"] {
        flex: 1;
        min-width: 0;
        min-height: 38px;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .lhd-chat-form input[type="text"]:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.12);
    }

    .lhd-attach {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #64748b;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease, color 0.15s ease;
    }

    .lhd-attach:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    .lhd-attach input {
        display: none;
    }

    .lhd-attach-count {
        position: absolute;
        top: -6px;
        right: -6px;
        display: none;
        align-items: center;
        justify-content: center;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 9px;
        background: #3376f2;
        color: #ffffff;
        font-size: 10px;
        font-weight: 600;
    }

    .lhd-attach-count.show {
        display: inline-flex;
    }

    /* Documents */

    .lhd-doc-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 0 0 16px;
        padding: 0;
        list-style: none;
    }

    .lhd-doc-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        transition: border-color 0.15s ease;
    }

    .lhd-doc-item:hover {
        border-color: #3376f2;
    }

    .lhd-doc-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .lhd-doc-info {
        flex: 1;
        min-width: 0;
    }

    .lhd-doc-info a {
        display: block;
        overflow: hidden;
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .lhd-doc-info a:hover {
        color: #2563eb;
    }

    .lhd-doc-meta {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: 11.5px;
    }

    .lhd-upload-form {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    .lhd-upload-form input[type="file"] {
        flex: 1;
        min-width: 0;
        color: #64748b;
        font-size: 12.5px;
    }

    .lhd-upload-form input[type="file"]::file-selector-button {
        padding: 7px 12px;
        margin-right: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f8fafc;
        color: #475569;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
    }

    .lhd-upload-form input[type="file"]::file-selector-button:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    /* Timeline */

    .lhd-timeline {
        position: relative;
        margin: 0;
        padding: 0 0 0 26px;
        list-style: none;
    }

    .lhd-timeline::before {
        content: '';
        position: absolute;
        top: 6px;
        bottom: 6px;
        left: 7px;
        width: 2px;
        background: #e2e8f0;
    }

    .lhd-timeline li {
        position: relative;
        margin-bottom: 20px;
    }

    .lhd-timeline li:last-child {
        margin-bottom: 0;
    }

    .lhd-dot {
        position: absolute;
        top: 2px;
        left: -26px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
        border: 3px solid #ffffff;
        border-radius: 50%;
        background: #3376f2;
        box-shadow: 0 0 0 1px #bfdbfe;
    }

    .lhd-step-title {
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.5;
    }

    .lhd-step-desc {
        margin-top: 2px;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .lhd-step-meta {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 11.5px;
    }

    .lhd-empty-mini {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    .lhd-chat .lhd-empty-mini {
        padding: 24px 0;
        text-align: center;
    }

    .lhd-chat .lhd-msg-row {
        flex-shrink: 0;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .lhd-page {
            padding: 20px 14px;
        }

        .lhd-card {
            padding: 16px;
        }

        .lhd-bubble {
            max-width: 88%;
        }

        .lhd-form-row,
        .lhd-upload-form {
            flex-direction: column;
            align-items: stretch;
        }
    }

    @media (max-width: 480px) {
        .lhd-page {
            padding: 16px 10px;
        }

        .lhd-dl {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

@php
    $priorityPill = ['red' => 'lhd-pill-red', 'orange' => 'lhd-pill-orange', 'green' => 'lhd-pill-green'][$legalRequest->priority_color] ?? 'lhd-pill-gray';
    $statusPill   = ['gray' => 'lhd-pill-gray', 'orange' => 'lhd-pill-orange', 'blue' => 'lhd-pill-blue', 'green' => 'lhd-pill-green'][$legalRequest->status_color] ?? 'lhd-pill-gray';
@endphp

<div class="lhd-page">

    <a href="{{ route('admin.legal-help.index') }}" class="lhd-back">
        <i class="fa-solid fa-arrow-left"></i> Back to Legal Help
    </a>

    @if(session('success'))
        <div class="lhd-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="lhd-alert lhd-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="lhd-grid">

        {{-- Left: request info + controls --}}
        <div class="lhd-col">

            {{-- Request summary --}}
            <div class="lhd-card">

                <div class="lhd-req-top">
                    <span class="lhd-req-id">{{ $legalRequest->request_number }}</span>
                    <span class="lhd-pill {{ $statusPill }}">{{ $legalRequest->status_label }}</span>
                </div>

                <h2 class="lhd-req-title">{{ $legalRequest->issue_title }}</h2>
                <p class="lhd-req-desc">{{ $legalRequest->description }}</p>

                <dl class="lhd-dl">
                    <div>
                        <dt>Employee</dt>
                        <dd>{{ $legalRequest->employee->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>Category</dt>
                        <dd>{{ $legalRequest->category }}</dd>
                    </div>
                    <div>
                        <dt>Priority</dt>
                        <dd><span class="lhd-pill {{ $priorityPill }}">{{ $legalRequest->priority_label }}</span></dd>
                    </div>
                    <div>
                        <dt>Raised On</dt>
                        <dd>{{ $legalRequest->created_at->format('d M Y') }}</dd>
                    </div>
                </dl>

            </div>

            {{-- Assign --}}
            <div class="lhd-card">
                <h3 class="lhd-card-title"><i class="fa-solid fa-user-tie"></i> Assign Handler</h3>

                <form action="{{ route('admin.legal-help.assign', $legalRequest) }}" method="POST" class="lhd-form-row">
                    @csrf
                    <select name="assigned_admin_id" required class="lhd-field">
                        <option value="">Select admin/lawyer</option>
                        @foreach($admins as $admin)
                            <option value="{{ $admin->id }}" @selected($legalRequest->assigned_admin_id === $admin->id)>{{ $admin->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="lhd-btn lhd-btn-primary">Assign</button>
                </form>
            </div>

            {{-- Status --}}
            <div class="lhd-card">
                <h3 class="lhd-card-title"><i class="fa-solid fa-arrows-rotate"></i> Update Status</h3>

                <form action="{{ route('admin.legal-help.status', $legalRequest) }}" method="POST">
                    @csrf

                    <label class="lhd-label" for="lhd-status">Status</label>
                    <select name="status" id="lhd-status" required class="lhd-field">
                        @foreach(['submitted' => 'Submitted', 'under_review' => 'Under Review', 'assigned' => 'Assigned', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}" @selected($legalRequest->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <label class="lhd-label" for="lhd-status-note">Note</label>
                    <input type="text" name="note" id="lhd-status-note" placeholder="Optional note shown in timeline..." class="lhd-field">

                    <button type="submit" class="lhd-btn lhd-btn-primary lhd-btn-block">Update Status</button>
                </form>
            </div>

            {{-- Add note --}}
            <div class="lhd-card">
                <h3 class="lhd-card-title"><i class="fa-regular fa-note-sticky"></i> Add Timeline Note</h3>

                <form action="{{ route('admin.legal-help.notes.store', $legalRequest) }}" method="POST">
                    @csrf
                    <input type="text" name="title" required placeholder="e.g. Admin Note, Legal Advice" class="lhd-field">
                    <textarea name="description" required rows="3" placeholder="Details..." class="lhd-field"></textarea>
                    <button type="submit" class="lhd-btn lhd-btn-outline lhd-btn-block">Add Note</button>
                </form>
            </div>

        </div>

        {{-- Right: chat + documents + timeline --}}
        <div class="lhd-col">

            {{-- Chat --}}
            <div class="lhd-card">
                <h3 class="lhd-card-title"><i class="fa-regular fa-comments"></i> Legal Help Centre</h3>

                <div class="lhd-chat" id="lhdChat">
                    @forelse($legalRequest->messages as $message)
                        @php $isAdmin = $message->sender_type === 'admin'; @endphp

                        <div class="lhd-msg-row {{ $isAdmin ? 'mine' : 'theirs' }}">
                            <div class="lhd-bubble {{ $isAdmin ? 'mine' : 'theirs' }}">

                                <div class="lhd-sender">
                                    {{ $message->sender->name ?? 'Legal Team' }}
                                    @if(!$isAdmin) (employee) @endif
                                </div>

                                <div>{{ $message->message }}</div>

                                @foreach($message->attachments as $attachment)
                                    <a href="{{ Storage::disk('public')->url($attachment->file_path) }}"
                                       target="_blank" rel="noopener" class="lhd-attachment">
                                        <i class="fa-solid fa-paperclip"></i> {{ $attachment->file_name }}
                                    </a>
                                @endforeach

                                <div class="lhd-time">{{ $message->created_at->format('d M, h:i A') }}</div>

                            </div>
                        </div>
                    @empty
                        <p class="lhd-empty-mini">No messages yet.</p>
                    @endforelse
                </div>

                <form action="{{ route('admin.legal-help.messages.store', $legalRequest) }}"
                      method="POST" enctype="multipart/form-data" class="lhd-chat-form">
                    @csrf

                    <input type="text" name="message" required placeholder="Reply to employee...">

                    <label class="lhd-attach" title="Attach files">
                        <i class="fa-solid fa-paperclip"></i>
                        <input type="file" name="attachments[]" multiple id="lhdAttachInput">
                        <span class="lhd-attach-count" id="lhdAttachCount"></span>
                    </label>

                    <button type="submit" class="lhd-btn lhd-btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> Send
                    </button>
                </form>
            </div>

            {{-- Documents --}}
            <div class="lhd-card">
                <h3 class="lhd-card-title"><i class="fa-regular fa-folder-open"></i> Documents</h3>

                <ul class="lhd-doc-list">
                    @forelse($legalRequest->documents as $document)
                        <li class="lhd-doc-item">
                            <span class="lhd-doc-icon"><i class="fa-regular fa-file-lines"></i></span>

                            <div class="lhd-doc-info">
                                <a href="{{ Storage::disk('public')->url($document->file_path) }}"
                                   target="_blank" rel="noopener" title="{{ $document->file_name }}">
                                    {{ $document->file_name }}
                                </a>
                                <span class="lhd-doc-meta">
                                    {{ $document->file_size_human }} &middot;
                                    {{ $document->uploaded_by_type === 'admin' ? 'Admin' : 'Employee' }}
                                </span>
                            </div>
                        </li>
                    @empty
                        <li class="lhd-empty-mini">No documents uploaded.</li>
                    @endforelse
                </ul>

                <form action="{{ route('admin.legal-help.documents.store', $legalRequest) }}"
                      method="POST" enctype="multipart/form-data" class="lhd-upload-form">
                    @csrf
                    <input type="file" name="documents[]" multiple required>
                    <button type="submit" class="lhd-btn lhd-btn-outline">
                        <i class="fa-solid fa-arrow-up-from-bracket"></i> Upload
                    </button>
                </form>
            </div>

            {{-- Timeline --}}
            <div class="lhd-card">
                <h3 class="lhd-card-title"><i class="fa-solid fa-timeline"></i> Timeline</h3>

                <ol class="lhd-timeline">
                    @forelse($legalRequest->timelines as $step)
                        <li>
                            <span class="lhd-dot"></span>

                            <div class="lhd-step-title">{{ $step->title }}</div>

                            @if($step->description)
                                <div class="lhd-step-desc">{{ $step->description }}</div>
                            @endif

                            <div class="lhd-step-meta">
                                {{ $step->created_at->format('d M Y, h:i A') }}
                                @if($step->creator) &middot; {{ $step->creator->name }} @endif
                            </div>
                        </li>
                    @empty
                        <li><p class="lhd-empty-mini">No updates yet.</p></li>
                    @endforelse
                </ol>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    (function () {
        // Scroll chat to the latest message.
        var chat = document.getElementById('lhdChat');
        if (chat) {
            chat.scrollTop = chat.scrollHeight;
        }

        // Show how many files are attached.
        var input = document.getElementById('lhdAttachInput');
        var count = document.getElementById('lhdAttachCount');

        if (input && count) {
            input.addEventListener('change', function () {
                var total = input.files ? input.files.length : 0;
                count.textContent = total;
                count.classList.toggle('show', total > 0);
            });
        }
    })();
</script>
@endpush