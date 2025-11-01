<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CountriesRequest;
use App\Models\Countrie;
use Illuminate\Http\Request;

class CountriesController extends Controller
{
    public function index()
    {
        $data = Countrie::all();
        return view('admin.countries.index',[
            'data' => $data
        ]);
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(CountriesRequest $request)
    {
        try {
            $createCountry = new Countrie();
            $createCountry->name = $request->name;
            $createCountry->status = $request->status;
            $createCountry->save();
            return redirect()->route('countries.index')->with(['success' => 'تم إضافة المدينة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('countries.index')->with(['error' => 'حدث خطا ما برجاء المحاوله لاحقاً']);
        }
    }

    public function show($id)
    {
        $editCountry = Countrie::find($id);
        if (!$editCountry) {
            return redirect()->route('countries.index')->with(['error' => 'هذه المدينة غير موجودة']);
        }
        return view('admin.countries.edit',[
            'editCountry' => $editCountry
        ]);
    }

    public function update(CountriesRequest $request, $id)
    {
        try {
            $editCountry = Countrie::find($id);
            if (!$editCountry) {
                return redirect()->route('countries.index')->with(['error' => 'هذه المدينة غير موجودة']);
            }
            $editCountry->name = $request->name;
            $editCountry->status = $request->status;
            $editCountry->save();
            return redirect()->route('countries.index')->with(['success' => 'تم تعديل المدينة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('countries.index')->with(['error' => 'حدث خطا ما برجاء المحاوله لاحقاً']);
        }
    }

    public function destroy($id)
    {
        try {
            $deleteCountry = Countrie::find($id);
            if (!$deleteCountry) {
                return redirect()->route('countries.index')->with(['error' => 'هذه المدينة غير موجودة']);
            }
            $deleteCountry->delete();
            return redirect()->route('countries.index')->with(['success' => 'تم حذف المدينة بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('countries.index')->with(['error' => 'حدث خطا ما برجاء المحاوله لاحقاً']);
        }
    }
}
