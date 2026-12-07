<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Job Alert — {{ $job->title }}</title>
</head>
<body style="margin:0; padding:0; background-color:#eff6ff; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#eff6ff; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background-color:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #dbeafe; box-shadow:0 8px 24px rgba(37, 99, 235, 0.08);">
                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%); padding:28px 32px; text-align:left;">
                            <div style="font-size:11px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:#bfdbfe; margin-bottom:6px;">
                                Tech Leaders Network &middot; Job Alert
                            </div>
                            <h1 style="margin:0; font-size:22px; line-height:1.3; font-weight:700; color:#ffffff;">
                                New Opportunity Posted
                            </h1>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px; font-size:15px; line-height:1.6; color:#475569;">
                                Hello,
                            </p>
                            <p style="margin:0 0 20px; font-size:15px; line-height:1.6; color:#475569;">
                                A new job matching your interests was just posted on <strong style="color:#0f172a;">Tech Leaders Network</strong>:
                            </p>

                            {{-- Job Highlight Card --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #2563eb; border-radius:10px; margin-bottom:26px;">
                                <tr>
                                    <td style="padding:18px 20px;">
                                        <div style="font-size:18px; font-weight:700; color:#0f172a; margin-bottom:6px;">
                                            {{ $job->title }}
                                        </div>
                                        @php
                                            $company = $job->employer?->displayCompanyName('Hiring Company') ?? ($job->company_name ?? null);
                                            $location = collect([$job->city ?? null, $job->state ?? null, $job->country ?? null])->filter()->implode(', ');
                                        @endphp
                                        @if ($company || $location)
                                            <div style="font-size:13px; color:#64748b; line-height:1.5;">
                                                @if ($company)
                                                    <span>{{ $company }}</span>
                                                @endif
                                                @if ($company && $location)
                                                    <span> &middot; </span>
                                                @endif
                                                @if ($location)
                                                    <span>{{ $location }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            {{-- CTA Button --}}
                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 24px;">
                                <tr>
                                    <td align="center" style="border-radius:10px; background-color:#2563eb;">
                                        <a href="{{ route('employee.jobs.index', ['open_job' => $job->id]) }}"
                                           style="display:inline-block; padding:13px 28px; font-size:14px; font-weight:700; color:#ffffff; text-decoration:none; border-radius:10px;">
                                            View Job Details
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0; font-size:13px; line-height:1.6; color:#64748b;">
                                Log in to your Employee Portal to review the full description and apply.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#f8fafc; border-top:1px solid #e2e8f0; padding:18px 32px; text-align:center; font-size:12px; color:#94a3b8;">
                            &copy; {{ date('Y') }} Tech Leaders Network. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
