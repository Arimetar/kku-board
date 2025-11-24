<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Blogs;
use App\Models\Comments;
use App\Http\Controllers\pollController;
use App\Http\Controllers\categoryController;
use Illuminate\Support\Facades\Redis;

class blogController extends Controller
{   
    protected $pollController;

    public function __construct(PollController $pollController)
    {
        $this->pollController = $pollController;
    }

    function home()
    {
        $norm_blogs = Blogs::whereNull('deleted_at')->get(); // เอาแค่บล็อกที่ไม่โดนซ่อน
        $blogs = Blogs::orderByDesc('id')->get();
        return view('home', compact('blogs', 'norm_blogs'));
    }


    public function blog($blog_id)
    {

        $blog = Blogs::withTrashed()->find($blog_id);

        if (!$blog) {
            return redirect()->route('blog')->with('ไม่พบบล็อก.');
        }
        // เช็คว่าบล็อก soft deletes มั้ย และเป็น user ธรรมดา และไม่ใช่เจ้าของบล็อก
        if ($blog->trashed() && Auth::user()->usertype == 'user' && $blog->user_id != Auth::user()->id) {
            return abort(404);
        }

        $dataPoll = $this->pollController->displayPoll($blog_id);
        $comments = Comments::where('blogs_id', $blog_id)->orderBy('created_at', 'DESC')->get();

        if ($dataPoll != null) {
            $poll_options = $dataPoll[0];
            $user_vote = $dataPoll[1];
            if ($user_vote == null) {
                return view('blog', compact('blog', 'poll_options', 'comments'));
            } else {
                return view('blog', compact('blog', 'poll_options', 'user_vote', 'comments'));
            }
        } else {
            return view('blog', compact('blog', 'comments'));
        }
    }

    public function myblog()
    {
        $user_id = Auth::id();
        $blogs = Blogs::withTrashed()
            ->where('user_id', $user_id)
            ->get();

        return view('myblogs', compact('blogs'));
    }


    public function delete($blog_id)
    {
        //หาบล็อก รวมถึงบล็อกที่ถูกซ่อนด้วย
        $blog = Blogs::withTrashed()->find($blog_id);

        if (!$blog) {
            return redirect('/myblogs')->with('error', 'ไม่พบบล็อกนี้');
        }

        $this->pollController->deletePoll($blog_id);

        //ลบออกจาก database 
        $blog->forceDelete();

        return redirect('/myblogs')->with('success', 'บล็อกถูกลบเรียบร้อย');
    }

    public function hideBlog(Request $request, $blog_id)
    {
        $blog = Blogs::find($blog_id);
        if ($blog) {
            $blog->delete();
            $blog->hidden_reason = $request->hide_reason;
            $blog->admin_comment = $request->admin_comment;
            $blog->save();
            return redirect()->route('admin')->with('success', 'ซ่อนบล็อกเรียบร้อย');
        }
        return redirect()->route('admin')->with('error', 'ไม่พบบล็อกนี้');
    }


    public function editBlog($blog_id)
    {
        $blog = Blogs::find($blog_id);
        $poll_opt = $this->pollController->update($blog_id);
        if ($poll_opt != null) {
            return view("addblog", compact('blog', 'poll_opt'));
        } else {
            return view("addblog", compact('blog'));
        }
    }

    public function updateBlog(Request $request)
    {
        $this->validateData($request);
        $updateBlog = Blogs::find($request->blog_id);
        $updateBlog->title = $request->title;
        $updateBlog->content = $request->textarea;
        $updateBlog->save();
        $checkPoll = $this->pollController->updatePoll($request);
        if ($checkPoll == -1) {
            return redirect()->back()->withInput()->withErrors(['opt' => 'กรุณากรอกตัวเลือกอย่างน้อย 2 ตัวเลือก']);
        }
        return redirect('/blog/' . $updateBlog->id);
        ;
    }

    // สำหรับหน้า add blog
    public function createBlog(Request $request)
    {
        $checkPoll = $this->pollController->validatePoll($request);
        if ($checkPoll == -1) {
            return redirect()->back()->withInput()->withErrors(['opt' => 'กรุณากรอกตัวเลือกอย่างน้อย 2 ตัวเลือก']);
        } else {
            $this->validateData($request);
            $blog = Blogs::create([
                'title' => $request->title,
                'content' => $request->textarea,
                'user_id' => $request->user()->id,
                'category' => $request->category
            ]);
            $request->validate([
                'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // max size 2MB
            ], [
                'image' => 'ไฟล์รูปภาพของคุณต้องมีขนาดไม่เกิน 2MB' //.max' => 'ขนาดของรูปภาพต้องไม่เกิน 2MB'
            ]);
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('images', 'public');
                $blog->image = $imagePath;
                $blog->save();
            }


            $blog_id = $blog->id;
            if ($checkPoll == 1) {
                $this->pollController->createPoll($request, $blog_id);
            }
            return redirect('/blog/' . $blog_id);
        }

    }

    public function search(Request $request)
    {
        $search_blogs = Blogs::where('title', 'like', '%' . $request->search . '%')->get();
        $search_word = $request->search;
        return view('results', compact('search_blogs', 'search_word'));
    }

    public function validateData(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'textarea' => 'required|max:1000',
        ],[
            'title.max' => 'ชื่อบล็อกของคุณต้องไม่ยาวเกิน 255 ตัวอักษร',
            'textarea.max' => 'เนื้อหาบล็อกของคุณต้องไม่ยาวเกิน 1000 ตัวอักษร',
        ]);
    }

    public function allBlog()
    {
        $blogs = Blogs::all();
        return $blogs;
    }

}
