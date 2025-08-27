{{-- resources/views/products/index.blade.php --}}
@extends('layout')
@section('title','المنتجات')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h5 m-0">المنتجات</h1>
  <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">+ منتج جديد</a>
</div>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-sm align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>السعر</th>
          <th>المخزون</th>
          <th class="text-end">إجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td><a href="{{ route('products.show',$p) }}">{{ $p->name ?? '-' }}</a></td>
          <td>{{ $p->price ?? ($p->cost ?? '-') }}</td>
          <td>{{ $p->stock ?? ($p->quantity ?? '-') }}</td>
          <td class="text-end">
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('products.edit',$p) }}">تعديل</a>
            <form action="{{ route('products.destroy',$p) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('حذف المنتج؟')">
              @csrf @method('DELETE')
              <button class="btn btn-outline-danger btn-sm">حذف</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">لا يوجد بيانات</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if(method_exists($products,'links'))
    <div class="mt-2">{{ $products->links() }}</div>
  @endif
</div>
@endsection
