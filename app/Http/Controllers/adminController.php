<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\blogController;
use App\Models\Blogs;

class adminController extends Controller
{
    protected $blogController;

    public function __construct(BlogController $blogController)
    {
        $this->blogController = $blogController;
    }

    public function admin()
    {
        $blogs = Blogs::withTrashed()->get(); // Fetching all blogs, including soft-deleted ones
        return view("admin.adminBoard", compact('blogs'));
    }

    public function uploadCategory(Request $request)
    {
        $this->categoryController->createCate($request);
        return redirect('category');
    }

    public function filterBlogs($order)
{
    // ดึงบล็อกตามเวลาที่สร้าง เรียงตามลำดับ
    if ($order == 'newer') {
        $blogs = Blogs::withTrashed()->orderBy('created_at', 'desc')->get();
    } else {
        $blogs = Blogs::withTrashed()->orderBy('created_at', 'asc')->get();
    }

    // เอาบล็อกทีเรียงไปที่ admin
    return view('admin.adminBoard', compact('blogs'));
}

}
;


