<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsRequest;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function settings()
    {
        $data = DB::table('settings')->first();
        return view('admin.settings.index', compact('data'));
    }

    public function show()
    {
        $dataShow = DB::table('settings')->first();
        return view('admin.settings.edit', compact('dataShow'));
    }

    public function updateSettings(SettingsRequest $request)
    {
        try {
            $dataUpdate = DB::table('settings')->first();

            if (!$dataUpdate) {
                return redirect()->route('settings.index')->with(['error' => 'هذه البيانات غير موجودة']);
            }

            $updateData = [
                'meta_title'       => $request->meta_title,
                'og_title'         => $request->og_title,
                'meta_description' => $request->meta_description,
                'og_description'   => $request->og_description,
                'meta_keywords'    => $request->meta_keywords,
                'facebook'         => $request->facebook,
                'twitter'          => $request->twitter,
                'instagram'        => $request->instagram,
                'linkedin'         => $request->linkedin,
                'youtube'          => $request->youtube,
                'phone'            => $request->phone,
                'email'            => $request->email,
                'status'           => $request->status,
                'updated_at'       => now(),
            ];

            // ✅ حذف اللوجو القديم ورفع الجديد
            if ($request->hasFile('logo')) {
                if (!empty($dataUpdate->logo) && file_exists(public_path('admin/uploaded/' . $dataUpdate->logo))) {
                    unlink(public_path('admin/uploaded/' . $dataUpdate->logo));
                }

                $logo = $request->file('logo');
                $filename = 'arimosoft-logo-' . time() . '.' . $logo->extension();
                $logo->move(public_path('admin/uploaded'), $filename);
                $updateData['logo'] = $filename;
            }

            // ✅ حذف الفافيكون القديم ورفع الجديد
            if ($request->hasFile('favicon')) {
                if (!empty($dataUpdate->favicon) && file_exists(public_path('admin/uploaded/' . $dataUpdate->favicon))) {
                    unlink(public_path('admin/uploaded/' . $dataUpdate->favicon));
                }

                $favicon = $request->file('favicon');
                $filename = 'arimosoft-favicon-' . time() . '.' . $favicon->extension();
                $favicon->move(public_path('admin/uploaded'), $filename);
                $updateData['favicon'] = $filename;
            }


            DB::table('settings')->update($updateData);

            return redirect()->route('settings.index')->with(['success' => 'تم تعديل البيانات بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('settings.index')->with(['error' => 'حدث خطأ ما، برجاء المحاولة لاحقاً.']);
        }
    }
}
