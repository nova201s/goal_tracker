<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\goal;
use App\Models\GoalDone;
use App\Http\Requests\GoalsRequest;

class GoalsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = goal::all();
        return view('Goals.Goals', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('Goals.Add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $money = $request->total_money;

    // Tính số công (mỗi công 300,000)
    $target_work_days = ceil($money / 300000);

    goal::create([
        'title' => $request->title,
        'description' => $request->description,
        'total_work_days' => 0,
        'total_money' => $money,
        'target_work_days' => $target_work_days,
    ]);

    return redirect("/goals")->with('success', 'Đã thêm mục tiêu mới!');
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)

    {
        //
        $data = goal::find($id);
        return view('Goals.Edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = goal::findOrFail($id);
        $data->update($request->all());
        return redirect('/goals');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        goal::find($id)->delete();
        return redirect("/goals");

    }

    public function checkIn($id)
{
    $goal = goal::findOrFail($id);

    // Mỗi lần chấm công +1 công, +300k
    $goal->total_work_days += 1;
    $goal->total_money = $goal->total_work_days * 300000; // mỗi công 300k

    $goal->save();

    return redirect('/goals')->with('success', 'Chấm công thành công!');
}

public function unCheckIn($id)
{
    $goal = goal::findOrFail($id);

    // Nếu chưa có công nào thì không trừ nữa
    if ($goal->total_work_days > 0) {
        $goal->total_work_days -= 1;
        $goal->total_money = $goal->total_work_days * 300000; // mỗi công 300k
        $goal->save();

        return redirect('/goals')->with('success', 'Đã xóa 1 công thành công!');
    }

    return redirect('/goals')->with('error', 'Không thể xóa công vì chưa có công nào.');
}

public function complete($id)
{
    $goal = goal::findOrFail($id);

    // ✅ Chuyển dữ liệu sang bảng goals_done
    GoalDone::create([
        'title' => $goal->title,
        'description' => $goal->description,
        'total_work_days' => $goal->total_work_days,
        'total_money' => $goal->total_money,
        'target_work_days' => $goal->target_work_days,
    ]);

    // ✅ Xóa mục tiêu khỏi bảng goals (chỉ trừ đi công & tiền của mục này)
    $goal->delete();

    // ✅ Không động đến các mục tiêu khác, nên tổng tiền và công ở view sẽ tự giảm

    return redirect('/goals')->with('success', 'Đã hoàn thành mục tiêu và trừ tiền tương ứng!');
}


public function doneList()
{
    $data = GoalDone::all();
    return view('Goals.GoalsDone', compact('data'));
}


}
