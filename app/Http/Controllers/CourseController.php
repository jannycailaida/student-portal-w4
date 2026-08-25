<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q', '');

        $courses = [
            ['code' => 'WEBDEV3', 'title' => 'Web Framework Laravel Development', 'units' => 5],
            ['code' => 'DBMS2',   'title' => 'Advanced Database Systems',           'units' => 3],
            ['code' => 'SE1',     'title' => 'Software Engineering 1',              'units' => 3],
        ];

        if ($search !== '') {
            $courses = array_filter($courses, function ($course) use ($search) {
                return stripos($course['title'], $search) !== false
                    || stripos($course['code'], $search) !== false;
            });
        }

        return view('courses.index', compact('courses', 'search'));
    }

    public function show(string $code)
    {
        $courses = [
            'WEBDEV3' => 'Web Framework Laravel Development',
            'WEBDEV2' => 'Server-Side Scripting',
        ];

        abort_unless(isset($courses[$code]), 404);

        return view('courses.show', [
            'code'  => $code,
            'title' => $courses[$code],
        ]);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        return 'store() — coming in Week 8';
    }

    public function edit(string $code)
    {
        return 'edit() — coming in Week 8';
    }

    public function update(Request $request, string $code)
    {
        return 'update() — coming in Week 8';
    }

    public function destroy(string $code)
    {
        return 'destroy() — coming in Week 8';
    }
}