<h1>Courses</h1>

@isset($search)
    @if($search !== '')
        <p>Results for "{{ $search }}"</p>
    @endif
@endisset

<ul>
@foreach ($courses as $course)
    <li>{{ $course['code'] }} — {{ $course['title'] }}</li>
@endforeach
</ul>