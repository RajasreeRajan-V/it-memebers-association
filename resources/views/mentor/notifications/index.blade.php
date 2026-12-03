@extends('layouts.app')

@section('content')
    @include('shared.notifications.index', [
        'indexRoute'   => 'mentor.notifications.index',
        'readAllRoute' => 'mentor.notifications.readAll',
        'openRoute'    => 'mentor.notifications.open',
        'readRoute'    => 'mentor.notifications.read',
    ])
@endsection
