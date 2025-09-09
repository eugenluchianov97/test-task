@extends('layout')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Заказы</li>

        </ol>
    </nav>



    <a href="{{route('order.create')}}" class="btn btn-outline-primary">Создать ордер</a>

    <form>
        <div class="my-3 row">
             <div class="col-6">
                 <label for="tags_ids" class="form-label">Фильтр по статусу</label>
                 <select  name="status" class="form-select" aria-label="multiple select example">
                     <option value="">-</option>
                     <option @if(request()->input('status') === 'pending') selected @endif value="pending">Pending</option>
                     <option @if(request()->input('status') === 'shipped') selected @endif value="shipped">Shipped</option>
                     <option @if(request()->input('status') === 'delivered') selected @endif value="delivered">Delivered</option>
                     <option @if(request()->input('status') === 'canceled') selected @endif value="canceled">Canceled</option>
                 </select>
             </div>
            <div class="col-6">
                <div class="">
                    <label for="tags_ids" class="form-label">Фильтр по тегам</label>
                    <select name="tags_ids[]" multiple class="form-select" aria-label="multiple select example">
                        <option disabled>-</option>
                        @foreach($tags as $tag)
                            <option @if(request()->input('tags_ids') !== null && in_array($tag['id'], request()->input('tags_ids'))) selected @endif  value="{{$tag['id']}}">{{$tag['name']}}</option>
                        @endforeach

                    </select>
                </div>

            </div>
                <button type="submit" class="btn btn-secondary my-1">Фильтровать</button>
                <a href="{{route('order.index')}}" class="btn btn-outline-primary">Очистить фильтра</a>
        </div>
    </form>



    <table class="table">
        <thead>
        <tr>
            <th scope="col">Order Number</th>
            <th scope="col">Status</th>
            <th scope="col">Total amount</th>
            <th scope="col">Tags</th>
            <th scope="col">
            </th>
        </tr>
        </thead>
        <tbody>
        @if($orders->count() > 0)
            @foreach($orders as $order)
                <tr>
                    <td>{{$order['order_number']}}</td>
                    <td>{{$order['status']}}</td>
                    <td>{{$order['total_amount']}}</td>
                    <td>
                        @if(count($order['tags']) > 0)
                            @foreach($order['tags'] as $tag)
                                <div>{{$tag['name']}}</div>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td class="d-flex">
                        <a href="{{route('order.show',['order_number' => $order['order_number'] ])}}" class="btn btn-outline-primary">Детально</a>

                        <form action="{{route('order.destroy', ['order'=> $order])}}" method="POST">
                            @csrf
                            @method('DELETE')

                            <!-- Button trigger modal -->
                            <button type="button" class="mx-1 btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#exampleModal{{$order['id']}}">
                                Удалить
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal{{$order['id']}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <div class="modal-body">
                                            Удалить тег <b>"{{$order['order_number']}}"</b>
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
                <td colspan="5" class="text-center">Нет записей</td>
            </tr>

        @endif

        </tbody>
    </table>
    {{ $orders->links() }}
@endsection
