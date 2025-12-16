@extends('layouts.app')
@section('title', ' الفئات')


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
            text-decoration: none;
        }

       

        h3 {
            font-size: 2rem;
        }
    </style>


    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center">
            <h3 style="margin:15px 0;"> الفئات</h3>


        <div class="d-flex justify-content-between align-items-center  add-btn">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus"></i>  فئة جديدة +
            </a>
        </div>
        </div>

        

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الفئة الرئيسية</th>
                    <th>عدد الفئات الفرعية</th>
                    <th>الصورة</th>
                    <th style="text-align:center;">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $c)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->parent?->name ?? '— لا يوجد فئة رئيسية —' }}</td>
                        <td>{{ $c->children->count() }}</td>
                        <td>
                            <img src="{{ asset($c->image) }}" width="60" height="60" style="object-fit:cover;border-radius:50%">


                               
                        </td>


                        <td class="text-center">
                            <div class="actions">
                                <a href="{{ route('admin.categories.edit', $c->id) }}" class="btn btn-primary btn-icon"
                                    title="تعديل">
                                    <i class="fas fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST"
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
