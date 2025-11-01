<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SlidersRequest;
use App\Models\Slider;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    public function index()
    {
        $data = Slider::all();
        return view('admin.sliders.index', ['data' => $data]);
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(SlidersRequest $request)
    {
        try {
            $newSlider = new Slider();
            $newSlider->title = $request->title;
            $newSlider->color_title = $request->color_title;
            $newSlider->contect = $request->contect;
            $newSlider->link = $request->link;

            if ($request->has('image')) {
                $image = $request->image;
                $ex = strtolower($image->extension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image->move(public_path('admin/uploaded'), $filename);
                $newSlider->image = $filename;
            }

            $newSlider->save();

            return redirect()->route('sliders.index')->with(['success' => 'تم إضافة السليدر بنجاح.']);
        } catch (\Exception $ex) {
            return redirect()->route('sliders.index')->with(['error' => 'هناك خطأ ما يرجى المحاولة لاحقاً']);
        }
    }

    public function show($id)
    {
        $sliderShow = Slider::find($id);
        return view('admin.sliders.edit', ['sliderShow' => $sliderShow]);
    }

    public function update(SlidersRequest $request, $id)
    {
        try {
            $dataUpdate = Slider::find($id);

            if (!$dataUpdate) {
                return redirect()->route('sliders.index')->with(['error' => 'هذا البانر غير موجود']);
            }
            $dataUpdate->title = $request->title;
            $dataUpdate->color_title = $request->color_title;
            $dataUpdate->contect = $request->contect;
            $dataUpdate->link = $request->link;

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

            return redirect()->route('sliders.index')->with(['success' => 'تم تحديث السلايدر بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('sliders.show', $id)->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }

    public function destroy($id)
    {
        try {
            $dataDelete = Slider::find($id);
            if (!$dataDelete) {
                return redirect()->route('sliders.index')->with(['error' => 'هذا السلايدر غير موجود']);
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
            return redirect()->route('sliders.index')->with(['success' => 'تم حذف السلايدر بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('sliders.index')->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }
}
