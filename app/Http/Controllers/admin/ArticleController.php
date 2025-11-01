<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('admin.articles.index', ['articles' => $articles]);
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(ArticleRequest $request)
    {
        try {
            $NewArticle = new Article();
            $NewArticle->title = $request->title;
            $NewArticle->link_title = $request->link_title;
            $NewArticle->description = $request->description;
            $NewArticle->views = 0;
            $NewArticle->meta_title = $request->meta_title;
            $NewArticle->og_title = $request->og_title;
            $NewArticle->meta_description = $request->meta_description;
            $NewArticle->og_description = $request->og_description;
            $keywords = $request->input('meta_keywords');
            if ($keywords) {
                $keywords = preg_replace('/\s*,\s*/', ',', trim($keywords));
                $keywords = preg_replace('/\s+/', ',', $keywords);
                $NewArticle->meta_keywords = $keywords;
            } else {
                $NewArticle->meta_keywords = null;
            }

            if ($request->has('image')) {
                $image = $request->image;
                $ex = strtolower($image->extension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image->move(public_path('admin/uploaded'), $filename);
                $NewArticle->image = $filename;
            }

            $NewArticle->save();

            return redirect()->route('articles.index')->with(['success' => 'تم إضافة المقالة بنجاح']);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء إضافة المقالة: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return redirect()->route('articles.index')->with(['error' => 'المقالة غير موجودة']);
        }
        return view('admin.articles.edit', ['article' => $article]);
    }

    public function update(ArticleRequest $request, $id)
    {
        try {
            $article = Article::find($id);
            if (!$article) {
                return redirect()->route('articles.index')->with(['error' => 'المقالة غير موجودة']);
            }

            $article->title = $request->title;
            $article->link_title = $request->link_title;
            $article->description = $request->description;
            $article->meta_title = $request->meta_title;
            $article->og_title = $request->og_title;
            $article->meta_description = $request->meta_description;
            $article->og_description = $request->og_description;
            $keywords = $request->input('meta_keywords');
            if ($keywords) {
                $keywords = preg_replace('/\s*,\s*/', ',', trim($keywords));
                $keywords = preg_replace('/\s+/', ',', $keywords);
                $article->meta_keywords = $keywords;
            } else {
                $article->meta_keywords = null;
            }

            if ($request->has('image')) {
                // Delete old image if exists
                if ($article->image && file_exists(public_path('admin/uploaded/' . $article->image))) {
                    unlink(public_path('admin/uploaded/' . $article->image));
                }
                $image = $request->image;
                $ex = strtolower($image->extension());
                $filename = "arimosoft-" . time() . rand(1, 1000) . "-" . date('d-m-Y') . "." . $ex;
                $image->move(public_path('admin/uploaded'), $filename);
                $article->image = $filename;
            }

            $article->save();

            return redirect()->route('articles.index')->with(['success' => 'تم تحديث المقالة بنجاح']);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء تحديث المقالة: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $article = Article::find($id);
            if (!$article) {
                return redirect()->route('articles.index')->with(['error' => 'المقالة غير موجودة']);
            }

            // Delete image if exists
            if ($article->image && file_exists(public_path('admin/uploaded/' . $article->image))) {
                unlink(public_path('admin/uploaded/' . $article->image));
            }

            $article->delete();

            return redirect()->route('articles.index')->with(['success' => 'تم حذف المقالة بنجاح']);
        } catch (\Exception $e) {
            return redirect()->route('articles.index')->with(['error' => 'حدث خطأ أثناء حذف المقالة: ' . $e->getMessage()]);
        }
    }
}
