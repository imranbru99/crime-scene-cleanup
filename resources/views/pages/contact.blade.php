@extends('layouts.app')

@section('title', 'Contact Ashcroft Scene Recovery')
@section('meta_description', 'Contact Ashcroft Scene Recovery for emergency crime scene cleanup dispatch across Phoenix and Scottsdale.')

@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Dispatch & intake</h2>
            <p class="lede">Tell us about the situation. We’ll confirm discreet arrival, PPE requirements, and a written remediation scope for Phoenix metro properties.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (602) 555-0147</p>
                <p><strong>Email:</strong> hello@ashcroftscene.com</p>
                <p><strong>Service area:</strong> Phoenix, Scottsdale, Tempe, Mesa & Valley cities</p>
                <p><strong>WhatsApp:</strong> <a href="https://wa.me/16025550147" target="_blank" rel="noopener">Chat now</a></p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack panel" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')<small>{{ $message }}</small>@enderror
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label for="subject">Subject</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}" placeholder="Crime scene / trauma / vehicle">
                </div>
                <div>
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send request</button>
            </form>
        </div>
    </div>
</section>
@endsection
