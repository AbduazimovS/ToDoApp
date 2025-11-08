@extends('layouts')

@section('title', 'edit sahifasi')

@section('content')
    <form action="{{route('tasks.update',$task->id)}}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" value="{{$task->title}}" name="title" >
        <button type="submit">Сохранить</button>
    </form>
@endsection
