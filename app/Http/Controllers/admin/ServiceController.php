<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicesRequest;
use App\Models\Service;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $dataServices = Service::all();
        return view('admin.services.index', [
            'dataServices' => $dataServices
        ]);
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(ServicesRequest $request)
    {
        try {
            $dataCreate = new Service();
            $dataCreate->title = $request->title;
            $dataCreate->link_title = $request->link_title;
            $dataCreate->whatsapp_number = $request->whatsapp_number;
            $dataCreate->description = $request->description;
            $dataCreate->meta_title = $request->meta_title;
            $dataCreate->og_title = $request->og_title;
            $dataCreate->meta_description = $request->meta_description;
            $dataCreate->og_description = $request->og_description;
            $dataCreate->meta_keywords = $request->meta_keywords;

            if ($request->has('image_icon')) {
                $image_icon = $request->image_icon;
                $ex = strtolower($image_icon->extension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image_icon->move(public_path('admin/uploaded'), $filename);
                $dataCreate->image_icon = $filename;
            }

            if ($request->has('image')) {
                $image = $request->image;
                $ex = strtolower($image->extension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image->move(public_path('admin/uploaded'), $filename);
                $dataCreate->image = $filename;
            }
            $dataCreate->save();
            return redirect()->route('services.index')->with(['success' => 'تم إضافة الخدمة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('services.create')->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }

    public function show($id)
    {
        $showService = Service::find($id);
        if (!$showService) {
            return redirect()->route('services.index')->with(['error' => 'هذه الخدمة غير موجودة']);
        }
        return view('admin.services.edit', [
            'showService' => $showService
        ]);
    }

    public function update(ServicesRequest $request, $id)
    {
        try {
            $dataUpdate = Service::find($id);

            if (!$dataUpdate) {
                return redirect()->route('services.index')->with(['error' => 'هذه الخدمة غير موجودة']);
            }

            $dataUpdate->title = $request->title;
            $dataUpdate->link_title = $request->link_title;
            $dataUpdate->whatsapp_number = $request->whatsapp_number;
            $dataUpdate->description = $request->description;
            $dataUpdate->meta_title = $request->meta_title;
            $dataUpdate->og_title = $request->og_title;
            $dataUpdate->meta_description = $request->meta_description;
            $dataUpdate->og_description = $request->og_description;
            $dataUpdate->meta_keywords = $request->meta_keywords;

            // ✅ حذف الصورة القديمة قبل رفع الجديدة (icon)
            if ($request->hasFile('image_icon')) {
                if ($dataUpdate->image_icon && File::exists(public_path('admin/uploaded/' . $dataUpdate->image_icon))) {
                    File::delete(public_path('admin/uploaded/' . $dataUpdate->image_icon));
                }

                $image_icon = $request->file('image_icon');
                $ex = strtolower($image_icon->getClientOriginalExtension());
                $filename = "arimosoft-icon-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image_icon->move(public_path('admin/uploaded'), $filename);
                $dataUpdate->image_icon = $filename;
            }

            // ✅ حذف الصورة القديمة قبل رفع الجديدة (image)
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

            return redirect()->route('services.index')->with(['success' => 'تم تحديث الخدمة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('services.show', $id)->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }

    public function destroy($id)
    {
        try {
            $dataDelete = Service::find($id);
            if (!$dataDelete) {
                return redirect()->route('services.index')->with(['error' => 'هذه الخدمة غير موجودة']);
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
            return redirect()->route('services.index')->with(['success' => 'تم حذف الخدمة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('services.index')->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }
}
