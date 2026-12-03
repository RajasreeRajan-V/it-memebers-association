@extends('layouts.app')

@section('content')
    @include('shared.notifications.index', [
        'indexRoute'   => 'employee.notifications.index',
        'readAllRoute' => 'employee.notifications.read-all',
        'openRoute'    => 'employee.notifications.open',
        'readRoute'    => 'employee.notifications.read',
    ])
@endsection
