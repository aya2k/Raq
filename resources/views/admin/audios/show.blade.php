@extends('layouts.app')
@section('title','تفاصيل الملف الصوتي')

@section('content')
<div class="card p-4">
  <h5 class="mb-2">{{ $audio->name }}</h5>
  <div class="text-muted mb-3">
    الشيخ: {{ $audio->sheikh }} • المدة: {{ $audio->duration }} • التصنيف: {{ $audio->category?->name }}
  </div>

  @if($audio->file)
    <audio controls style="width:100%">
      <source src="{{ asset('storage/audios/'.$audio->file) }}" type="audio/mpeg">
      متصفحك لا يدعم مشغل الصوت.
    </audio>
  @endif

  <div class="mt-3">
    <a href="{{ route('admin.audios.edit',$audio) }}" class="btn btn-warning">تعديل</a>
    <a href="{{ route('admin.audios.index') }}" class="btn btn-secondary">رجوع</a>
  </div>
</div>
@endsection
