@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-4">{{ $project->title }}</h1>
    <p class="text-gray-400 mb-4">{{ $project->description }}</p>
    @if($project->image)
        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="rounded-lg">
    @endif
@endsection
