@extends('layouts.app')

@section('title', 'Crime Scene Cleanup Services')
@section('meta_description', 'Crime scene cleanup, homicide & trauma remediation, unattended death, blood & fluid recovery, vehicle scenes, and forensic residue cleanup by Ashcroft Scene Recovery.')

@section('content')
<section class="section">
    <div class="wrap">
        <h2>All services</h2>
        <p class="lede">Ashcroft remediates crime scenes, trauma environments, unattended death, and related biohazard exposure across Phoenix and Scottsdale.</p>
        <div class="grid-3">
            @foreach([
                ['crime-scene-cleanup','Crime Scene Cleanup','https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?auto=format&fit=crop&w=1200&q=80'],
                ['homicide-trauma-remediation','Homicide & Trauma Remediation','https://images.unsplash.com/photo-1583947215259-38e31be8741a?auto=format&fit=crop&w=1200&q=80'],
                ['suicide-unattended-death','Suicide & Unattended Death','https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1200&q=80'],
                ['blood-fluid-remediation','Blood & Fluid Remediation','https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1200&q=80'],
                ['vehicle-crime-scene','Vehicle Crime Scene Cleanup','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80'],
                ['forensic-residue-cleanup','Forensic Residue Cleanup','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>View scope & process →</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
