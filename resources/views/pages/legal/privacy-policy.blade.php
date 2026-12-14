@extends('layouts.public')
@php($robots = 'noindex, nofollow')

@section('content')
    <x-sections.legal-template page="privacy" :heading="__('legal.privacy')" />
@endsection
