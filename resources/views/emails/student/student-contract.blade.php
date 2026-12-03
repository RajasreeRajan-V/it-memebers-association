<p>Hi {{ $student->name }},</p>

<p>Congratulations! Your application for <strong>{{ $project->title }}</strong> has been accepted.</p>

<p>Please find the contract attached. Review it, sign it and send it back.</p>

@if ($note)
    <p><strong>Message from the employer:</strong><br>{{ $note }}</p>
@endif

<p>Thanks,<br>{{ config('app.name') }}</p>