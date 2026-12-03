<x-mail::message>
# {{ $job->title }}

A new job was just posted.

<x-mail::button :url="route('employee.jobs.index', ['open_job' => $job->id])">
View Job
</x-mail::button>
</x-mail::message>