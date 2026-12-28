@extends('layouts.admin')

@section('title', ($item ? 'ویرایش' : 'افزودن').' '.$config['singular'])

@section('content')
  <div class="head">
    <h2 class="page">{{ $item ? 'ویرایش' : 'افزودن' }} {{ $config['singular'] }}</h2>
    <a class="btn" href="{{ route('admin.resources.index', $resource) }}">← بازگشت به فهرست</a>
  </div>

  <form class="card" method="POST" enctype="multipart/form-data" style="max-width:980px"
        action="{{ $item ? route('admin.resources.update', [$resource, $item->id]) : route('admin.resources.store', $resource) }}">
    @csrf
    @if ($item)
      @method('PUT')
    @endif

    <div class="form-grid">
      @foreach ($config['fields'] as $key => $field)
        @php($value = old($key, $item?->{$key}))
        @php($full = in_array($field['type'], ['textarea', 'image', 'lines', 'list', 'relation_many'], true))
        <div class="field {{ $full ? 'full' : '' }}">
          @if ($field['type'] === 'bool')
            <label class="check">
              <input type="hidden" name="{{ $key }}" value="0">
              <input type="checkbox" name="{{ $key }}" value="1" @checked($value)>
              {{ $field['label'] }}
            </label>
          @elseif ($field['type'] === 'image')
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <div class="img-pick">
              <div class="prev-box">
                <img id="prev-{{ $key }}" src="{{ $value ? asset('images/'.$value) : '' }}" alt="" style="{{ $value ? '' : 'display:none' }}">
                @unless ($value)<span class="muted">بدون عکس</span>@endunless
              </div>
              <div>
                <select name="{{ $key }}_pick" id="pick-{{ $key }}" style="margin-bottom:8px" onchange="document.getElementById('prev-{{ $key }}').src='{{ asset('images') }}/'+this.value;document.getElementById('prev-{{ $key }}').style.display=this.value?'':'none'">
                  <option value="">— انتخاب از عکس‌های موجود —</option>
                  @foreach ($images as $image)
                    <option value="{{ $image }}" @selected($value === $image)>{{ $image }}</option>
                  @endforeach
                </select>
                <input id="f-{{ $key }}" type="file" name="{{ $key }}" accept="image/*" onchange="if(this.files[0]){var p=document.getElementById('prev-{{ $key }}');p.src=URL.createObjectURL(this.files[0]);p.style.display=''}">
                <div class="hint">عکس جدید آپلود کن، یا یکی از عکس‌های آماده را انتخاب کن. اگر چیزی انتخاب نکنی عکس قبلی می‌ماند.</div>
              </div>
            </div>
          @elseif ($field['type'] === 'relation_many')
            <label>{{ $field['label'] }}</label>
            @php($selectedIds = collect(old($key, $item?->{$field['relation']}?->pluck('id')->all() ?? []))->map(fn ($v) => (int) $v)->all())
            <div class="checks">
              @foreach (($field['model'])::orderBy('name')->get() as $option)
                <label class="check"><input type="checkbox" name="{{ $key }}[]" value="{{ $option->id }}" @checked(in_array($option->id, $selectedIds))> {{ $option->name }}</label>
              @endforeach
            </div>
          @elseif ($field['type'] === 'list')
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <input id="f-{{ $key }}" type="text" name="{{ $key }}" value="{{ is_array($value) ? implode(', ', $value) : $value }}">
          @elseif ($field['type'] === 'relation')
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <select id="f-{{ $key }}" name="{{ $key }}">
              <option value="">—</option>
              @foreach (($field['model'])::orderBy('name')->get() as $option)
                <option value="{{ $option->id }}" @selected((int) $value === $option->id)>{{ $option->name }}</option>
              @endforeach
            </select>
          @elseif ($field['type'] === 'select')
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <select id="f-{{ $key }}" name="{{ $key }}">
              <option value="">—</option>
              @foreach ($field['options'] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
              @endforeach
            </select>
          @elseif ($field['type'] === 'textarea')
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <textarea id="f-{{ $key }}" name="{{ $key }}" rows="5">{{ $value }}</textarea>
          @elseif ($field['type'] === 'lines')
            @php($linesValue = old($key, implode("\n", $item?->{$key} ?? [])))
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <textarea id="f-{{ $key }}" name="{{ $key }}" rows="6">{{ $linesValue }}</textarea>
          @else
            <label for="f-{{ $key }}">{{ $field['label'] }}</label>
            <input id="f-{{ $key }}" type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" name="{{ $key }}" value="{{ $value }}"
                   @if (in_array($field['type'], ['money', 'number'], true)) inputmode="numeric" @endif>
          @endif
        </div>
      @endforeach
    </div>

    <div class="actions" style="margin-top:8px">
      <button class="btn btn-primary" type="submit">ذخیره‌ی تغییرات</button>
      <a class="btn" href="{{ route('admin.resources.index', $resource) }}">انصراف</a>
    </div>
  </form>
@endsection
