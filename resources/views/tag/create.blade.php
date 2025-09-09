@extends('layout')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{route('tag.index')}}">Теги</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Создать тег</li>
        </ol>
    </nav>

    <form action="{{route('tag.store')}}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Название</label>
            <input name="name" type="text" class="form-control @if($errors->has('name')) is-invalid @endif" id="name" >
            @if($errors->has('name'))
                <div class="error text-danger">{{ $errors->first('name') }}</div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Создать</button>
    </form>
@endsection
