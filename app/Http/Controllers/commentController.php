<?php

namespace App\Http\Controllers;

use App\Models\Blogs;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

use App\Models\Comments;


class commentController extends Controller
{
    public function addComment(Request $request){
        $vali = $request->validate([
            'comment' => 'required|max:255',  // ตรวจสอบว่าข้อความไม่เกิน 255 ตัวอักษร
        ]);
        if($vali['comment'] == null){ 
            return redirect()->back()->withInput()->withErrors(['comment' => 'ยาวเกิน']);
        }
        $newComment = new Comments;
        $newComment->content = $request->comment;
        $newComment->user_id = $request->user()->id;
        $newComment->blogs_id = $request->blogid;
        $newComment->save();
        return redirect()->route('blog', ['blog_id' => $request->blogid]);
    }

    public function delete($comment_id){
        $comm = Comments::find($comment_id);
        $blog_id = $comm->blogs_id;
        $comm->delete();
        return redirect('/blog/'.$blog_id);
    }

    
}
