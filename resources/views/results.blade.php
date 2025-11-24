@extends('layout')
<!-- SEARCH -->
@if(isset($search_blogs))
    @section('title', 'ผลการค้นหา ' . $search_word)
    @section('content')
    <div class="p-4 container text-dark-emphasis bg-white rounded-3">
        <div class="container" style="color: #000">
            @if(count($search_blogs) == 0)
                <div class="alert alert-danger text-center">
                    <h3>ไม่พบชื่อบล็อกที่ตรงกับ '{{$search_word}}'</h3>
                </div>
                <br>
            @else
                <h3>ผลลัพธ์จาก '{{$search_word}}'</h3>
                <p> ทั้งหมด {{count($search_blogs)}} บล็อก</p>
                <br>
            @endif
        </div>
        <!-- content boxes -->
        <div class="row row-cols-1 row-cols-md-2 g-4">
            @foreach($search_blogs as $blog)
                <!-- content box -->
                <div class="col">
                    <div class="card">
                        <!--  -->
                        <a href="{{route('blog', ['blog_id' => $blog->id])}}" class="btn text-start blog">
                            <div class="card-body">
                                <!-- title -->
                                <h5 class="card-title text-truncate">
                                    {{$blog->title}}
                                </h5>
                                <!-- username -->
                                <h6 class="card-subtitle mb-2 text-body-secondary">
                                    @if($blog->user->usertype == 'admin')<i>(admin)</i>@endif {{$blog->user->name}}
                                </h6>
                                <div class="d-flex flex-row justify-content-between">
                                    <!-- category -->
                                    <span class="badge text-bg-dark rounded-pill">{{$blog->cate_name->option}}</span>
                                    <!-- comment number-->
                                    <div class="icon-link">
                                        <img src="/images/comment-alt.png" alt="" width="16" height="16">
                                        {{count($blog->comments)}}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

<!-- CATEGORY -->
@elseif(isset($blogs_category))
    @if($blogs_category == null)
        @section('title', 'หมวดหมู่ ' . $blogs_category-> option)
    @endif
    @section('title', 'หมวดหมู่ ' . $blogs_category->option)
    @section('content')
    <div class="p-4 container text-dark-emphasis bg-white rounded-3" style="margin-bottom:50px">
        <div class="container" style="color: #000">
            <h3>หมวดหมู่{{$blogs_category->option}}</h3>
            <p>ทั้งหมด {{count($blogs_category->blog)}} บล็อก</p><br>
        </div>
        <!-- content boxes -->
        <div class="row row-cols-1 row-cols-md-2 g-4">
            @foreach($blogs_category->blog as $blog)
                <!-- content box -->
                <div class="col">
                    <div class="card">
                        <!--  -->
                        <a href="{{route('blog', ['blog_id' => $blog->id])}}" class="btn text-start blog">
                            <div class="card-body">
                                <!-- title -->
                                <h5 class="card-title text-truncate">
                                    {{$blog->title}}
                                </h5>
                                <!-- username -->
                                <h6 class="card-subtitle mb-2 text-body-secondary">
                                    @if($blog->user->usertype == 'admin')<i>(admin)</i>@endif {{$blog->user->name}}
                                </h6>
                                <div class="d-flex flex-row justify-content-between">
                                    <!-- category -->
                                    <span class="badge text-bg-dark rounded-pill">{{$blog->cate_name->option}}</span>
                                    <!-- comment number-->
                                    <div class="icon-link">
                                        <img src="/images/comment-alt.png" alt="" width="16" height="16">
                                        {{count($blog->comments)}}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection