@extends('layouts.app')

@section('content')
<div class="container py-5 animate__animated animate__fadeIn">
    <h2 class="text-primary mb-4 text-center">Contact Us</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form class="bg-light p-4 rounded shadow">
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" id="name" class="form-control" placeholder="Enter your name">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Your Email</label>
                    <input type="email" id="email" class="form-control" placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Your Message</label>
                    <textarea id="message" rows="5" class="form-control" placeholder="Write your message"></textarea>
                </div>
                <button type="submit" class="btn btn-primary px-4">Send Message</button>
            </form>
        </div>
    </div>
</div>
@endsection
