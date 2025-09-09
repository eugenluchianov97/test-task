@extends('layout')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Теги</li>

        </ol>
    </nav>



    <a href="{{route('tag.create')}}" class="btn btn-outline-primary">Создать тег</a>
    <table class="table">
        <thead>
        <tr>
            <th scope="col">Название</th>
            <th scope="col">Слаг</th>
            <th scope="col">
            </th>
        </tr>
        </thead>
        <tbody>
        @if($tags->count() > 0)
            @foreach($tags as $tag)
                <tr>
                    <td>{{$tag['name']}}</td>
                    <td>{{$tag['slug']}}</td>
                    <td>
                        <form action="{{route('tag.destroy', ['tag'=> $tag])}}" method="POST">
                            @csrf
                            @method('DELETE')

                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exampleModal{{$tag['id']}}">
                                Удалить
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal{{$tag['id']}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <div class="modal-body">
                                            Удалить тег <b>"{{$tag['name']}}"</b>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                            <button type="submit" class="btn btn-danger">Удалить</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </td>
                </tr>
            @endforeach


        @else
            <tr >
                <td colspan="3">Нет записей</td>
            </tr>

        @endif

        </tbody>
    </table>
    {{ $tags->links() }}
@endsection
