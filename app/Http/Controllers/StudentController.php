<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.index', [
            'students' => Student::orderBy('full_name')->get(),
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'group_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
        ], [
            'full_name.required' => 'Укажите ФИО студента.',
            'group_name.required' => 'Укажите группу.',
            'group_name.max' => 'Название группы не длиннее 100 символов.',
            'email.required' => 'Укажите электронную почту.',
            'email.email' => 'Почта указана неверно.',
            'email.unique' => 'Студент с такой почтой уже есть.',
        ]);

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Студент добавлен');
    }
}
