@extends('layout')
@section('title', 'หมวดหมู่')
@section('content')
<div class="p-4 container text-dark-emphasis bg-white rounded-3" style="margin-bottom:50px">
    <div class="container" style="color: #000">
        <div class="d-flex justify-content-between">
            <!-- H3 -->
            <h3>หมวดหมู่ทั้งหมด</h3>
            <!-- add category -->
            @if(Auth::check() && Auth::user()->usertype == 'admin')
                <div class="dropdown">
                    <button class="btn btn-outline-dark rounded-5" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        + เพิ่มหมวดหมู่ใหม่
                    </button>
                    <ul class="dropdown-menu p-2" style="width: 200px;">
                        <form action="{{route('upload_category')}}" method="post">
                            @csrf
                            <input class="form-control rounded-pill" type="text" placeholder="ชื่อของหมวดหมู่" name='cate'>
                            <input type="submit" class="dropdown-item btn d-md-flex justify-content-md-end" value="ยืนยัน"
                                    onclick="return confirm('ยืนยันที่จะเพิ่มหมวดหมู่ใช่หรือไม่')">
                        </form>
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <br>
    <!-- category -->
    <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach($categories as $category)
            <div class="col">
                <a href="{{ route('blog_category', ['category_id' => $category->id]) }}">
                    <button class="btn btn-dark w-100 rounded-5" type="button">
                        <h5>{{ $category->option }}</h5>
                    </button>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection