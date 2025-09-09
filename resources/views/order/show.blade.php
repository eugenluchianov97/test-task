@extends('layout')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{route('order.index')}}">Заказы</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{$order['order_number']}}</li>
        </ol>
    </nav>

    <table class="table">
        <tbody>
        <tr>
            <td>Order Number</td>
            <td>{{$order['order_number']}}</td>
        </tr>

        <tr>
            <td>Status</td>
            <td>{{$order['status']}}</td>
        </tr>

        <tr>
            <td>Total amount</td>
            <td>{{$order['total_amount']}}</td>
        </tr>

        <tr>
            <td>Tags</td>
            <td>
                @if(count($order['tags']) > 0)
                    @foreach($order['tags'] as $tag)
                        <div>{{$tag['name']}}</div>
                    @endforeach
                @else
                    -
                @endif
            </td>
        </tr>

        <tr>
            <td>Created at</td>
            <td>{{$order['created_at']}}</td>
        </tr>

        <tr>
            <td>Updated at</td>
            <td>{{$order['updated_at']}}</td>
        </tr>

        </tbody>
    </table>
@endsection
