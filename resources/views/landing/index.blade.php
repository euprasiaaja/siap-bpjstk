@extends('layouts.public')

@section('title', 'Beranda — Portal Informasi & Layanan')

@section('content')
    @include('landing.sections.hero')
    @include('landing.sections.pintasan')
    @include('landing.sections.statistik')
    @include('landing.sections.program')
    @include('landing.sections.cara')
    @include('landing.sections.jam-kerja')
    @include('landing.sections.pengumuman')
    @include('landing.sections.fasilitas')
    @include('landing.sections.lokasi')
    @include('landing.sections.faq')
    @include('landing.sections.cta')
@endsection
