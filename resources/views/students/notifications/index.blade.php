@extends('layouts.app')

@section('content')
    @include('shared.notifications.index', [
        'indexRoute'   => 'student.notifications.index',
        'readAllRoute' => 'student.notifications.readAll',
        'openRoute'    => 'student.notifications.open',
        'readRoute'    => 'student.notifications.read',
    ])
@endsection
