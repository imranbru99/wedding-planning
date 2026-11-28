@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vowspan offers full-service planning, month-of coordination, elopement support, vendor sourcing, and day-of timeline management across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['full-service-planning','Full-Service Planning','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80'],
                ['month-of-coordination','Month-Of Coordination','https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80'],
                ['day-of-management','Day-Of Management','https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1600&q=80'],
                ['elopement-planning','Elopement Planning','https://images.unsplash.com/photo-1511285560929-80b456fd6d76?auto=format&fit=crop&w=1600&q=80'],
                ['vendor-sourcing','Vendor Sourcing','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
                ['design-styling','Design + Styling','https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
