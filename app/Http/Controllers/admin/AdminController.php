<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\Models\Countrie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // index
    public function index()
    {
        $data = Admin::with('country')->orderBy('id', 'ASC')->get();
        return view('admin.admins.index', ['data' => $data]);
    }

    // create
    public function create()
    {
        // $countries = Countrie::select('id', 'name')->get();
        // return view('admin.admins.create', ['countries' => $countries]);
        $countries = Countrie::select('id', 'name')
            ->where('status', 1)
            ->get();

        return view('admin.admins.create', ['countries' => $countries]);
    }

    // store
    public function store(AdminRequest $request)
    {


        $counter = Admin::where('email', '=', $request->email)->count();
        if ($counter > 0) {
            return redirect()->back()->with(['error' => 'عفوا البريد الالكتروني موجود من قبل'])->withInput();
        }

        $dataCreate = new Admin();
        $dataCreate->name = $request->name;
        $dataCreate->gender = $request->gender;
        $dataCreate->country_id = $request->country_id;
        $dataCreate->email = $request->email;
        $dataCreate->password = Hash::make($request->password);
        $dataCreate->phone = $request->phone;
        $dataCreate->address = $request->address;
        $dataCreate->status = $request->status;


        if ($request->has('image')) {
            $image = $request->image;
            $ex = strtolower($image->extension());
            $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
            $image->move(public_path('admin/uploaded'), $filename);
            $dataCreate->image = $filename;
        }

        $dataCreate->save();
        return redirect()->route('admin.index')->with(['success' => 'تم اضافة المشرف بنجاح']);
    }

    // show
    public function show($id)
    {
        // $dataEdit = Admin::find($id);
        // $countries = Countrie::select('id', 'name')->get();
        // if (empty($dataEdit)) {
        //     return redirect()->route('admin.index')->with(['error' => 'عفوا ال id مش موجود']);
        // }
        // return view('admin.admins.edit', ['dataEdit' => $dataEdit, 'countries' => $countries]);

        $dataEdit = Admin::find($id);

        if (empty($dataEdit)) {
            return redirect()->route('admin.index')->with(['error' => 'عفوا ال id مش موجود']);
        }

        // هات بس المدن المفعلة
        $countries = Countrie::select('id', 'name')
            ->where('status', 1)
            ->get();

        return view('admin.admins.edit', [
            'dataEdit' => $dataEdit,
            'countries' => $countries
        ]);
    }

    // update
    public function update(AdminRequest $request, $id)
    {
        $counter = Admin::where('email', $request->email)
            ->where('id', '!=', $id)
            ->count();

        if ($counter > 0) {
            return redirect()->back()->with(['error' => 'عفوا البريد الالكتروني موجود من قبل'])->withInput();
        }

        $dataUpdate = Admin::find($id);
        if (empty($dataUpdate)) {
            return redirect()->route('admin.index')->with(['error' => 'عفوا ال id مش موجود']);
        }

        $dataUpdate->name = $request->name;
        $dataUpdate->gender = $request->gender;
        $dataUpdate->country_id = $request->country_id;
        $dataUpdate->email = $request->email;
        if ($request->has('password') && !empty($request->password)) {
            $dataUpdate->password = Hash::make($request->password);
        }
        $dataUpdate->phone = $request->phone;
        $dataUpdate->address = $request->address;
        $dataUpdate->status = $request->status;

        if ($request->has('image')) {
            // حذف الصورة القديمة لو موجودة
            if ($dataUpdate->image && file_exists(public_path('admin/uploaded/' . $dataUpdate->image))) {
                unlink(public_path('admin/uploaded/' . $dataUpdate->image));
            }

            // رفع الصورة الجديدة
            $image = $request->image;
            $ex = strtolower($image->extension());
            $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
            $image->move(public_path('admin/uploaded'), $filename);
            $dataUpdate->image = $filename;
        }

        $dataUpdate->save();
        return redirect()->route('admin.index')->with(['success' => 'تم تعديل بيانات المشرف بنجاح']);
    }

    // destroy
    public function destroy($id)
    {
        $dataDelete = Admin::find($id);
        if (empty($dataDelete)) {
            return redirect()->route('admin.index')->with(['error' => 'عفوا ال id مش موجود']);
        }

        // حذف الصورة القديمة لو موجودة
        if ($dataDelete->image && file_exists(public_path('admin/uploaded/' . $dataDelete->image))) {
            unlink(public_path('admin/uploaded/' . $dataDelete->image));
        }

        $dataDelete->delete();
        return redirect()->route('admin.index')->with(['success' => 'تم حذف المشرف بنجاح']);
    }


    // profile
    public function profile()
    {
        $admin = auth()->guard('admin')->user();
        return view('admin.admins.profile', ['admin' => $admin]);
    }
}
