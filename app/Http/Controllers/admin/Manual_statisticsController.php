<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ManualstatisticsRequest;
use App\Models\Manual_statistic;
use Illuminate\Http\Request;

class Manual_statisticsController extends Controller
{
    public function index()
    {
        $data = Manual_statistic::all();
        return view('admin.manual_statistics.index', ['data' => $data]);
    }

    public function create()
    {
        return view('admin.manual_statistics.create');
    }

    public function store(ManualstatisticsRequest $request)
    {
        try {
            $newManual = new Manual_statistic();
            $newManual->title = $request->title;
            $newManual->value = $request->value;
            $newManual->save();

            return redirect()->route('manual_statistics.index')->with(['success' => 'تم إضافة الاحصاء بنجاح.']);
        } catch (\Exception $ex) {
            return redirect()->route('manual_statistics.index')->with(['error' => 'هناك خطأ ما يرجى المحاولة لاحقاً']);
        }
    }

    public function show($id)
    {
        $ManualShow = Manual_statistic::find($id);
        return view('admin.manual_statistics.edit', ['ManualShow' => $ManualShow]);
    }

    public function update(ManualstatisticsRequest $request, $id)
    {
        try {
            $dataUpdate = Manual_statistic::find($id);

            if (!$dataUpdate) {
                return redirect()->route('manual_statistics.index')->with(['error' => 'هذا الاحصاء غير موجود']);
            }
            $dataUpdate->title = $request->title;
            $dataUpdate->value = $request->value;
            $dataUpdate->save();

            return redirect()->route('manual_statistics.index')->with(['success' => 'تم تحديث الاحصاء بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('manual_statistics.index', $id)->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }

    public function destroy($id)
    {
        try {
            $dataDelete = Manual_statistic::find($id);
            if (!$dataDelete) {
                return redirect()->route('manual_statistics.index')->with(['error' => 'هذا الاحصاء غير موجود']);
            }
            $dataDelete->delete();
            return redirect()->route('manual_statistics.index')->with(['success' => 'تم حذف الاحصاء بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('manual_statistics.index')->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }
}
