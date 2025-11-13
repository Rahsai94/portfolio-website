@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-4">Contact Us</h1>
    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif
    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block mb-2">Name</label>
            <input type="text" name="name" id="name" required class="w-full bg-gray-800 p-2 rounded-lg">
        </div>
        <div>
            <label for="email" class="block mb-2">Email</label>
            <input type="email" name="email" id="email" required class="w-full bg-gray-800 p-2 rounded-lg">
        </div>
        <div>
            <label for="message" class="block mb-2">Message</label>
            <textarea name="message" id="message" required class="w-full bg-gray-800 p-2 rounded-lg"></textarea>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Send Message
        </button>
    </form>
@endsection
