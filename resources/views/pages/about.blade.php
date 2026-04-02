@extends('layouts.public')

@section('title', ($pageData['hero']['title'] ?? 'About The Fellowship') . ' - AU Media Fellowship')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
    @include('partials.cms-page-shell', ['pageData' => $pageData, 'link' => $link])
@endsection
