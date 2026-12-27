<article class="tmj-project-card">
    <a class="tmj-project-media" href="{{ route('tsyf.proyecto', $project) }}" aria-label="Ver proyecto {{ $project->name }}">
        @if($project->cover_url !== '' && !str_contains($project->cover_url, 'dummyimage.com'))
            <img src="{{ $project->cover_url }}" alt="{{ $project->name }}" loading="lazy" decoding="async" width="800" height="600">
        @else
            <span class="tmj-project-placeholder" aria-hidden="true">TMJ<br><small>PROYECTOS</small></span>
        @endif
        <span class="tmj-project-status">{{ $project->status }}</span>
        <span class="tmj-project-arrow" aria-hidden="true">↗</span>
    </a>
    <div class="tmj-project-content">
        <p>{{ $project->type }} @if($project->municipality) · {{ $project->municipality }} @endif</p>
        <h3><a href="{{ route('tsyf.proyecto', $project) }}">{{ $project->name }}</a></h3>
        @if($project->year)<span>{{ $project->year }}</span>@endif
    </div>
</article>
