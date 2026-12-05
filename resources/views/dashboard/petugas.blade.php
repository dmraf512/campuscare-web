@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
@include('dashboard.base-content', ['roleLabel' => 'Petugas'])
@endsection
