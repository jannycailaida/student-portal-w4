@props(['code', 'title', 'units' => null])

<div class="course-card">
    <h3><a href="{{ route('courses.show', $code) }}">{{ $code }}</a></h3>
    <p>{{ $title }}</p>
    @if($units)
        <small>{{ $units }} units</small>
    @endif
</div>