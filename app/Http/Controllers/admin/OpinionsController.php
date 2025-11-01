<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpinionsRequest;
use App\Models\Opinion;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OpinionsController extends Controller
{
    public function index()
    {
        $data = Opinion::all();
        return view('admin.opinions.index', ['data' => $data]);
    }

    public function create()
    {
        return view('admin.opinions.create');
    }

    public function store(OpinionsRequest $request)
    {
        try {
            $newOpinion = new Opinion();
            $newOpinion->title = $request->title;
            $newOpinion->contint_op = $request->contint_op;

            if ($request->has('image')) {
                $image = $request->image;
                $ex = strtolower($image->extension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image->move(public_path('admin/uploaded'), $filename);
                $newOpinion->image = $filename;
            }

            $newOpinion->save();

            return redirect()->route('opinions.index')->with(['success' => 'تم إضافة الرأي بنجاح.']);
        } catch (\Exception $ex) {
            return redirect()->route('opinions.index')->with(['error' => 'هناك خطأ ما يرجى المحاولة لاحقاً']);
        }
    }

    public function show($id)
    {
        $OpinionShow = Opinion::find($id);
        return view('admin.opinions.edit', ['OpinionShow' => $OpinionShow]);
    }

    public function update(OpinionsRequest $request, $id)
    {
        try {
            $dataUpdate = Opinion::find($id);

            if (!$dataUpdate) {
                return redirect()->route('opinions.index')->with(['error' => 'هذا الرأي غير موجود']);
            }
            $dataUpdate->title = $request->title;
            $dataUpdate->contint_op = $request->contint_op;

            if ($request->hasFile('image')) {
                if ($dataUpdate->image && File::exists(public_path('admin/uploaded/' . $dataUpdate->image))) {
                    File::delete(public_path('admin/uploaded/' . $dataUpdate->image));
                }

                $image = $request->file('image');
                $ex = strtolower($image->getClientOriginalExtension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image->move(public_path('admin/uploaded'), $filename);
                $dataUpdate->image = $filename;
            }

            $dataUpdate->save();

            return redirect()->route('opinions.index')->with(['success' => 'تم تحديث الرأي بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('opinions.index', $id)->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }

    public function destroy($id)
    {
        try {
            $dataDelete = Opinion::find($id);
            if (!$dataDelete) {
                return redirect()->route('opinions.index')->with(['error' => 'هذا الرأي غير موجود']);
            }

            // حذف الصورة المرتبطة بالخدمة (icon)
            if ($dataDelete->image_icon && File::exists(public_path('admin/uploaded/' . $dataDelete->image_icon))) {
                File::delete(public_path('admin/uploaded/' . $dataDelete->image_icon));
            }

            // حذف الصورة المرتبطة بالخدمة (image)
            if ($dataDelete->image && File::exists(public_path('admin/uploaded/' . $dataDelete->image))) {
                File::delete(public_path('admin/uploaded/' . $dataDelete->image));
            }

            $dataDelete->delete();
            return redirect()->route('opinions.index')->with(['success' => 'تم حذف الرأي بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('opinions.index')->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }
}
