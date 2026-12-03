
{{-- resources/views/employees/legal-help/partials/messages.blade.php --}}

@push('styles')
<style>
/* =========================================================
   LEGAL HELP CHAT — SCOPED PROFESSIONAL DESIGN
========================================================= */

.legal-chat {
    --chat-primary: #2563eb;
    --chat-primary-dark: #1d4ed8;
    --chat-text: #172554;
    --chat-muted: #7b8ba8;
    --chat-border: #e5edf8;
    --chat-bg: #f8faff;

    display: flex;
    flex-direction: column;
    flex: 1;
    min-width: 0;
    min-height: 540px;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
}

.legal-chat *,
.legal-chat *::before,
.legal-chat *::after {
    box-sizing: border-box;
}

.legal-chat-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 22px 24px;
    border-bottom: 1px solid var(--chat-border);
    background: #fff;
}

.legal-chat-header-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    border-radius: 15px;
    color: var(--chat-primary);
    background: #eaf1ff;
}

.legal-chat-header-icon svg {
    width: 22px;
    height: 22px;
}

.legal-chat-heading {
    min-width: 0;
}

.legal-chat-title {
    margin: 0;
    color: var(--chat-text);
    font-size: 18px;
    font-weight: 600;
    line-height: 1.4;
}

.legal-chat-subtitle {
    margin: 4px 0 0;
    color: var(--chat-muted);
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.legal-chat-online {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 5px;
    color: #168653;
    font-size: 11px;
}

.legal-chat-online-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
}

/* Message list */

.legal-chat-body {
    display: flex;
    flex: 1;
    flex-direction: column;
    gap: 22px;
    min-width: 0;
    min-height: 340px;
    max-height: 560px;
    padding: 25px;
    overflow-x: hidden;
    overflow-y: auto;
    background:
        radial-gradient(circle at top left, rgba(37, 99, 235, .035), transparent 35%),
        #fff;
    scroll-behavior: smooth;
}

.legal-chat-row {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    min-width: 0;
}

.legal-chat-row.mine {
    justify-content: flex-end;
}

.legal-chat-row.theirs {
    justify-content: flex-start;
}

.legal-chat-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border-radius: 50%;
    color: #315cb3;
    background: #eaf1ff;
    font-size: 11px;
    font-weight: 600;
}

