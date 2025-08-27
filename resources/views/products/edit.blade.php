{{-- resources/views/products/edit.blade.php --}}
@extends('layout')
@section('title','تعديل منتج')

@section('content')
<h1 class="h5 mb-3">تعديل منتج</h1>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('products.update',$product) }}" class="card p-3">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">الاسم *</label>
    <input name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
  </div>
  <div class="row g-3">
    <div class="col-sm-6">
      <label class="form-label">السعر</label>
      <input name="price" value="{{ old('price', $product->price ?? $product->cost) }}" class="form-control" type="number" step="0.01">
    </div>
    <div class="col-sm-6">
      <label class="form-label">المخزون</label>
      <input name="stock" value="{{ old('stock', $product->stock ?? $product->quantity) }}" class="form-control" type="number">
    </div>
  </div>
  <div class="mb-3 mt-3">
    <label class="form-label">الوصف</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-primary">تحديث</button>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">إلغاء</a>
  </div>
</form>
@endsection
