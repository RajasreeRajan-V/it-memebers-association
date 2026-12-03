@extends('investment.layout')

@section('title', 'Notifications')

@section('content')
    @include('shared.notifications.index', [
        'indexRoute'   => 'investor.notifications.index',
        'readAllRoute' => 'investor.notifications.readAll',
        'openRoute'    => 'investor.notifications.open',
        'readRoute'    => 'investor.notifications.read',
    ])
@endsection
