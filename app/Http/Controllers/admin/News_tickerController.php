<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\News_tickerRequest;
use App\Models\News_ticker;
use Illuminate\Http\Request;

class News_tickerController extends Controller
{
    public function index()
    {
        $data = News_ticker::all();
        return view('admin.news_tickers.index', ['data' => $data]);
    }

    public function create()
    {
        return view('admin.news_tickers.create');
    }


    public function store(News_tickerRequest $request)
    {
        try {
            $newsTicker = new News_ticker();
            $newsTicker->title = $request->title;
            $newsTicker->link = $request->link;
            $newsTicker->save();

            return redirect()->route('news_tickers.index')->with(['success' => 'تم إضافة خبر في شريط الاخبار بنجاح.']);
        } catch (\Exception $ex) {
            return redirect()->route('news_tickers.index')->with(['error' => 'هناك خطأ ما يرجى المحاولة لاحقاً']);
        }
    }

    public function show($id)
    {
        $newsShow = News_ticker::find($id);
        return view('admin.news_tickers.edit', ['newsShow' => $newsShow]);
    }

    public function update(News_tickerRequest $request, $id)
    {
        try {
            $dataUpdate = News_ticker::find($id);

            if (!$dataUpdate) {
                return redirect()->route('news_tickers.index')->with(['error' => 'هذا الخبر غير موجود']);
            }
            $dataUpdate->title = $request->title;
            $dataUpdate->link = $request->link;
            $dataUpdate->save();

            return redirect()->route('news_tickers.index')->with(['success' => 'تم تحديث خبر في شريط الاخبار بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('news_tickers.index', $id)->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }

    public function destroy($id)
    {
        try {
            $dataDelete = News_ticker::find($id);
            if (!$dataDelete) {
                return redirect()->route('news_tickers.index')->with(['error' => 'هذا الخبر غير موجود']);
            }
            $dataDelete->delete();
            return redirect()->route('news_tickers.index')->with(['success' => 'تم حذف الخبر بنجاح']);
        } catch (\Exception $ex) {
            return redirect()->route('news_tickers.index')->with(['error' => 'حدث خطأ ما، يرجى المحاولة لاحقاً']);
        }
    }
}
