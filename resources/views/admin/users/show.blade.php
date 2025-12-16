
@extends('layouts.app')
@section('title','تفاصيل المستخدم')

@section('content')
<div class="card p-4">
  <div class="mb-3">
    <h5 class="mb-1">{{ $user->name }} <small class="text-muted">#{{ $user->id }}</small></h5>
    <div class="text-muted">{{ $user->email }} • {{ $user->phone }}</div>
  </div>
  <a href="{{ route('admin.users.edit',$user) }}" class="btn btn-warning">تعديل</a>
  <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">رجوع</a>
</div>

@endsection
