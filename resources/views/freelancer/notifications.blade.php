@extends('layouts.app')

@section('content')
    @include('shared.notifications.index', [
        'indexRoute'   => 'freelancer.notifications.index',
        'readAllRoute' => 'freelancer.notifications.readAll',
        'openRoute'    => 'freelancer.notifications.open',
        'readRoute'    => 'freelancer.notifications.read',
    ])
@endsection
