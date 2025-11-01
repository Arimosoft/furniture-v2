<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Action_stepsRequest;
use App\Models\Action_step;
use Illuminate\Http\Request;

class Action_stepsController extends Controller
{
    public function index()
    {
        $data = Action_step::all();
        return view('admin.action_steps.index', ['data' => $data]);
    }

    public function show($id)
    {
        $ArtionShow = Action_step::find($id);
        return view('admin.action_steps.edit', ['ArtionShow' => $ArtionShow]);
    }

    public function update(Action_stepsRequest $request, $id)
    {
        try {
            $dataUpdate = Action_step::find($id);

            if (!$dataUpdate) {
                return redirect()->route('action_steps.index')->with(['error' => 'هذه الخطوة غير موجودة']);
            }
            $dataUpdate->name = $request->name;
            $dataUpdate->description_details = $request->description_details;
            $dataUpdate->save();

            return redirect()->route('action_steps.index')->with(['success' => 'تم تحديث الخطوة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('action_steps.index', $id)->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }
}
