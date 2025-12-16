@extends('layouts.app')

@section('content')
<style>
    .dashboard-grid {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: nowrap;
    }
    .metric {
        flex: 1;
        text-align: center;
        padding: 20px;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .metric .title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 8px;
        color: #333;
    }
    .metric .kpi {
        font-size: 24px;
        font-weight: bold;
        margin-top: 5px;
        color: #111;
    }
    .metric i {
        display: block;
        margin: 10px auto 0;
    }
    .card {
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 12px;
        overflow: hidden;
    }
    table th, table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }
    table th {
        background: #f9f9f9;
        font-weight: bold;
    }
</style>

<!-- new users   -->
<div class="card">
    <!-- العنوان -->
    <h3 style="margin:15px 0;">أحدث المستخدمين</h3>
    <table>
        <thead>
            <tr>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>رقم الهاتف</th>
                <th>تاريخ التسجيل</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($latestUsers as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px; font-weight: bold; color: #666;">
                        لا يوجد مستخدمون جدد
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>
</div>
@endsection
