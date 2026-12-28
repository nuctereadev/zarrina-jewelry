@extends('layouts.admin')

@section('title', 'سفارش '.$order->number)

@section('content')
  <div class="head">
    <h2 class="page">سفارش <span dir="ltr">{{ $order->number }}</span> <span class="pill {{ $order->status }}">{{ $order->status_label }}</span></h2>
    <a class="btn" href="{{ route('admin.orders.index') }}">← بازگشت به سفارش‌ها</a>
  </div>

  <div class="grid cols-2" style="margin-bottom:18px">
    <div class="card">
      <h2>مشتری</h2>
      <p><b>نام:</b> {{ $order->customer_name }}</p>
      <p><b>تلفن:</b> <a dir="ltr" href="tel:{{ $order->phone }}">
        {{ $order->phone }}</a></p>
      <p><b>شهر:</b> {{ $order->city }}</p>
      <p><b>کد پستی:</b> {{ $order->postal_code ?: '—' }}</p>
      <p><b>نشانی:</b> {{ $order->address }}</p>
      @if ($order->note)<p><b>توضیح:</b> {{ $order->note }}</p>@endif
      <p class="muted">تاریخ ثبت: {{ fa_num($order->created_at->format('Y-m-d H:i')) }}</p>
    </div>

    <div class="card">
      <h2>وضعیت سفارش</h2>
      <form method="POST" action="{{ route('admin.orders.update', $order) }}">
        @csrf @method('PUT')
        <div class="field">
          <label for="status">وضعیت</label>
          <select id="status" name="status">
            @foreach (\App\Models\Order::STATUSES as $key => $label)
              <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <button class="btn btn-primary" type="submit">ذخیره وضعیت</button>
      </form>

      <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('این سفارش حذف شود؟')" style="margin-top:12px">
        @csrf @method('DELETE')
        <button class="btn btn-danger" type="submit">حذف سفارش</button>
      </form>
    </div>
  </div>

  <h2>اقلام سفارش</h2>
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>محصول</th><th>قیمت واحد</th><th>تعداد</th><th>جمع</th></tr></thead>
      <tbody>
        @foreach ($order->items as $item)
          <tr>
            <td>{{ $item->name }}</td>
            <td>{{ toman($item->price) }}</td>
            <td>{{ fa_num($item->qty) }}</td>
            <td>{{ toman($item->total) }}</td>
          </tr>
        @endforeach
        <tr>
          <td colspan="3" class="muted">جمع کالاها</td>
          <td>{{ toman($order->subtotal) }}</td>
        </tr>
        <tr>
          <td colspan="3" class="muted">ارسال</td>
          <td>{{ $order->shipping === 0 ? 'رایگان' : toman($order->shipping) }}</td>
        </tr>
        <tr>
          <td colspan="3"><b>مبلغ نهایی</b></td>
          <td><b>{{ toman($order->total) }}</b></td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection
