@extends('layouts.app')
@section('title', 'الصفحة الرئيسية ')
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        table th,
        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        table th {
            background: #f9f9f9;
            font-weight: bold;
        }
    </style>

    <div class="dashboard-grid">
        <!-- KPIs -->
        <div class="card metric">
            <div class="title">المستخدمون</div>
            <div class="kpi">{{ $usersCount ?? 0 }}</div>
            <i class="fa fa-users fa-2x" style="color: var(--raq-primary)"></i>
        </div>

        <div class="card metric">
            <div class="title">المسؤولين</div>
            <div class="kpi">{{ $adminsCount ?? 0 }}</div>
            <i class="fa fa-user-shield fa-2x" style="color: var(--raq-accent)"></i>
        </div>

        <div class="card metric">
            <div class="title">الملفات الصوتية</div>
            <div class="kpi">{{ $recitersCount ?? 0 }}</div>
            <i class="fa fa-microphone fa-2x" style="color: #d17b00"></i>
        </div>

        <div class="card metric">
            <div class="title">الفئات</div>
            <div class="kpi">{{ $categoriesCount ?? 0 }}</div>
            <i class="fa fa-layer-group fa-2x" style="color: #6b7d73"></i>
        </div>
    </div>


    {{-- <div class="ard shadow-sm p-3 mt-4" style="max-width: 300px; margin:auto;">
    <h2 class="mb-3">إحصائيات المستخدمين</h2>
    <canvas id="usersChart" height="50" width="50"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('usersChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut', // ممكن تغيري لـ 'pie' أو 'bar'
        data: {
            labels: ['مستخدمين مشتركين', 'مستخدمين  لم يشتركو بعد'],
            datasets: [{
                data: [
                    {{ $usersWithPayments }},
                    {{ $usersWithoutPayments }},
                   
                ],
                backgroundColor: ['#4caf50', '#f44336'],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script> --}}


    <!-- new users   -->
    <div class="card">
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
                        <td>
                            {{ $user->created_at ? $user->created_at->format('Y-m-d H:i') : '-' }}
                        </td>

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
