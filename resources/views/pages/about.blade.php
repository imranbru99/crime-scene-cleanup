@extends('layouts.app')

@section('title', 'About Ashcroft Scene Recovery')
@section('meta_description', 'Ashcroft Scene Recovery is a Phoenix-area SME focused on discreet crime scene cleanup and trauma remediation with OSHA-aligned protocols.')

@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Built for hard moments</h2>
            <p class="lede">Ashcroft Scene Recovery is a Phoenix and Scottsdale SME focused on crime scene cleanup, trauma remediation, and blood & fluid recovery. We grew out of technicians who refused cosmetic wipe-downs over unresolved contamination — and that discipline still defines every job packet.</p>
            <p class="lede">Families, property managers, insurers, and facilities teams trust us for discreet arrival, documented disposal, and spaces returned to safe occupancy standards.</p>
            <a class="btn btn-dark" href="{{ route('contact') }}">Talk to dispatch</a>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=1400&q=80" alt="Ashcroft Scene Recovery disinfection supplies" style="width:100%;height:360px;object-fit:cover;">
        </div>
    </div>
</section>
@endsection
