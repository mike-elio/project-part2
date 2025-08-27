{{-- resources/views/products/show.blade.php --}}
@extends('layout')
@section('title','تفاصيل المنتج')

@section('content')
<div class="card p-3">
  <h1 class="h5 mb-3">{{ $product->name ?? 'منتج' }}</h1>

  <dl class="row">
    <dt class="col-sm-3">السعر</dt>
    <dd class="col-sm-9">{{ $product->price ?? ($product->cost ?? '-') }}</dd>

    <dt class="col-sm-3">المخزون</dt>
    <dd class="col-sm-9">{{ $product->stock ?? ($product->quantity ?? '-') }}</dd>

    @if(!empty($product->description))
      <dt class="col-sm-3">الوصف</dt>
      <dd class="col-sm-9">{{ $product->description }}</dd>
    @endif
  </dl>

  <div class="d-flex gap-2">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">رجوع</a>
    <a href="{{ route('products.edit',$product) }}" class="btn btn-secondary">تعديل</a>
    <form action="{{ route('products.destroy',$product) }}" method="POST" class="d-inline"
          onsubmit="return confirm('حذف المنتج؟')">
      @csrf @method('DELETE')
      <button class="btn btn-danger">حذف</button>
    </form>
  </div>
</div>
@endsection
