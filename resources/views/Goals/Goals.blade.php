@extends('layouts.app')
@section('app')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-5 align-self-center">
            <h4 class="page-title">Danh sách Mục tiêu</h4>
        </div>
        <div class="col-7 align-self-center">
            <div class="d-flex align-items-center justify-content-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Goals</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    {{-- Hiển thị thông báo --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- ============================================================== -->
    <!-- Start Page Content -->
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    {{-- Bảng mục tiêu chính --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Tiêu đề</th>
                                    <th scope="col">Số công</th>
                                    <th scope="col">Tổng tiền</th>
                                    <th scope="col">Tiến độ</th>
                                    <th scope="col" style="width: 220px;">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                @php
                                    $progress = 0;
                                    if ($item->target_work_days > 0) {
                                        $progress = round(($item->total_work_days / $item->target_work_days) * 100, 2);
                                    }
                                @endphp
                                <tr>
                                    <th scope="row">{{ $item->id }}</th>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->total_work_days }} / {{ $item->target_work_days }}</td>
                                    <td>{{ number_format($item->total_money) }} VND</td>
                                    <td style="width: 25%">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: {{ $progress }}%;"
                                                aria-valuenow="{{ $progress }}"
                                                aria-valuemin="0" aria-valuemax="100">
                                                {{ $progress }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td class="d-flex gap-1">

                                        {{-- ✅ Nút chấm công --}}
                                        <form action="{{ route('goals.checkin', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="mdi mdi-check"></i> Chấm công
                                            </button>
                                        </form>

                                        {{-- ❌ Nút xóa chấm công --}}
                                        <form action="{{ route('goals.uncheckin', $item->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa 1 công không?')">
                                                <i class="mdi mdi-close"></i> Xóa chấm công
                                            </button>
                                        </form>

                                        {{-- 🎯 Nút xem chi tiết --}}

                                        {{-- ✏️ Nút sửa --}}
                                        <a href="{{ route('edit.goals',['id' => $item->id]) }}" class="btn btn-warning btn-sm">
                                            <i class="mdi mdi-auto-fix"></i> Sửa
                                        </a>

                                        {{-- 🗑️ Nút xóa --}}
                                        <a href="{{ route('delete.goals',['id' => $item->id]) }}" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Bạn có chắc muốn xóa mục tiêu này?')">
                                           <i class="mdi mdi-archive"></i> Xóa
                                        </a>


                                        {{-- ✅ Nút Hoàn thành --}}
                                        <form action="{{ route('goals.complete', $item->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                    onclick="return confirm('Bạn có chắc muốn hoàn thành mục tiêu này không?')">
                                                <i class="mdi mdi-flag-checkered"></i> Hoàn thành
                                            </button>
                                        </form>


                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    {{-- Tổng kết công và tiền --}}
                    <div class="mt-3">
                        <h5>
                            Tổng công: <strong>{{ $data->sum('total_work_days') }}</strong> |
                            Tổng tiền: <strong>{{ number_format($data->sum('total_money')) }} VND</strong>
                        </h5>
                    </div>

                    {{-- Nút thêm mục tiêu --}}
                    <div class="form-group mt-4">
                        <div class="col-sm-12">
                            <a href="{{ route('create.goals') }}" class="btn btn-primary">
                                <i class="mdi mdi-plus"></i> Thêm Mục tiêu
                            </a>
                        </div>
                    </div>

                </div> {{-- card-body --}}
            </div>
        </div>
    </div>
</div>

@endsection
