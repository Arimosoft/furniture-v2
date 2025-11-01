<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Photo_gallerysRequest;
use App\Models\Photo_gallery;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Photo_gallerysController extends Controller
{
    public function index()
    {
        $data = Photo_gallery::all();
        return view('admin.photo_gallerys.index', ['data' => $data]);
    }

    public function create()
    {
        return view('admin.photo_gallerys.create');
    }

    public function store(Photo_gallerysRequest $request)
    {
        try {
            $newPhoto_gallery = new Photo_gallery();
            $newPhoto_gallery->title = $request->title;
            $newPhoto_gallery->link = $request->link;

            if ($request->has('image')) {
                $image = $request->image;
                $ex = strtolower($image->extension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image->move(public_path('admin/uploaded'), $filename);
                $newPhoto_gallery->image = $filename;
            }

            $newPhoto_gallery->save();

            return redirect()->route('photo_gallerys.index')->with(['success' => 'تم إضافة الصوره بنجاح.']);
        } catch (\Exception $ex) {
            return redirect()->route('photo_gallerys.index')->with(['error' => 'هناك خطأ ما يرجى المحاولة لاحقاً']);
        }
    }

    public function show($id)
    {
        $Photo_galleryShow = Photo_gallery::find($id);
        return view('admin.photo_gallerys.edit', ['Photo_galleryShow' => $Photo_galleryShow]);
    }

    public function update(Photo_gallerysRequest $request, $id)
    {
        try {
            $dataUpdate = Photo_gallery::find($id);

            if (!$dataUpdate) {
                return redirect()->route('photo_gallerys.index')->with(['error' => 'هذه الصورة غير موجودة']);
            }
            $dataUpdate->title = $request->title;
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

            return redirect()->route('photo_gallerys.index')->with(['success' => 'تم تحديث الصورة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('photo_gallerys.index', $id)->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }

    public function destroy($id)
    {
        try {
            $dataDelete = Photo_gallery::find($id);
            if (!$dataDelete) {
                return redirect()->route('photo_gallerys.index')->with(['error' => 'هذه الصورة غير موجودة']);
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
            return redirect()->route('photo_gallerys.index')->with(['success' => 'تم حذف السلايدر بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('photo_gallerys.index')->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }
}
