@extends('layout')
@section('title', 'หน้าหลัก')
@section('content')
<div class="p-4 container text-dark-emphasis bg-white rounded-3" style="margin-bottom:50px">
    @if($errors->has('bruh'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{$errors->first('bruh')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container" style="color: #000">
        <h3>บล็อกล่าสุด</h3><br>
    </div>
    <!-- content boxes -->
    <div class="row row-cols-1 row-cols-md-2 g-4">
        @foreach($blogs->take(6) as $blog)
            <!-- content box -->
            <div class="col">
                <div class="card">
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

<div class="p-4 container text-dark-emphasis bg-white rounded-3">
    <div class="container" style="color: #000">
        <h3>บล็อกยอดนิยม</h3><br>
    </div>
    <!-- content boxes -->
    <div class="row row-cols-1 row-cols-md-2 g-4">
        @php
            $popularBlogs = $blogs->sortByDesc(function($blog) {
                return count($blog->comments);
            })->take(6);
        @endphp
        @foreach($popularBlogs as $blog)
            <!-- content box -->
            <div class="col">
                <div class="card">
                    <a href="{{route('blog', ['blog_id' => $blog->id])}}" class="btn text-start blog">
                        <div class="card-body">
                            <!-- title -->
                            <h5 class="card-title text-truncate">
                                {{$blog->title}}
                            </h5>
                            <!-- username -->
                            <h6 class="card-subtitle mb-2 text-body-secondary">
                                {{$blog->user->name}}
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
@endsection
