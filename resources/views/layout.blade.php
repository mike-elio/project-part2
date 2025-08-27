{{-- resources/views/layout.blade.php  (Bootstrap - للمنتجات) --}}
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Mini Market')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap الموجود عندك -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <nav class="bg-white border-bottom">
    <div class="container py-2 d-flex justify-content-between align-items-center">
      <a class="navbar-brand m-0" href="{{ route('products.index') }}">Mini Market</a>
      <div class="d-flex gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('home') }}">الرئيس
