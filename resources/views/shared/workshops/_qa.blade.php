{{-- Workshop Q&A. $mode = 'mentor' or 'participant'. Participant pages also need $routePrefix. --}}

@php
    $isMentor = ($mode ?? 'participant') === 'mentor';

    $questions = $workshop->questions()
        ->with('member')
        ->when(! $isMentor, fn ($q) => $q->where('is_hidden', false))
        ->latest()
        ->get();
@endphp

<style>
    /* Workshop Q&A - independent styling for mentor and participant pages */
    .wsx-qa-card {
        border: 1px solid #d8e6fb !important;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(43, 91, 158, .045);
    }

    .wsx-qa-card .wsx-qa-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 18px;
        color: #1d2c45;
        font-size: 17px;
        font-weight: 750;
    }

    .wsx-qa-card .wsx-qa-count {
        display: inline-flex;
        min-width: 29px;
        height: 29px;
        align-items: center;
        justify-content: center;
        padding: 0 8px;
        border: 1px solid #dce8ff;
        border-radius: 999px;
        background: #eff5ff;
        color: #3376f2;
        font-size: 12px;
        font-weight: 750;
    }

    .wsx-qa-card .wsx-ask-form {
        margin: 0 0 18px;
        padding: 16px;
        border: 1px solid #dce8fa;
        border-radius: 13px;
        background: #f8faff;
    }

    .wsx-qa-card .wsx-qa-list {
        display: grid;
        gap: 14px;
    }

    .wsx-qa-card .wsx-question-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        min-width: 0;
        padding: 17px;
        border: 1px solid #dce8fa;
        border-radius: 14px;
        background: #fff;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .wsx-qa-card .wsx-question-item:hover {
        border-color: #bfd4fa;
        box-shadow: 0 4px 14px rgba(51, 118, 242, .055);
    }

    .wsx-qa-card .wsx-avatar {
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        border: 1px solid #d9e7ff;
        background: #eff5ff;
        color: #3376f2;
    }

    .wsx-qa-card .wsx-q-body {
        flex: 1;
        min-width: 0;
    }

    .wsx-qa-card .wsx-q-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .wsx-qa-card .wsx-qa-person {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px 10px;
        min-width: 0;
    }

    .wsx-qa-card .wsx-q-name {
        color: #26364e;
        font-size: 14px;
        font-weight: 750;
    }

    .wsx-qa-card .wsx-q-time {
        margin: 0;
        color: #8996a9;
        font-size: 12px;
    }

    .wsx-qa-card .wsx-qa-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 7px;
    }

    .wsx-qa-card .wsx-question-text {
        margin: 0;
        padding: 12px 14px;
        border: 1px solid #e5edfa;
        border-radius: 10px;
        background: #f8faff;
        color: #43536b;
        font-size: 13px;
        line-height: 1.65;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .wsx-qa-card .wsx-answer {
        margin-top: 12px;
        padding: 13px 15px;
        border: 1px solid #dce8ff;
        border-left: 3px solid #6b98f5;
        border-radius: 10px;
        background: #f2f6ff;
        color: #465875;
    }

    .wsx-qa-card .wsx-answer-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 5px;
    }

    .wsx-qa-card .wsx-answer small {
        display: block;
        margin: 0;
        color: #3376f2;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .065em;
        text-transform: uppercase;
    }

    .wsx-qa-card .wsx-qa-edit {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border: 1px solid #d8e6fb;
        border-radius: 7px;
        background: #fff;
        color: #3376f2;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .wsx-qa-card .wsx-qa-edit:hover {
        border-color: #a9c6f8;
        background: #eaf2ff;
    }

    .wsx-qa-card .wsx-answer .wsx-text {
        color: #40516b;
        font-size: 13px;
        line-height: 1.65;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .wsx-qa-card .wsx-waiting {
        margin-top: 10px;
        color: #8996a9;
        font-size: 12px;
    }

    .wsx-qa-card .wsx-answer-form {
        margin-top: 14px;
        padding: 14px;
        border: 1px solid #dce8fa;
        border-radius: 12px;
        background: #f8faff;
    }

    .wsx-qa-card .wsx-answer-form label,
    .wsx-qa-card .wsx-ask-form label {
        display: block;
        margin-bottom: 7px;
        color: #42516a;
        font-size: 12px;
        font-weight: 750;
    }

    .wsx-qa-card textarea {
        display: block;
        width: 100%;
        min-height: 92px;
        padding: 12px 13px;
        border: 1px solid #d6e4f8 !important;
        border-radius: 10px !important;
        outline: none;
        background: #f1f6ff !important;
        color: #26364d !important;
        font-family: inherit;
        font-size: 13px !important;
        line-height: 1.55;
        resize: vertical;
        box-shadow: inset 0 1px 2px rgba(29, 58, 104, .025);
        transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
    }

    .wsx-qa-card textarea::placeholder { color: #96a6bd; }

    .wsx-qa-card textarea:focus {
        border-color: #79a5f5 !important;
        background: #fff !important;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .12) !important;
    }

    .wsx-qa-card .wsx-qa-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
    }

    .wsx-qa-card .wsx-answer-form[hidden] {
        display: none !important;
    }

    .wsx-qa-card .wsx-qa-cancel {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        padding: 9px 15px;
        border: 1px solid #dce6f5;
        border-radius: 9px;
        background: #fff;
        color: #52627a;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .wsx-qa-card .wsx-qa-cancel:hover {
        background: #f3f7ff;
        border-color: #bfd2f3;
    }

    .wsx-qa-card .wsx-qa-primary {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        padding: 9px 17px;
        border: 1px solid #3376f2;
        border-radius: 9px;
        background: #3376f2;
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.2;
        cursor: pointer;
        transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .wsx-qa-card .wsx-qa-primary:hover {
        border-color: #245fd4;
        background: #245fd4;
        box-shadow: 0 4px 10px rgba(51, 118, 242, .18);
        transform: translateY(-1px);
    }

    .wsx-qa-card .wsx-qa-primary:focus-visible {
        outline: 3px solid #cfe0ff;
        outline-offset: 2px;
    }

    .wsx-qa-card .wsx-qa-hide {
        min-height: 32px;
        padding: 6px 12px;
        border: 1px solid #dce6f5;
        border-radius: 9px;
        background: #fff;
        color: #52627a;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .wsx-qa-card .wsx-qa-hide:hover {
        border-color: #bcd1f7;
        background: #f3f7ff;
        color: #3376f2;
    }

    .wsx-qa-card .wsx-qa-empty {
        padding: 17px;
        border: 1px dashed #cfdef3;
        border-radius: 12px;
        background: #f8faff;
        color: #8290a5;
        font-size: 13px;
        text-align: center;
    }

    @media (max-width: 600px) {
        .wsx-qa-card .wsx-question-item {
            gap: 10px;
            padding: 13px;
        }

        .wsx-qa-card .wsx-avatar {
            flex-basis: 34px;
            width: 34px;
            height: 34px;
        }

        .wsx-qa-card .wsx-q-top {
            align-items: flex-start;
            flex-direction: column;
        }

        .wsx-qa-card .wsx-qa-controls {
            justify-content: flex-start;
        }

        .wsx-qa-card .wsx-answer-form { padding: 11px; }
        .wsx-qa-card .wsx-qa-primary { width: 100%; }
        .wsx-qa-card .wsx-qa-form-actions { justify-content: stretch; }
    }
</style>

<section class="wsx-card wsx-qa-card">
    <h3 class="wsx-qa-heading">
        Questions &amp; Answers
        <span class="wsx-qa-count">{{ $questions->count() }}</span>
    </h3>

    @if(! $isMentor)
        <form method="POST"
              action="{{ route($routePrefix.'.questions.store', $workshop) }}"
              class="wsx-ask-form">
            @csrf

            <div class="wsx-field">
                <label for="workshopQuestion">Ask the mentor a question</label>
                <textarea id="workshopQuestion"
                          name="question"
                          maxlength="1000"
                          required
                          placeholder="Type your question here..."></textarea>
            </div>

            <div class="wsx-qa-form-actions">
                <button type="submit" class="wsx-qa-primary">Send question</button>
            </div>
        </form>
    @endif

    <div class="wsx-qa-list">
        @forelse($questions as $q)
            <article class="wsx-question-item">
                <div class="wsx-avatar">
                    {{ strtoupper(substr($q->member->name ?? 'P', 0, 1)) }}
                </div>

                <div class="wsx-q-body">
                    <div class="wsx-q-top">
                        <div class="wsx-qa-person">
                            <span class="wsx-q-name">{{ $q->member->name ?? 'Participant' }}</span>
                            <span class="wsx-q-time">{{ $q->created_at->diffForHumans() }}</span>
                        </div>

                        @if($isMentor)
                            <div class="wsx-qa-controls">
                                @if($q->is_hidden)
                                    <span class="wsx-badge gray">Hidden</span>
                                @endif

                                <span class="wsx-badge {{ $q->answer ? 'ok' : 'warn' }}">
                                    {{ $q->answer ? 'Answered' : 'Pending' }}
                                </span>

                                <form method="POST"
                                      action="{{ route('mentor.workshops.questions.toggle', [$workshop, $q]) }}">
                                    @csrf
                                    <button type="submit" class="wsx-qa-hide">
                                        {{ $q->is_hidden ? 'Show' : 'Hide' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <div class="wsx-question-text">{{ $q->question }}</div>

                    @if($q->answer)
                        <div class="wsx-answer">
                            <div class="wsx-answer-heading">
                                <small>Mentor's answer</small>
                                @if($isMentor)
                                    <button type="button"
                                            class="wsx-qa-edit"
                                            data-qa-edit="{{ $q->id }}"
                                            aria-controls="answer-form-{{ $q->id }}"
                                            aria-expanded="false"
                                            title="Edit mentor answer">
                                        <span aria-hidden="true">✎</span>
                                        <span>Edit</span>
                                    </button>
                                @endif
                            </div>
                            <div class="wsx-text">{{ $q->answer }}</div>
                        </div>
                    @elseif(! $isMentor)
                        <div class="wsx-waiting">Waiting for the mentor's answer.</div>
                    @endif

                    @if($isMentor)
                        @if(! $q->answer)
                            <button type="button"
                                    class="wsx-qa-primary wsx-qa-open-answer"
                                    data-qa-edit="{{ $q->id }}"
                                    aria-controls="answer-form-{{ $q->id }}"
                                    aria-expanded="false">
                                Write an answer
                            </button>
                        @endif

                        <form id="answer-form-{{ $q->id }}"
                              method="POST"
                              action="{{ route('mentor.workshops.questions.answer', [$workshop, $q]) }}"
                              class="wsx-answer-form"
                              hidden>
                            @csrf

                            <div class="wsx-field">
                                <label for="answer-{{ $q->id }}">
                                    {{ $q->answer ? 'Edit your answer' : 'Write an answer' }}
                                </label>
                                <textarea id="answer-{{ $q->id }}"
                                          name="answer"
                                          required
                                          placeholder="Write your answer here...">{{ $q->answer }}</textarea>
                            </div>

                            <div class="wsx-qa-form-actions">
                                <button type="submit" class="wsx-qa-primary">
                                    {{ $q->answer ? 'Update answer' : 'Post answer' }}
                                </button>
                                <button type="button"
                                        class="wsx-qa-cancel"
                                        data-qa-cancel="{{ $q->id }}">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="wsx-qa-empty">No questions yet.</div>
        @endforelse
    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.wsx-qa-card').forEach(function (card) {
        card.addEventListener('click', function (event) {
            const editButton = event.target.closest('[data-qa-edit]');
            const cancelButton = event.target.closest('[data-qa-cancel]');

            if (editButton && card.contains(editButton)) {
                const questionId = editButton.getAttribute('data-qa-edit');
                const form = card.querySelector('#answer-form-' + questionId);

                if (!form) return;

                const willOpen = form.hidden;
                form.hidden = !willOpen;

                card.querySelectorAll('[data-qa-edit="' + questionId + '"]').forEach(function (button) {
                    button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });

                if (willOpen) {
                    const textarea = form.querySelector('textarea');
                    if (textarea) {
                        textarea.focus();
                        textarea.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                }

                return;
            }

            if (cancelButton && card.contains(cancelButton)) {
                const questionId = cancelButton.getAttribute('data-qa-cancel');
                const form = card.querySelector('#answer-form-' + questionId);

                if (!form) return;

                form.hidden = true;
                card.querySelectorAll('[data-qa-edit="' + questionId + '"]').forEach(function (button) {
                    button.setAttribute('aria-expanded', 'false');
                });
            }
        });
    });
});
</script>
