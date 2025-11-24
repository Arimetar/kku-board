@extends('layout')
@section('title', 'สำหรับแอดมิน')
@section('content')
<div class="p-4 container text-dark-emphasis bg-white rounded-3">
    <div class="container" style="color: #000">
        <div class="d-flex justify-content-between">
            <h3>บล็อกทั้งหมด</h3>
            <!-- filter -->
            <div class="dropdown">
                <button class="btn btn-outline-dark rounded-5 dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    กรองบล็อก
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('admin.filter', 'newer') }}">ใหม่ที่สุด</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.filter', 'older') }}">เก่าที่สุด</a></li>
                </ul>
            </div>
        </div>
    </div><br>


    <!-- content boxes -->
    <div class="row row-cols-1 row-cols-md-2 g-4">
        <!-- content box -->
        @foreach($blogs as $blog)
            <div class="col">
                <div class="card @if($blog->trashed()) bg-light @endif">
                    <!-- ไปหน้า blog -->
                    <a href="{{ route('blog', $blog->id) }}" class="btn text-start blog">
                        <div class="card-body">
                            <!-- title -->
                            <h5 class="card-title text-truncate">
                                @if($blog->trashed())
                                (บล็อกถูกซ่อน)
                                @endif
                                {{$blog->title}}
                            </h5>
                            <!-- username -->
                            <h6 class="card-subtitle mb-2 text-body-secondary">
                                @if($blog->user->usertype == 'admin')
                                    <i>(admin)</i>
                                @endif {{$blog->user->name}}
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