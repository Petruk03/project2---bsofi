<x-app-layout>
    <div class="container py-5">
        <h1>{{ $project->name }}</h1>
        <p><strong>Category:</strong> {{ $project->category }}</p>
        <p><strong>Client:</strong> {{ $project->client ?? 'N/A' }}</p>
        <p><strong>Description:</strong> {{ $project->description ?? 'No description' }}</p>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Back to Projects</a>
    </div>
</x-app-layout>
