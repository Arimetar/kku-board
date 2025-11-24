@extends('layout')
@section('title', 'บล็อกของฉัน')
@section('content')
<!-- your blogs box -->
<div class="p-4 container text-dark-emphasis bg-white rounded-3">
    <div class="container" style="color: #000">
        <div class="d-flex justify-content-between">
            <h3>บล็อกของฉัน</h3>
            <a href="/addblog">
                <button class="btn btn-outline-dark rounded-5" type="button">+ เพิ่มบล็อกใหม่</button>
            </a>
        </div>
    </div>
    <br>

    @if(count($blogs) == 0)
        <h5 style="text-align: center;">เอ๊ะ คุณยังไม่มีบล็อกเลย!</h5><br>
    @endif
    <!-- content boxes -->
    <div class="row row-cols-1 row-cols-md-2 g-4">
        @foreach($blogs as $blog)
            @if($blog->trashed())
                <div class="col">
                    <div class="card">
                        <a href="{{ route('blog', $blog->id) }}" class="btn btn-light text-start">
                            <div class="card-body">
                                <!-- title -->
                                <h5 class="card-title">(บล็อกถูกซ่อน) {{ $blog->title }}</h5>
                                <!-- text -->
                                <p class="card-text">
                                    บล็อกนี้ถูกซ่อนเนื่องจาก: <strong>{{ $blog->hidden_reason }}</strong>
                                </p>
                                <p class="card-text">คำอธิบาย: "{{ $blog->admin_comment }}"</p>
                                <!-- Note -->
                                <small class="text-muted">
                                    บล็อกนี้ไม่สามารถปลดการซ่อนได้ หากต้องการเผยแพร่ใหม่ <br>
                                    กรุณาตรวจสอบแก้ไขเนื้อหาและเพิ่มบล็อกใหม่อีกครั้ง.
                                </small>
                            </div>
                        </a>
                    </div>
                </div>
            @else
                <!-- content box -->
                <div class="col">
                    <div class="card">
                        <!--  -->
                        <a href="{{ route('blog', ['blog_id' => $blog->id]) }}" class="btn text-start blog">
                            <div class="card-body">
                                <!-- title -->
                                <h5 class="card-title text-truncate">{{ $blog->title }}</h5>
                                <!-- username -->
                                <h6 class="card-subtitle mb-2 text-body-secondary">{{ $blog->user->name }}</h6>
                                <div class="d-flex flex-row justify-content-between">
                                    <!-- category -->
                                    <span class="badge text-bg-dark rounded-pill mt-1">{{ $blog->cate_name->option }}</span>
                                    <!-- comment number-->
                                    <div class="icon-link">
                                        <img src="/images/comment-alt.png" alt="" width="16" height="16">
                                        {{ count($blog->comments) }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection