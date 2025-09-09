@extends('layout')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{route('order.index')}}">Заказы</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Создать заказ</li>
        </ol>
    </nav>

    <form action="{{route('order.store')}}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Order number</label>
            <input name="order_number" value="{{old('order_number')}}" type="text" class="form-control @if($errors->has('order_number')) is-invalid @endif">
            @if($errors->has('order_number'))
                <div class="error text-danger">{{ $errors->first('order_number') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Total amount</label>
            <input name="total_amount" value="{{old('total_amount')}}" type="text" class="form-control @if($errors->has('total_amount')) is-invalid @endif">
            @if($errors->has('total_amount'))
                <div class="error text-danger">{{ $errors->first('total_amount') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="tags_ids" class="form-label">Теги</label>
            <select name="tags_ids[]" class="form-select" multiple aria-label="multiple select example">
                <option disabled>-</option>
                @foreach($tags as $tag)
                    <option  @if(in_array($tag['id'], old('tags_ids', []))) selected @endif value="{{$tag['id']}}">{{$tag['name']}}</option>
                @endforeach

            </select>
        </div>

        <button type="submit" class="btn btn-primary">Создать</button>
    </form>
@endsection
