<h1>Courses</h1>
<ul>
@foreach ($courses as $course)
    <li>{{ $course['code'] }} — {{ $course['title'] }}</li>
@endforeach
</ul>