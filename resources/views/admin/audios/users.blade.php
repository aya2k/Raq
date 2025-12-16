@extends('layouts.app')
@section('title', ' الملفات الصوتية للمستخدمين')

@section('content')
<div class="card shadow-sm p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">قائمة التسجيلات الصوتية</h4>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>اسم المستخدم</th>
                    <th>البريد الإلكتروني</th>
                    <th>رقم الهاتف</th>
                    <th>التسجيل الصوتي</th>
                    <th>تاريخ الرفع</th>
                </tr>
            </thead>
            <tbody>
                @forelse($audios as $index => $audio)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $audio->user->full_name  ?? '-'}}</td>
                        <td>{{ $audio->user->email  ?? '-'}}</td>
                        <td>{{ $audio->user->phone ?? '-' }}</td>
                        <td>
                            <audio controls style="width: 200px;">
                                <source src="{{ 'https://www.programshouse.com/raq/' . $audio->file }}" type="audio/mpeg">

                                متصفحك لا يدعم تشغيل الصوت.
                            </audio>
                        </td>
                        <td>{{ $audio->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">لا يوجد تسجيلات صوتية</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
