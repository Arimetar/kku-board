<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Polls;
use App\Models\Poll_options;
use App\Models\Poll_votes;



class pollController extends Controller
{

    // สำหรับหน้าแก้ไขบล็อก ()
    // 1. ดึงค่าไปในหน้าแก้ไข blog + poll
    public function update($blog_id){
        //ชั่วคราว
        //$blog = Blogs::find($blog_id);
        $poll = Polls::where('blog_id', $blog_id)->first();
        if($poll != null){
            $poll_opt = Poll_options::where('poll_id', $poll->id)->get();
            //return view('addblog', compact('poll_opt', 'blog'));
            return $poll_opt;
        }else{
            return null;
            //return view('addblog', compact('blog'));
        }
    }
    //  2. อัพเดทลงในฐานข้อมูล (ทำได้แค่เพิ่ม poll ไม่ก็ เพิ่ม option ไม่สามารถแก้ไข poll ได้)
    public function updatePoll(Request $request){
        if($request->opt[0] != null){
            $blog_id = $request->blog_id;
            $poll = Polls::where('blog_id', $blog_id)->first();
            //check if already have poll
            if(isset($request->opt)){
                if($poll != null){ // if yes add an option
                    foreach ($request->opt as $option) {
                        if($option != '' && !is_null($option)){
                            Poll_options::create([
                                'option' => $option, 
                                'poll_id' => $poll->id, 
                            ]);
                        }
                    }
                    return null;
                }else{ // if no create new one
                    $checkPoll = $this->validatePoll($request);
                    if($checkPoll==1){
                        $this->createPoll($request, $request->blog_id);
                        return null;
                    }else{
                        return -1;
                    }

                }
            }
        }
    }
    
    // สำหรับหน้าลบบล็ฮก soft delete poll
    public function deletePoll($blog_id){
        $poll = Polls::where('blog_id', $blog_id)->first();
        if($poll !=null){
            $poll_opt = Poll_options::where('poll_id', $poll->id)->get();
            foreach($poll_opt as $opt){
                $opt->delete();
            }
            $poll->delete();
        }
       //return redirect('/myblogs');
    }

    // กดโหวตในหน้า blogwpoll จะเรียกใช้ vote
    public function vote(Request $request){
        $user_vote = $request->opt;
        $poll_id = Poll_options::where('id', $user_vote)->firstOrFail()->poll_id;
        $user_id = $request->user()->id;
        $already_vote = Poll_votes::where('user_id', $user_id)->where('poll_id', $poll_id)->exists();
        $blog_id = Polls::find($poll_id)->blog_id;
        if($already_vote){
            return redirect('/blog/'.$blog_id)->withErrors(['vote_already'=>'คุณโหวตไปแล้ว']);
        }
        Poll_votes::create([
            'poll_id' => $poll_id,
            'option_id' => $user_vote,
            'user_id' => $request->user()->id,
        ]);
        Poll_options::where('id', $user_vote)->increment('votes_count');
        $this->calVotes($poll_id);
        $total = Polls::find($poll_id)->total_votes;
        //$total = $this->calVote($poll_id);
        $poll_options = Poll_options::where('poll_id', $poll_id)->get();
        return redirect('/blog/'.$blog_id);
        //return redirect()->back()->with('poll_options', $poll_options)->with('user_vote', $user_vote)->with('total', $total)->with('blog_id', $blog_id);
    }

