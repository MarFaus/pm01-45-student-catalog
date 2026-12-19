@extends('layout')
@section('title', 'Новый студент')
@section('content')
<header><h1>Новый студент</h1></header>
<form class="card" method="POST" action="{{ route('students.store') }}" novalidate>
  @csrf
  @foreach (['full_name' => 'ФИО', 'group_name' => 'Группа', 'email' => 'Электронная почта'] as $field => $label)
    <label for="{{ $field }}">{{ $label }}</label>
    <input id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ old($field) }}" @error($field) aria-invalid="true" @enderror>
    @error($field)<div class="error">{{ $message }}</div>@enderror
  @endforeach
  <div class="actions">
    <button class="btn" type="submit">Сохранить</button>
    <a class="btn ghost" href="{{ route('students.index') }}">Назад к списку</a>
  </div>
</form>
@endsection
