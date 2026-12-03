<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color:#172033; line-height:1.6;">
    <h2>Hello {{ $freelancer->user?->name ?? ($freelancer->name ?? 'there') }},</h2>

    <p>
        Congratulations! Your proposal for
        <strong>{{ $project->title }}</strong> has been accepted.
    </p>

    <p>
        Please find the contract attached to this email. Review it carefully,
        sign it, and send it back to us.
    </p>

    @if (!empty($comment))
        <p><strong>Message / Comment from the employer:</strong><br>{{ $comment }}</p>
    @endif

    <p>Regards,<br>{{ config('app.name') }}</p>
</body>
</html>
