@extends('layouts.public')
@php($robots = 'noindex, nofollow')

@section('content')
    <x-sections.legal-template page="impressum" :heading="__('legal.impressum')" />
@endsection
