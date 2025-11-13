@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-4">Projects</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($projects as $project)
            <div class="bg-gray-800 rounded-lg p-4">
                <h2 class="text-xl font-bold mb-2">
                    <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                </h2>
                <p class="text-gray-400">{{ $project->description }}</p>
            </div>
        @endforeach
    </div>
@endsection
