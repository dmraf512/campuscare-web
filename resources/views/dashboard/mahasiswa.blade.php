@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')
@section('content')
@include('dashboard.base-content', ['roleLabel' => 'Mahasiswa'])
@endsection
