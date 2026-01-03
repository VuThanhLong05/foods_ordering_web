@extends('layouts.layout_client')

@section('title', 'Lịch sử đặt hàng')

<link rel="stylesheet" href="{{ asset('assets/css/client/order/order.css') }}">
@section('page', 'order-index')
@section('content')
<x-orders :orders="$orders"></x-orders>
@endsection
