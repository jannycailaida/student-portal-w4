<h1>Courses</h1>

<a href="{{ route('courses.index') }}">All Courses</a>

@isset($search)
    @if($search !== '')
        <p>Results for "{{ $search }}"</p>
    @endif
@endisset

<ul>
@foreach ($courses as $course)
    <li><a href="{{ route('courses.show', $course['code']) }}">{{ $course['code'] }}</a> — {{ $course['title'] }}</li>
@endforeach
</ul>