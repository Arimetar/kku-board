<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Categories;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function createCate(Request $request){
       
        $request->validate([
            'cate' => 'required|string|max:255',
        ]);
    
        // Create the category with the authenticated user's ID as creator_id
        Categories::create([
            'option' => $request->cate,
            'creator_id' => Auth::id()
        ]);
    
        return redirect()->route('upload_category')->with('success', 'เพิ่มหมวดหมู่เรียบร้อย!');
    }
    
    public function add(){
        $category = Categories::all();
        return view('addblog', compact('category'));
    }
    public function showCategory(){
        $categories = Categories::all();
        return view('category', compact('categories'));
    }
    public function showBlog($category_id){
        $blogs_category = Categories::find($category_id);
        return view('results', compact('blogs_category'));
    }
}
