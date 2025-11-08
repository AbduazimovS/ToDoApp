@extends('layouts')

@section('title','index sahifasi')

@section('content')
    @include('includes.header')
    @include('includes.sidebar')
    <main id="main" class="main">
        <div class="text-danger text-center">
            <h1>Список задач</h1>
            @if(session('success'))
                <p style="color: green;">{{ session('success') }}</p>
            @endif
            <form action="{{route('tasks.store')}}" method="POST">
                @csrf
{{--                <input type="text" name="title">--}}
{{--                <button type="submit">добавить</button>--}}
                <div class="input-group mb-3">
                    <input type="text"  name="title" class="form-control" placeholder="Введите задача" aria-label="Recipient's username" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit">добавить</button>
                    </div>
                </div>
            </form>
            <br>
            @if($tasks->isEmpty())
                <h1>Список пуст</h1>
            @else
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Задача</th>
                        <th>Статус</th>
                        <th></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($tasks as $task)
                        <tr>
                            <td> {{$task->id}} </td>
                            <td> {{$task->title}} </td>
                            <td>
                                <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-secondary">
                                        {{$task->is_completed ? '✅ Выполненно' : '❌ Не выполненно'}}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{route('tasks.edit',$task->id)}}" method="GET">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary">Изменить</button>
                                </form>
                            </td>
                            <td>
                                <form action="{{route('tasks.destroy',$task->id)}}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-outline-secondary">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </main>

    @include('includes.footer')
@endsection
