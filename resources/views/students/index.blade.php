@extends('layout')
@section('title', 'Студенты')
@section('content')
<header>
  <h1>Каталог студентов</h1>
  <a class="btn" href="{{ route('students.create') }}">Добавить студента</a>
</header>
@if (session('success'))<div class="flash" role="status">{{ session('success') }}</div>@endif
<div class="card">
@if ($students->isEmpty())
  <p class="empty">Студентов пока нет. Добавьте первого.</p>
@else
  <table>
    <thead><tr><th>№</th><th>ФИО</th><th>Группа</th><th>Email</th></tr></thead>
    <tbody>
    @foreach ($students as $student)
      <tr><td>{{ $loop->iteration }}</td><td>{{ $student->full_name }}</td><td>{{ $student->group_name }}</td><td>{{ $student->email }}</td></tr>
    @endforeach
    </tbody>
  </table>
@endif
</div>
@endsection
