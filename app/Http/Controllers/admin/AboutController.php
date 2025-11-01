<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AboutRequest;
use App\Models\About;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $data = About::first();
        return view('admin.about.index', [
            'data' => $data
        ]);
    }

    public function show()
    {
        $dataShowabout = About::first();
        return view('admin.about.edit', [
            'dataShowabout' => $dataShowabout
        ]);
    }

    public function updateAbout(AboutRequest $request)
    {
        $data = About::first();

        if (!$data) {
            $data = new About();
        }

        $data->title = $request->input('title');
        $data->description = $request->input('description');
        $data->meta_title = $request->input('meta_title');
        $data->og_title = $request->input('og_title');
        $data->meta_description = $request->input('meta_description');
        $data->og_description = $request->input('og_description');

        // تحويل المسافات أو الفواصل الغير صحيحة لفواصل صحيحة
        $keywords = $request->input('meta_keywords');
        if ($keywords) {
            $keywords = preg_replace('/\s*,\s*/', ',', trim($keywords));
            $keywords = preg_replace('/\s+/', ',', $keywords);
            $data->meta_keywords = $keywords;
        } else {
            $data->meta_keywords = null;
        }

        // التعامل مع رفع الصورة وحذف القديمة
        // if ($request->hasFile('image')) {
        //     // حذف الصورة القديمة لو موجودة
        //     if (!empty($data->image) && file_exists(public_path('admin/uploaded/' . $data->image))) {
        //         unlink(public_path('admin/uploaded/' . $data->image));
        //     }

        //     $image = $request->file('image');
        //     $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        //     $image->move(public_path('admin/uploaded'), $imageName);
        //     $data->image = $imageName;
        // }


        //  تحديث الصور المتعددة
        if ($request->hasFile('image')) {
            // حذف الصور القديمة من المجلد
            if (!empty($data->image)) {
                $oldGallery = json_decode($data->image, true);
                if (is_array($oldGallery)) {
                    foreach ($oldGallery as $oldImg) {
                        if (File::exists(public_path('admin/uploaded/' . $oldImg))) {
                            File::delete(public_path('admin/uploaded/' . $oldImg));
                        }
                    }
                }
            }

            // رفع الصور الجديدة
            $galleryImages = [];
            foreach ($request->file('image') as $gallery) {
                $ex = strtolower($gallery->getClientOriginalExtension());
                $filename = "arimosoft-gallery-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $gallery->move(public_path('admin/uploaded'), $filename);
                $galleryImages[] = $filename;
            }
            $data->image = json_encode($galleryImages);
        }

        $data->save();

        return redirect()->route('about.index')->with('success', 'تم تحديث صفحة من نحن بنجاح.');
    }
}
