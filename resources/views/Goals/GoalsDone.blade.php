@extends('layouts.app')

@section('app')
<div class="container">
    <h2 class="mb-4">🎯 Danh sách Mục tiêu đã hoàn thành</h2>

    @if ($data->isEmpty())
        <p>Chưa có mục tiêu nào hoàn thành.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Mô tả</th>
                    <th>Số công</th>
                    <th>Tổng tiền</th>
                    <th>Ngày hoàn thành</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $goal)
                    <tr>
                        <td>{{ $goal->title }}</td>
                        <td>{{ $goal->description }}</td>
                        <td>{{ $goal->total_work_days }}</td>
                        <td>{{ number_format($goal->total_money) }} VNĐ</td>
                        <td>{{ $goal->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
