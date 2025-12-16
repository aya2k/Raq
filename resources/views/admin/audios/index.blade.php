@extends('layouts.app')
@section('title', ' الملفات الصوتية')

@section('content')
    <style>
        * {
            text-decoration: none;
        }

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
            text-align: right;
            /* لأن المحتوى عربي */
            vertical-align: middle;
        }

        table th {
            background: #f9f9f9;
            font-weight: bold;
        }

        /* أزرار الإجراءات */
        .actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            padding: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .btn-icon i {
            font-size: 14px;
            pointer-events: none;
        }

        .actions form {
            display: inline-flex;
            margin: 0;
        }

        .btn {
            text-decoratipon: none;
        }

       

        h3 {
            font-size: 2rem;
        }
    </style>



    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center">
            <h3 style="margin:15px 0;"> الملفات الصوتية</h3>


        <div class="d-flex justify-content-between align-items-center  add-btn">
            <a href="{{ route('admin.audios.create') }}" class="btn btn-primary">
                <i class="bi bi-plus"></i> ملف جديد +
            </a>
        </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>التسلسل</th>
                    <th>الاسم</th>
                    <th>الوصف</th>
                    {{-- <th>المدة</th> --}}
                    <th>الملف الصوتى</th>
                    <th>الفئة الرئيسية</th>
                    <th style="text-align:center;">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($audios as $a)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $a->title }}</td>
                        <td>{{ $a->reciter ?? '-' }}</td>
                        {{-- <td>
                            {{ $a->duration ? $a->duration . ' ثانية' : '-' }}
                        </td> --}}


                        <td>
                            <audio controls style="width: 200px;">
                                <source src="{{ 'https://www.programshouse.com/raq/' . $a->file }}" type="audio/mpeg">

                                متصفحك لا يدعم تشغيل الصوت.
                            </audio>
                        </td>

                        <td>{{ $a->category->name ?? '__' }}</td>

                        <td class="text-center">
                            <div class="actions">
                                <a href="{{ route('admin.audios.edit', $a->id) }}" class="btn btn-primary btn-icon"
                                    title="تعديل">
                                    <i class="fas fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('admin.audios.destroy', $a->id) }}" method="POST"
                                    onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-icon" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
