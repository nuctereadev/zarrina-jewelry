@extends('layouts.admin')

@section('title', 'سفارش‌ها')

@section('content')
  <div class="head">
    <h2 class="page">سفارش‌ها <span class="muted" style="font-weight:500">({{ fa_num($orders->total()) }} سفارش)</span></h2>
    <div class="actions">
      <a class="btn btn-sm {{ request('status') ? '' : 'btn-primary' }}" href="{{ route('admin.orders.index') }}">همه</a>
      @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a class="btn btn-sm {{ request('status') === $key ? 'btn-primary' : '' }}" href="{{ route('admin.orders.index', ['status' => $key]) }}">{{ $label }}</a>
      @endforeach
    </div>
  </div>

  <div class="tbl-wrap">
    <table>
      <thead><tr><th>شماره</th><th>مشتری</th><th>شماره تماس</th><th>اقلام</th><th>مبلغ</th><th>وضعیت</th><th>تاریخ</th><th></th></tr></thead>
      <tbody>
        @forelse ($orders as $order)
          <tr>
            <td dir="ltr"><b>{{ $order->number }}</b></td>
            <td>{{ $order->customer_name }}</td>
            <td dir="ltr"><a href="tel:{{ $order->phone }}" style="color:var(--brand2)">{{ $order->phone }}</a></td>
            <td class="muted">{{ fa_num($order->items()->count()) }} قلم</td>
            <td>{{ toman($order->total) }}</td>
            <td><span class="pill {{ $order->status }}">{{ $order->status_label }}</span></td>
            <td class="muted">{{ fa_num($order->created_at->format('Y-m-d H:i')) }}</td>
            <td><a class="btn btn-sm" href="{{ route('admin.orders.show', $order) }}">دیدن</a></td>
          </tr>
        @empty
          <tr><td colspan="8" class="muted">سفارشی ثبت نشده است.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $orders->links() }}</div>
@endsection
