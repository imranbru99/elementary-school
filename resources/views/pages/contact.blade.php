@extends('layouts.app')
@section('title', 'Contact Maplewick')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (614) 555-4102, WhatsApp, or send a note — Columbus, OH crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (614) 555-4102</p>
                <p><strong>Email:</strong> hello@maplewickelementary.example</p>
                <p><strong>Address:</strong> 450 North High Street, Columbus, OH 43215</p>
                <p><strong>Hours:</strong> Mon-Fri 7:45am-3:30pm · Wed late start 9am · Office until 4:30pm</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
