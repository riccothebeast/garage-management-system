@extends('layouts.app')

@section('title', $customer->name)
@section('page-title', $customer->name)

@section('content')
    <h1>{{ $customer->name }}</h1>
    <p>Customer profile and related data.</p>
@endsection