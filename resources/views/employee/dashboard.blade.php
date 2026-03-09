@extends('layouts.app')

@section('content')
    <h1>Employee Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
@endsection