.legal-chat-row.mine .legal-chat-avatar {
    color: #fff;
    background: linear-gradient(135deg, #4387ff, #2563eb);
}

.legal-chat-bubble {
    width: fit-content;
    max-width: min(78%, 490px);
    min-width: 80px;
    padding: 13px 16px 10px;
    border: 1px solid #e9eef6;
    border-radius: 16px 16px 16px 5px;
    background: #f5f7fb;
    color: #334155;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.legal-chat-row.mine .legal-chat-bubble {
    border-color: transparent;
    border-radius: 16px 16px 5px 16px;
    background: linear-gradient(135deg, #3478f6, #2563eb);
    color: #fff;
    box-shadow: 0 5px 12px rgba(37, 99, 235, .12);
}

.legal-chat-sender {
    margin: 0 0 5px;
    color: #526789;
    font-size: 11px;
    font-weight: 600;
}

.legal-chat-message {
    margin: 0;
    font-size: 13px;
    line-height: 1.75;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.legal-chat-meta {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
    margin-top: 8px;
    color: #8797b0;
    font-size: 10px;
    line-height: 1.4;
}

.legal-chat-row.mine .legal-chat-meta {
    color: rgba(255, 255, 255, .8);
}

.legal-chat-file-list {
    display: grid;
    gap: 7px;
    margin-top: 12px;
}

.legal-chat-file {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    padding: 9px 10px;
    border: 1px solid #e0e9fa;
    border-radius: 10px;
    background: rgba(255, 255, 255, .75);
    color: var(--chat-primary);
    text-decoration: none;
    font-size: 11px;
    line-height: 1.5;
    overflow-wrap: anywhere;
    transition: background .2s ease;
}

.legal-chat-file:hover {
    background: #fff;
}

.legal-chat-row.mine .legal-chat-file {
    border-color: rgba(255, 255, 255, .25);
    background: rgba(255, 255, 255, .12);
    color: #fff;
}

.legal-chat-file-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #e9f0ff;
    color: #2563eb;
}

.legal-chat-row.mine .legal-chat-file-icon {
    background: rgba(255, 255, 255, .18);
    color: #fff;
}

.legal-chat-file-icon svg {
    width: 15px;
    height: 15px;
}

.legal-chat-file-name {
    min-width: 0;
    overflow-wrap: anywhere;
}

/* Empty conversation */

.legal-chat-empty {
    display: flex;
    flex: 1;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 230px;
    padding: 30px 15px;
    text-align: center;
}

.legal-chat-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 55px;
    margin-bottom: 14px;
    border-radius: 18px;
    background: #eef4ff;
    color: var(--chat-primary);
}

.legal-chat-empty-icon svg {
    width: 25px;
    height: 25px;
}

.legal-chat-empty h4 {
    margin: 0;
    color: var(--chat-text);
    font-size: 14px;
    font-weight: 600;
}

.legal-chat-empty p {
    max-width: 280px;
    margin: 7px 0 0;
    color: var(--chat-muted);
    font-size: 12px;
    line-height: 1.7;
}

/* Composer */

.legal-chat-composer {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    min-width: 0;
    padding: 19px 24px 22px;
    border-top: 1px solid var(--chat-border);
    background: #fbfcff;
}

.legal-chat-form {
    display: flex;
    flex: 1;
    align-items: flex-end;
    gap: 10px;
    min-width: 0;
    margin: 0;
}

.legal-chat-input-wrap {
    display: flex;
    flex: 1;
    align-items: center;
    gap: 10px;
    min-width: 0;
    min-height: 48px;
    padding: 0 13px;
    border: 1px solid #dce5f3;
    border-radius: 13px;
    background: #fff;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.legal-chat-input-wrap:focus-within {
    border-color: #7ca8ff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
}

.legal-chat-input-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #7386a6;
}

.legal-chat-input-icon svg {
    width: 19px;
    height: 19px;
}

.legal-chat-input {
    width: 100%;
    min-width: 0;
    min-height: 44px;
    padding: 10px 0;
    border: 0 !important;
    outline: none !important;
    background: transparent !important;
    box-shadow: none !important;
    color: #1e293b;
    font-family: inherit;
    font-size: 14px;
    line-height: 1.5;
}

.legal-chat-input::placeholder {
    color: #91a0b8;
}

.legal-chat-attachment {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border-radius: 10px;
    color: #637797;
    cursor: pointer;
    transition: background .2s ease, color .2s ease;
}

.legal-chat-attachment:hover {
    background: #eaf1ff;
    color: var(--chat-primary);
}

.legal-chat-attachment svg {
    width: 20px;
    height: 20px;
}

.legal-chat-attachment input {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
}

