<x-layout title="Courses — Student Portal">
    <h1>Courses</h1>

    <a href="{{ route('courses.index') }}">All Courses</a>

    <x-alert type="success" message="Courses loaded successfully!" />

    @isset($search)
        @if($search !== '')
            <p>Results for "{{ $search }}"</p>
        @endif
    @endisset

    @forelse ($courses as $course)
        <x-course-card :code="$course['code']" :title="$course['title']" :units="$course['units']" />
    @empty
        <p>No courses available.</p>
    @endforelse
</x-layout>