    // คำนวณผลโหวต + เปอร์เซ็นต์ของแต่ละตัวเลือก เซฟค่าลงตาราง
    public function calVotes($poll_id){
        $options = Poll_options::where('poll_id', $poll_id)->get();
        $poll = Polls::find($poll_id);
        $total_votes = $options->sum('votes_count');
        $poll->total_votes = $total_votes;
        $poll->save();
        foreach($options as $opt){
            $per = ($total_votes > 0) ? round($opt->votes_count / $total_votes * 100) : 0;
            $opt->percentage = $per;
            $opt->save();
        }
    }
    //
    public function displayPoll($blog_id){
        $poll = Polls::where('blog_id', $blog_id)->first();
        if($poll != null){  //  เช็คว่ามีโพลล์อยู่ไหม 
            $poll_id = $poll->id;
            $user_id = Auth::id();
            $user_vote_opt = Poll_votes::where('user_id', $user_id)->where('poll_id', $poll_id)->first();
            $poll_options = Poll_options::where('poll_id', $poll_id)->get();
            /*
            if(Auth::guest()){ // เช็คว่าใช่ guest ไหม
                return [$poll_options, $total, null];
            }else{
                if($user_vote_opt == null){ // user ยังไม่เคยโหวต
                    return [$poll_options, $total, null];
                }else{                  // user เคยโหวตแล้ว
                    $user_vote = $user_vote_opt->option_id;
                    return [$poll_options, $total, $user_vote];
                }
            }*/
            if($user_vote_opt == null){ // user ยังไม่เคยโหวต
                return [$poll_options, null];
            }else{                  // user เคยโหวตแล้ว
                $user_vote = $user_vote_opt->option_id;
                return [$poll_options, $user_vote];
            }
        }else{
            return null;
        }
    }
    /*
    // สำหรับหน้าแสดงผลโพลล์
    // 1. ฟังก์ชันคำนวณผลโหวตทั้งหมดของโพลล์และผลโหวต (%) ของแต่ละตัวเลือก
    public function calVote($poll_id){
        $opts = Poll_options::where('poll_id', $poll_id)->get();
        $total = $opts->sum('votes_count');
        foreach($opts as $opt){
            $per = ($total > 0)? round($opt->votes_count/$total * 100): 0;
            $opt->percentage = $per;
            $opt->save();
        }
        return $total;
    }
    
    // ดึงโพลล์ไปเพื่อแสดงผล
    public function getPoll($blog_id){
        $blog = Blogs::find($blog_id);
        $poll = Polls::where('blog_id', $blog_id)->first();
        if($poll != null){
            //ถ้ามีโพลล์เช็คว่าเป็นคนล็อกอินเปล่า
            $poll_id = $poll->id;
            $user = Auth::id();
            $userV = Poll_votes::where('user_id', $user)->where('poll_id', $poll_id)->first();
            if ($userV != null){ //โหวตแล้วจะขึ้นผลลัพธ์ที่ตัวเองโหวต
                $user_vote = $userV->option_id;
                $poll_options = Poll_options::where('poll_id', $poll_id)->get();
                $this->calVotes($poll_id);
                $total = Polls::find($poll_id)->total_votes;                
                return view('blog', compact('blog', 'poll_options', 'user_vote', 'total'))->with('blog_id', $blog_id);
                //return view('blog')->with('poll_options', $poll_options)->with('user_vote', $user_vote)->with('total', $total);
            
            }elseif(Auth::guest()){ //เช็คว่าเป็นผู้เยี่ยมชมหรือเปล่า
                // ถ้าใช่จะไม่มีการส่ง user_vote ไป
                $poll_options = Poll_options::where('poll_id', $poll_id)->get();
                $this->calVotes($poll_id);
                $total = Polls::find($poll_id)->total_votes;
                return view('blog', compact('blog', 'poll_options', 'total'))->with('blog_id', $blog_id);
                //return view('blog')->with('poll_options', $poll_options)->with('total', $total);
            
            }else{ //เช็คว่าผู้ใช้โหวตโพลล์นี้ไปยัง ถ้ายังจะมีให้โหวต
                $poll_opt = Poll_options::where('poll_id', $poll_id)->get();
                return view('blog', compact('blog', 'poll_opt', 'poll_id' ,'blog_id'))->with('blog_id', $blog_id);
                
                //return view('blog',compact('poll_opt', 'poll_id', 'blog_id'));
            }
        }else{
            return view('blog', compact('blog'))->with('blog_id', $blog_id);
        }
    }
    */
    
    /*
    public function addPoll(Request $request){
        $checkPoll = $this->validatePoll($request);
        if($checkPoll == 1){

        }
        
        $validatedData = $request->validate([
            'opt' => 'required|array' 
        ]);

        $filledOptions = array_filter($validatedData['opt'], function ($option) {
            return !is_null($option) && $option !== '';
        });

        if(count($filledOptions)>1){
            $blog = Blogs::create([
                'title' => $request->title,
                'content' => $request->textarea,
                'user_id' => $request->user()->blog_id,
                'category' => $request->category
            ]);
            
            $poll = Polls::create([
                'blog_id' => $blog->blog_id
            ]);
            foreach ($validatedData['opt'] as $option) {
                if($option != '' && !is_null($option)){
                    Poll_options::create([
                        'option' => $option, 
                        'poll_id' => $poll->blog_id, 
                    ]);
                }
            }
        }else if(count($filledOptions)==1){
            return redirect()->back()->withInput()->withErrors(['opt' => 'กรุณากรอกตัวเลือกอย่างน้อย 2 ตัวเลือก']);
        }

        return redirect('/myblog');
        

    }
    */
    
    // สำหรับหน้า addblog
    // 1. ตรวจสอบว่ามีการส่งข้อมูลมาที่โพลล์มั้ย ถ้ามี ส่งมามากกว่า 1 ตัวเลือกหรือเปล่า
    public function validatePoll(Request $request){
        $validatedData = $request->validate([
            'opt' => 'required|array|max:255' 
        ],[
            'opt.max' => 'ตัวเลือกต้องมีความยาวไม่เกิน 255 ตัวอักษร'
        ]);

        $filledOptions = array_filter($validatedData['opt'], function ($option) {
            return !is_null($option) && $option !== '';
        });
        if(count($filledOptions)>1){
            // ถ้ามากกว่า 1 ตัวเลือก ผ่าน คืนค่า 1
            return 1;
        }elseif(count($filledOptions)==1){ 
            // ถ้าส่งแค่หนึ่งตัวเลือกคืนค่า -1 
            return -1;
        }else{
            // ถ้าไม่มีการส่งค่าอะไรเลยคืนค่า 0
            return 0;
        }
    }
    // 2. สร้างโพลล์
    public function createPoll(Request $request, $blog_id){
        $poll = Polls::create([
            'blog_id' => $blog_id
        ]);
        foreach ($request->opt as $option) {
            if($option != '' && !is_null($option)){
                Poll_options::create([
                    'option' => $option, 
                    'poll_id' => $poll->id, 
                ]);
            }
        }
    }
    

}
