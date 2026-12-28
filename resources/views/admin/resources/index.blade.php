@extends('layouts.admin')

@section('title', $config['label'])

@section('content')
  <div class="head">
    <h2 class="page">{{ $config['label'] }} <span class="muted" style="font-weight:500">({{ fa_num($items->total()) }} مورد)</span></h2>
    <a class="btn btn-primary" href="{{ route('admin.resources.create', $resource) }}">＋ افزودن {{ $config['singular'] }}</a>
  </div>

  <form class="searchbar" method="GET" action="{{ route('admin.resources.index', $resource) }}">
    <input type="search" name="q" value="{{ $search }}" placeholder="جست‌وجو در {{ $config['label'] }}...">
    <button class="btn btn-sm" type="submit">جست‌وجو</button>
    @if ($search !== '')
      <a class="btn btn-sm" href="{{ route('admin.resources.index', $resource) }}">پاک کردن</a>
    @endif
  </form>

  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          @if (isset($config['fields']['image']))
            <th>عکس</th>
          @endif
          <th>{{ $config['title_field'] === 'name' ? 'نام' : 'عنوان' }}</th>
          <th>وضعیت</th>
          <th>ترتیب</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($items as $item)
          <tr>
            <td class="muted">{{ fa_num($item->id) }}</td>
            @if (isset($config['fields']['image']))
              <td>@if ($item->image)<img class="thumb" src="{{ asset('images/'.$item->image) }}" alt="">@endif</td>
            @endif
            <td>{{ $item->{$config['title_field']} }}</td>
            <td>
              @if ($item->is_active)
                <span class="pill done">نمایش</span>
              @else
                <span class="pill canceled">پنهان</span>
              @endif
            </td>
            <td class="muted">{{ fa_num($item->sort_order) }}</td>
            <td>
              <div class="actions">
                <a class="btn btn-sm" href="{{ route('admin.resources.edit', [$resource, $item->id]) }}">ویرایش</a>
                <form method="POST" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('این مورد حذف شود؟')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger" type="submit">حذف</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="muted">موردی ثبت نشده است.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $items->links() }}</div>
@endsection
