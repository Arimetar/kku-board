@extends('layout')
@section('title', $blog->title)
@section('content')
<!-- blog box -->
<div class="p-5 w-75 container text-dark-emphasis bg-white rounded-3" style="margin-top:130px; margin-bottom:50px">
    <!-- title -->
    <div class="container" style="color: #000">
        <div class="d-flex justify-content-between ">
            <h3>{{ $blog->title }}</h3>
            <!-- manage my blog -->
            @if(Auth::id() == $blog->user_id)
                    <div class="dropdown">
                        <button class="btn btn-outline-dark rounded-5 dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            จัดการบล็อก
                        </button>
                        <ul class="dropdown-menu">
                            @if(!$blog->trashed())
                                <li><a class="dropdown-item" href="{{route('editBlog', ['blog_id' => $blog->id])}}">แก้ไขบล็อก</a>
                                </li>
                                <li><a class="dropdown-item" href="{{route('deleteBlog', ['blog_id' => $blog->id])}}"
                                        onclick="return confirm('ยืนยันที่จะลบบล็อกของคุณใช่หรือไม่')">ลบบล็อก</a>
                                </li>
                            @else
                                <li><a class="dropdown-item" href="{{route('deleteBlog', ['blog_id' => $blog->id])}}"
                                        onclick="return confirm('ยืนยันที่จะลบบล็อกของคุณใช่หรือไม่')">ลบบล็อก</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            @endif
    </div>
    <!-- Admin hide blog button-->
    @if(Auth::user() && Auth::user()->usertype == 'admin' && Auth::id() !== $blog->user_id)
        @if(!$blog->trashed()) <!-- แสดงปุ่มนี้ต่อเมื่อ blog ไม่ได้ hidden (ไม่ได้โดน softdeletes) -->
            <div class="d-flex">
                <button type="button" class="btn btn-outline-dark rounded-5 ms-auto" data-bs-toggle="modal"
                    data-bs-target="#hideBlogModal">ซ่อนบล็อกนี้</button>
            </div>
        @endif

        <!-- Hide Blog Modal -->
        <div class="modal fade" id="hideBlogModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="hideBlogModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="hideBlogModalLabel">ทำไมถึงต้องการที่จะซ่อนบล็อกนี้?</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.hideBlog', $blog->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hide_reason" value="เนื้อหารุนแรง"
                                    id="reason1" required>
                                <label class="form-check-label" for="reason1">
                                    เนื้อหามีความรุนแรง
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hide_reason" value="โป๊เปลือย"
                                    id="reason2">
                                <label class="form-check-label" for="reason2">
                                    มีเนื้อหาที่อนาจารหรือมีภาพโป๊เปลือย
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hide_reason" value="ทำร้ายตัวเอง"
                                    id="reason3">
                                <label class="form-check-label" for="reason3">
                                    มีเนื้อหาที่เกี่ยวกับการทำร้ายตนเองหรือฆ่าตัวตาย
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hide_reason" value="คุกคาม" id="reason4">
                                <label class="form-check-label" for="reason4">
                                    เนื้อหามีการคุกคามหรือแสดงเกลียดชัง
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hide_reason" value="สแปม" id="reason4">
                                <label class="form-check-label" for="reason4">
                                    สแปม
                                </label>
                            </div>
                            <div class="form-group mt-3">
                                <label for="admin_comment">คำอธิบายเพิ่มเติม:</label>
                                <textarea class="form-control" name="admin_comment" id="admin_comment" rows="3"
                                    placeholder="อธิบายเพิ่มเติม"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-dark rounded-5"
                                data-bs-dismiss="modal">ยกเลิก</button>
                            <button type="submit" class="btn btn-dark rounded-5">ยืนยัน</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- category -->
    <div></div>
    <a href="{{route('blog_category', ['category_id' => $blog->category])}}">
        <button class="btn btn-dark w-25 rounded-5 " type="button">
            <h5>{{ $blog->cate_name->option }}</h5>
        </button>
    </a>
    <br><br>

    <!-- content -->
    <p class="lead">{!! nl2br($blog->content) !!}</p>
    <!-- nl2br = new line to br !!!!! -->

    <!-- picture -->
    <div class="d-flex justify-content-between">
        <!-- picture -->
        @if(isset($blog->image))
        <div class="w-50 me-4">
            <img class="img-fluid rounded-3" src="{{ asset('storage/' . $blog->image) }}" >
        </div>
        @endif
        <!-- poll -->
        @if(isset($poll_options))
            <div class="w-50">
                <ul class="list-group">

                    <!-- option after -->
                    @if(isset($user_vote) || Auth::guest()) <!-- ผู้ใช้เป็น guest หรือ เคยโหวตมาแล้ว -->
                        @foreach ($poll_options as $opt)
                            <li
                                class="list-group-item list-group-item-light @if(Auth::user())@if ($opt->id == $user_vote) active @endif @endif">
                                <div class="d-flex justify-content-between">
                                    <p>{{$opt->option}}</p>
                                    <p>{{$opt->percentage}}%</p>
                                </div>
                                <div class="progress" role="progressbar" aria-label="Success example" aria-valuenow="25"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-dark" style="width: {{$opt->percentage}}%"></div>
                                </div>
                            </li>
                        @endforeach
                        <li class="list-group-item list-group-item-light">
                            <div class="d-flex justify-content-between">
                                <p>{{$opt->poll->total_votes}} โหวต</p>
                                @if ($errors->has('vote_already'))
                                    <small class="text-danger">{{$errors->first('vote_already')}}</small>
                                @endif
                            </div>
                        </li>

                        <!-- option before -->
                    @else <!-- ถ้าผู้ใช้ยังไม่โหวต -->
                        <form method="POST" action="/vote">
                            @csrf
                            @foreach ($poll_options as $opt)
                                <li class="list-group-item list-group-item-light">
                                    <input class="form-check-input" type="radio" name="opt" value="{{$opt->id}}" required>
                                    <label class="form-check-label" for="a">
                                        {{$opt->option}}
                                    </label>
                                </li>
                            @endforeach

                            <li class="list-group-item list-group-item-light text-center">
                                <button class="btn btn-dark w-75" type="submit" name="vote" id="">โหวต</button>
                            </li>
                        </form>
                    @endif
                </ul>
            </div>
        @endif
    </div>
    <!-- username & upload date -->
    <br>
    <p>@if($blog->user->usertype == 'admin')<i>(admin)</i>@endif
        {{ $blog->user->name }} - {{ $blog->created_at->format('d/m/Y') }}
        @if($blog->created_at != $blog->updated_at)<i> (แก้ไขล่าสุด {{$blog->updated_at->format('d/m/Y')}})</i>@endif
    </p>

    <!-- add comment -->
    <form action="{{route('addComment')}}" method="post">
        @csrf
        <ul class="list-group">
            <li class="list-group-item">
                <textarea name="comment" type="text" id="message" class="form-control"
                    placeholder="แสดงความคิดเห็นของคุณ" required>{{old('comment')}}</textarea>
                @if ($errors->has('comment'))
                    <small class="text-danger">ความคิดเห็นของคุณต้องยาวไม่เกิน 255 ตัวอักษร</small>
                @endif
                <input name="blogid" type="hidden" value=' {{ $blog->id }} '>
            </li>
            <li class="list-group-item">
                <div class="text-end">
                    @if(Auth::user())
                        <input type="submit" class="btn btn-outline-dark rounded-5" value="แสดงความคิดเห็น">
                    @else
                        <a href="{{route('login')}}"><input type="button" class="btn btn-outline-dark rounded-5"
                                value="แสดงความคิดเห็น"></a>
                    @endif
                </div>
            </li>
        </ul>
    </form>
    <br>
    <!-- comments -->
    <ul class="list-group list-group-flush ">
        <p class="lead">
            @if(count($comments) == 0)
                ยังไม่มีความคิดเห็น!
            @else
            ความคิดเห็นทั้งหมด {{count($comments)}} รายการ
            @endempty
        </p>
        <!-- comment -->
        @foreach($comments as $comment)
            <li class="list-group-item ">
                @if($comment->user_id == Auth::id())
                    <div class="dropdown" style="float:right; ">
                        <button style="border: 0px;" class="btn btn-light dropdown-toggle bg-white" id="dropdownMenuButton"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <!-- Three Dots Icon (Ellipsis) -->
                            &#x22EE;
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="{{route('deleteComment', ['comment_id' => $comment->id])}}"
                                    onclick="return confirm('ยืนยันที่จะลบความคิดเห็นของคุณใช่หรือไม่')">ลบความคิดเห็น</a></li>
                        </ul>
                    </div>
                @endif
                <!-- content -->
                <p class="lead">{!! nl2br(e($comment->content)) !!}</p>
                <!-- username & upload date-->
                <p>@if($blog->user->usertype == 'admin')<i>(admin)</i>@endif
                {{ $comment->user->name }} - {{ $comment->created_at->format('d/m/Y') }}
                    @if($comment->created_at != $comment->updated_at)
                        <i>(แก้ไขล่าสุด {{ $comment->updated_at->format('d/m/Y') }})</i>
                    @endif
                </p>
            </li>
        @endforeach
    </ul>

</div>
@endsection