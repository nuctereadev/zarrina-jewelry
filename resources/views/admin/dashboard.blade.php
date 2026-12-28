@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')
  <div class="grid cols-4" style="margin-bottom:18px">
    <div class="card stat"><span class="ic">🛒</span><div><b>{{ fa_num($ordersCount) }}</b><span>کل سفارش‌ها</span></div></div>
    <div class="card stat orange"><span class="ic">⏳</span><div><b>{{ fa_num($pendingCount) }}</b><span>در انتظار تأیید</span></div></div>
    <div class="card stat green"><span class="ic">﷼</span><div><b>{{ toman($sales) }}</b><span>فروش (تومان)</span></div></div>
    <div class="card stat purple"><span class="ic">📦</span><div><b>{{ fa_num($productsCount) }}</b><span>محصول فعال از {{ fa_num($productsAll) }}</span></div></div>
  </div>

  <div class="grid cols-4" style="margin-bottom:18px">
    <a class="jump" href="{{ route('admin.orders.index', ['status' => 'pending']) }}"><span class="ic">⏳</span><span>سفارش‌های در انتظار<small>{{ fa_num($pendingCount) }} سفارش نیاز به بررسی دارد</small></span></a>
    <a class="jump" href="{{ route('admin.resources.create', 'products') }}"><span class="ic">＋</span><span>افزودن محصول جدید<small>ثبت کالا با قیمت، عکس و دسته‌بندی</small></span></a>
    <a class="jump" href="{{ route('admin.settings.edit') }}"><span class="ic">⚙</span><span>تنظیمات فروشگاه<small>نام، تماس، متن‌ها و بخش‌ها</small></span></a>
  </div>

  <div class="card" style="margin-bottom:18px">
    <div class="head" style="margin-bottom:10px">
      <h2 style="margin:0">آخرین سفارش‌ها</h2>
      <a class="btn btn-sm" href="{{ route('admin.orders.index') }}">همه‌ی سفارش‌ها</a>
    </div>
    <div class="tbl-wrap">
      <table>
        <thead><tr><th>شماره</th><th>مشتری</th><th>مبلغ</th><th>وضعیت</th><th>تاریخ</th><th></th></tr></thead>
        <tbody>
          @forelse ($orders as $order)
            <tr>
              <td dir="ltr">{{ $order->number }}</td>
              <td>{{ $order->customer_name }}</td>
              <td>{{ toman($order->total) }}</td>
              <td><span class="pill {{ $order->status }}">{{ $order->status_label }}</span></td>
              <td class="muted">{{ fa_num($order->created_at->format('Y-m-d H:i')) }}</td>
              <td><a class="btn btn-sm" href="{{ route('admin.orders.show', $order) }}">دیدن</a></td>
            </tr>
          @empty
            <tr><td colspan="6" class="muted">هنوز سفارشی ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="grid cols-2">
    <div class="card">
      <h2>مدیریت محتوا</h2>
      <div class="grid" style="grid-template-columns:1fr 1fr">
        @foreach (config('admin.resources') as $key => $res)
          <a class="jump" href="{{ route('admin.resources.index', $key) }}">
            <span class="ic">▦</span>
            <span>{{ $res['label'] }}<small>{{ fa_num($res['model']::count()) }} مورد</small></span>
          </a>
        @endforeach
      </div>
    </div>

    <div class="card">
      <h2>موجودی کم</h2>
      <div class="tbl-wrap">
        <table>
          <thead><tr><th>محصول</th><th>موجودی</th><th></th></tr></thead>
          <tbody>
            @forelse ($lowStock as $product)
              <tr>
                <td>{{ $product->name }}</td>
                <td><span class="pill {{ $product->stock < 2 ? 'canceled' : 'pending' }}">{{ fa_num($product->stock) }} عدد</span></td>
                <td><a class="btn btn-sm" href="{{ route('admin.resources.edit', ['products', $product->id]) }}">ویرایش</a></td>
              </tr>
            @empty
              <tr><td colspan="3" class="muted">موجودی همه‌ی محصولات کافی است.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
