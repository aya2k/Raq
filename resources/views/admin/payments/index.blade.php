@extends('layouts.app')
@section('title', ' المدفوعات')


@section('content')
<div class="card shadow-sm p-3">
   
     <h3 style="margin:15px 0;"> عمليات الدفع</h3>

    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>اسم المستخدم</th>
                    <th>المقطع الصوتي</th>
                    <th>المبلغ المدفوع</th>
                    <th>التكرارات المتبقية</th>
                    <th>الحالة</th>
                    <th>تاريخ الدفع</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $payment->user->name }}</td>
                        <td>{{ $payment->audio->title ?? '-' }}</td>
                        <td>{{ $payment->amount }} ج.م</td>
                        <td>{{ $payment->repeats }}</td>
                        <td>
                            @if($payment->status === 'completed')
                                <span class="badge bg-success">مكتمل</span>
                            @elseif($payment->status === 'pending')
                                <span class="badge bg-warning">قيد الانتظار</span>
                            @else
                                <span class="badge bg-danger">فشل</span>
                            @endif
                        </td>
                        <td>{{ optional($payment->created_at)->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">لا توجد عمليات دفع</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