.legal-chat-send {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 48px;
    padding: 0 21px;
    flex-shrink: 0;
    border: 0;
    border-radius: 12px;
    background: linear-gradient(135deg, #3478f6, #2563eb);
    color: #fff;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(37, 99, 235, .15);
    transition: transform .2s ease, box-shadow .2s ease;
}

.legal-chat-send:hover {
    box-shadow: 0 7px 15px rgba(37, 99, 235, .22);
    transform: translateY(-1px);
}

.legal-chat-send:active {
    transform: scale(.98);
}

.legal-chat-send svg {
    width: 17px;
    height: 17px;
}

.legal-chat-selected-files {
    display: none;
    margin: 8px 0 0;
    color: #587095;
    font-size: 11px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.legal-chat-help {
    margin: 9px 0 0;
    color: #9aa8bc;
    font-size: 10px;
    line-height: 1.5;
}

/* Mobile */

@media (max-width: 767px) {
    .legal-chat {
        min-height: 460px;
        border-radius: 13px;
    }

    .legal-chat-header {
        gap: 11px;
        padding: 16px;
    }

    .legal-chat-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
    }

    .legal-chat-title {
        font-size: 16px;
    }

    .legal-chat-body {
        gap: 17px;
        min-height: 300px;
        max-height: 450px;
        padding: 17px 12px;
    }

    .legal-chat-bubble {
        max-width: 84%;
        padding: 11px 12px 9px;
    }

    .legal-chat-message {
        font-size: 13px;
    }

    .legal-chat-avatar {
        width: 29px;
        height: 29px;
        font-size: 10px;
    }

    .legal-chat-composer {
        padding: 13px 12px 15px;
    }

    .legal-chat-form {
        gap: 7px;
    }

    .legal-chat-input-wrap {
        gap: 7px;
        min-height: 46px;
        padding: 0 10px;
    }

    .legal-chat-input {
        min-height: 42px;
        font-size: 16px !important;
    }

    .legal-chat-input::placeholder {
        font-size: 14px;
    }

    .legal-chat-send {
        min-height: 46px;
        padding: 0 13px;
        border-radius: 11px;
    }

    .legal-chat-send span {
        display: none;
    }

    .legal-chat-send svg {
        width: 19px;
        height: 19px;
    }

    .legal-chat-attachment {
        width: 31px;
        height: 38px;
    }
}

@media (max-width: 380px) {
    .legal-chat-composer {
        padding-right: 9px;
        padding-left: 9px;
    }

    .legal-chat-form {
        gap: 5px;
    }

    .legal-chat-input-wrap {
        gap: 6px;
        padding-right: 7px;
        padding-left: 8px;
    }

    .legal-chat-input-icon svg {
        width: 16px;
        height: 16px;
    }

    .legal-chat-send {
        padding: 0 11px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .legal-chat *,
    .legal-chat *::before,
    .legal-chat *::after {
        scroll-behavior: auto !important;
        transition: none !important;
    }
}
</style>
@endpush

<div class="legal-chat">

    {{-- Chat header --}}
    <div class="legal-chat-header">
        <div class="legal-chat-header-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
            </svg>
        </div>

        <div class="legal-chat-heading">
            <h3 class="legal-chat-title">Messages</h3>

            <p class="legal-chat-subtitle">
                @if($legalRequest->lawyer)
                    Your conversation with {{ $legalRequest->lawyer->name }}
                @else
                    Your conversation with the legal support team
                @endif
            </p>

            <span class="legal-chat-online">
                <span class="legal-chat-online-dot"></span>
                Legal support conversation
            </span>
        </div>
    </div>

    {{-- Conversation --}}
    <div class="legal-chat-body" id="legalChatMessages"
         role="log" aria-live="polite" aria-label="Message history">

        @forelse($legalRequest->messages as $message)
            @php
                $isMine = (string) $message->sender_id === (string) auth()->id();
                $senderName = $message->sender->name ?? 'Legal Team';
                $initials = collect(preg_split('/\s+/', trim($senderName)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                    ->implode('');

                $initials = $initials ?: 'LT';
            @endphp

            <div class="legal-chat-row {{ $isMine ? 'mine' : 'theirs' }}">

                @unless($isMine)
                    <div class="legal-chat-avatar" title="{{ $senderName }}">
                        {{ $initials }}
                    </div>
                @endunless

                <div class="legal-chat-bubble">

                    @unless($isMine)
                        <p class="legal-chat-sender">{{ $senderName }}</p>
                    @endunless

                    @if(filled($message->message))
                        <p class="legal-chat-message">{{ $message->message }}</p>
                    @endif

                    @if($message->attachments->count())
                        <div class="legal-chat-file-list">
                            @foreach($message->attachments as $attachment)
                                <a href="{{ Storage::disk('public')->url($attachment->file_path) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="legal-chat-file">

                                    <span class="legal-chat-file-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                            <path d="M13 2v7h7"/>
                                            <path d="M8 15h8M8 18h6"/>
                                        </svg>
                                    </span>

                                    <span class="legal-chat-file-name">
                                        {{ $attachment->file_name }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="legal-chat-meta">
                        <time datetime="{{ $message->created_at->toIso8601String() }}">
                            {{ $message->created_at->format('d M, h:i A') }}
                        </time>

                        @if($isMine)
                            <svg viewBox="0 0 24 24" width="14" height="14"
                                 fill="none" stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-label="Sent">
                                <path d="m2 12 4 4L16 6"/>
                                <path d="m9 12 4 4L22 7"/>
                            </svg>
                        @endif
                    </div>
                </div>

                @if($isMine)
                    <div class="legal-chat-avatar" title="You">
                        {{ strtoupper(substr(auth()->user()->name ?? 'ME', 0, 2)) }}
                    </div>
                @endif
            </div>

        @empty
            <div class="legal-chat-empty">
                <div class="legal-chat-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
                    </svg>
                </div>

                <h4>Start a conversation</h4>
                <p>No messages yet. Send your first message to communicate with the legal support team.</p>
            </div>
        @endforelse
    </div>

    {{-- Message composer --}}
    <div class="legal-chat-composer">
        <div style="flex:1;min-width:0;">
            <form action="{{ route('employee.legal-help.messages.store', $legalRequest) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="legal-chat-form"
                  id="legalChatForm">

                @csrf

                <div class="legal-chat-input-wrap">
                    <label for="legalChatAttachment"
                           class="legal-chat-attachment"
                           title="Attach files">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="m21.4 11.1-8.5 8.5a6 6 0 0 1-8.5-8.5l9.2-9.2a4 4 0 0 1 5.7 5.7L10 17.4a2 2 0 0 1-2.8-2.8l8.5-8.5"/>
                        </svg>

                        <input type="file"
                               id="legalChatAttachment"
                               name="attachments[]"
                               multiple
                               aria-label="Attach files">
                    </label>

                    <input type="text"
                           id="legalChatMessage"
                           name="message"
                           required
                           maxlength="5000"
                           autocomplete="off"
                           placeholder="Type your message..."
                           class="legal-chat-input">
                </div>

                <button type="submit" class="legal-chat-send">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4Z"/>
                        <path d="M22 2 11 13"/>
                    </svg>
                    <span>Send</span>
                </button>
            </form>

            <p class="legal-chat-selected-files" id="legalChatSelectedFiles"></p>

            <p class="legal-chat-help">
                Press Send to submit your message.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatBody = document.getElementById('legalChatMessages');
    const fileInput = document.getElementById('legalChatAttachment');
    const selectedFiles = document.getElementById('legalChatSelectedFiles');
    const chatForm = document.getElementById('legalChatForm');
    const chatMessage = document.getElementById('legalChatMessage');

    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    if (fileInput && selectedFiles) {
        fileInput.addEventListener('change', function () {
            const files = Array.from(this.files || []);

            if (!files.length) {
                selectedFiles.style.display = 'none';
                selectedFiles.textContent = '';
                return;
            }

            selectedFiles.textContent = files.length === 1
                ? 'Attached: ' + files[0].name
                : files.length + ' files selected: ' +
                    files.map(file => file.name).join(', ');

            selectedFiles.style.display = 'block';
        });
    }

    if (chatForm && chatMessage) {
        chatForm.addEventListener('submit', function (event) {
            const message = chatMessage.value.trim();
            const hasFiles = fileInput && fileInput.files.length > 0;

            if (!message && !hasFiles) {
                event.preventDefault();
                chatMessage.focus();
            }
        });
    }
});
</script>
