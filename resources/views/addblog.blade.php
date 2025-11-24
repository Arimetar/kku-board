@extends('layout')

<!-- EDIT BLOG -->
@if(isset($blog))
    @section('title', 'แก้ไขบล็อก')
    @section('content')
    <div class="p-4 w-75 container text-dark-emphasis bg-white rounded-3" style="margin-top:130px; margin-bottom:50px">
        <div class="container" style="color: #000">
            <h3>แก้ไขบล็อก</h3>
        </div>
        <br>
        <form action="/blog/update" method="post" name="addB">
            @csrf
            <div class="row g-3 align-items-center">
                <!-- title -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="col-form-label">ชื่อบล็อก</label>
                </div>
                <div class="col-auto w-75">
                    <input type="text" name="title" value="{{$blog->title}}" class="form-control"
                        placeholder="ชื่อบล็อกของคุณ" aria-describedby="" required>
                    <input type="text" name="blog_id" value="{{$blog->id}}" class="form-control" placeholder=""
                        aria-describedby="" hidden>
                    @if ($errors->has('title'))
                        <small class="text-danger">{{$errors->first('title')}}</small>
                    @endif
                </div>
                <!-- content -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="col-form-label">เนื้อหา</label>
                </div>
                <div class="col-auto w-75">
                    <textarea type="text" name="textarea" class="form-control" placeholder="เนื้อหาในบล็อกของคุณ" rows="5"
                        aria-describedby="" maxlength="1000" required>{{$blog->content}}</textarea>
                    @if ($errors->has('textarea'))
                        <small class="text-danger">{{$errors->first('textarea')}}</small>
                    @endif
                </div>
                <!-- picture -->
                <div class="col-auto w-25 text-center">
                    <label for="image" class="form-label">รูปภาพ</label>
                </div>
                <div class="col-auto w-75">
                    <input class="form-control" type="file" id="image" name="image" accept="image/*" disabled>
                </div>
                <!-- poll -->
                @if(isset($poll_opt))
                    <div class="col-auto w-25 text-center">
                        <label for="" class="form-label">โพลล์</label>
                    </div>
                    <div class="col-auto w-75">
                        <p class="d-inline-flex gap-1">
                            <a class="btn btn-outline-dark rounded-5" data-bs-toggle="collapse" href="#collapseExample"
                                role="button" aria-expanded="false" aria-controls="collapseExample">
                                + เพิ่มโพลล์
                            </a>
                        </p>
                        <div class="collapse" id="collapseExample">
                            <!--<form action="/app/">
                            @crsf -->
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt1' value="{{$poll_opt[0]->option ?? ''}}" type="text"
                                        class="form-control" placeholder="ตัวเลือก 1" {{isset($poll_opt[0]->option) ? 'disabled' : ''}}>
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt2' value="{{$poll_opt[1]->option ?? ''}}" type="text"
                                        class="form-control" placeholder="ตัวเลือก 2" {{isset($poll_opt[1]->option) ? 'disabled' : ''}}>
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt3' value="{{$poll_opt[2]->option ?? ''}}" type="text"
                                        class="form-control" placeholder="ตัวเลือก 3" {{isset($poll_opt[2]->option) ? 'disabled' : ''}}>
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt4' value="{{$poll_opt[3]->option ?? ''}}" type="text"
                                        class="form-control" placeholder="ตัวเลือก 4" {{isset($poll_opt[3]->option) ? 'disabled' : ''}}>
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt5' value="{{$poll_opt[4]->option ?? ''}}" type="text"
                                        class="form-control" placeholder="ตัวเลือก 5" {{isset($poll_opt[4]->option) ? 'disabled' : ''}}>
                                </li>
                                @if($errors->has('opt'))
                                    <li class="list-group-item">
                                        <small class="text-danger">{{$errors->first("opt")}}</small>
                                    </li>
                                @endif
                            </ul>
                            <!--</form>-->
                        </div>
                    </div>
                @else
                    <div class="col-auto w-25 text-center">
                        <label for="" class="form-label">โพลล์</label>
                    </div>
                    <div class="col-auto w-75">
                        <p class="d-inline-flex gap-1">
                            <a class="btn btn-outline-dark rounded-5" data-bs-toggle="collapse" href="#collapseExample"
                                role="button" aria-expanded="false" aria-controls="collapseExample">
                                + เพิ่มโพลล์
                            </a>
                        </p>
                        <div class="collapse" id="collapseExample">
                            <!--<form action="/app/">
                            @crsf -->
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt1' value="{{old('opt.0')}}" type="text" class="form-control"
                                        placeholder="ตัวเลือก 1">
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt2' value="{{old('opt.1')}}" type="text" class="form-control"
                                        placeholder="ตัวเลือก 2">
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt3' value="{{old('opt.2')}}" type="text" class="form-control"
                                        placeholder="ตัวเลือก 3">
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt4' value="{{old('opt.3')}}" type="text" class="form-control"
                                        placeholder="ตัวเลือก 4">
                                </li>
                                <li class="list-group-item">
                                    <input name='opt[]' id='opt5' value="{{old('opt.4')}}" type="text" class="form-control"
                                        placeholder="ตัวเลือก 5">
                                </li>
                                @if($errors->has('opt'))
                                    <li class="list-group-item">
                                        <small class="text-danger">{{$errors->first("opt")}}</small>
                                    </li>
                                @endif
                            </ul>
                            <!--</form>-->
                        </div>
                    </div>
                @endif
                <!-- category -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="form-label">หมวดหมู่</label>
                </div>
                <div class="col-auto w-75">
                    <select class="form-select" aria-label="" name="category" disabled>
                        <option>{{$blog->cate_name->option}}</option>
                    </select>
                </div>
                <div class="d-grid gap-2 col-4 mx-auto">
                    <button class="btn btn-dark px-5 rounded-5" type="submit">อัพโหลด</button>
                </div>
            </div>
        </form>
    </div>

    <!-- ADD BLOG -->
@else
    @section('title', 'เพิ่มบล็อกใหม่')
    @section('content')
    <div class="p-4 w-75 container text-dark-emphasis bg-white rounded-3" style="margin-top:130px; margin-bottom:50px">
        <div class="container" style="color: #000">
            <h3>เพิ่มบล็อกใหม่</h3>
        </div>
        <br>
        <form action="/addblog/upload" method="post" name="addB" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 align-items-center">
                <!-- title -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="col-form-label">ชื่อบล็อก</label>
                </div>
                <div class="col-auto w-75">
                    <input type="text" name="title" value="{{old('title')}}" class="form-control"
                        placeholder="ชื่อบล็อกของคุณ" aria-describedby="" required>
                </div>
                <!-- content -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="col-form-label">เนื้อหา</label>
                </div>
                <div class="col-auto w-75">
                    <textarea type="text" name="textarea" class="form-control" placeholder="เนื้อหาในบล็อกของคุณ" rows="5"
                        aria-describedby="" maxlength="1000" required>{{old('textarea')}}</textarea>
                </div>
                <!-- picture -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="form-label">รูปภาพ</label>
                </div>
                <div class="col-auto w-75">
                    <input class="form-control" type="file" name="image" id="" accept="image/*">
                    @if($errors->has('image'))
                        <li class="list-group-item">
                            <small class="text-danger">{{$errors->first("image")}}</small>
                        </li>
                    @endif
                </div>
                <!-- poll -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="form-label">โพลล์</label>
                </div>
                <div class="col-auto w-75">
                    <p class="d-inline-flex gap-1">
                        <a class="btn btn-outline-dark rounded-5" data-bs-toggle="collapse" href="#collapseExample"
                            role="button" aria-expanded="false" aria-controls="collapseExample">
                            + เพิ่มโพลล์
                        </a>
                    </p>
                    <div class="collapse" id="collapseExample">
                        <!--<form action="/app/">
                                    @crsf -->
                        <ul class="list-group">
                            <li class="list-group-item">
                                <input name='opt[]' id='opt1' value="{{old('opt.0')}}" type="text" class="form-control"
                                    placeholder="ตัวเลือก 1">
                            </li>
                            <li class="list-group-item">
                                <input name='opt[]' id='opt2' value="{{old('opt.1')}}" type="text" class="form-control"
                                    placeholder="ตัวเลือก 2">
                            </li>
                            <li class="list-group-item">
                                <input name='opt[]' id='opt3' value="{{old('opt.2')}}" type="text" class="form-control"
                                    placeholder="ตัวเลือก 3">
                            </li>
                            <li class="list-group-item">
                                <input name='opt[]' id='opt4' value="{{old('opt.3')}}" type="text" class="form-control"
                                    placeholder="ตัวเลือก 4">
                            </li>
                            <li class="list-group-item">
                                <input name='opt[]' id='opt5' value="{{old('opt.4')}}" type="text" class="form-control"
                                    placeholder="ตัวเลือก 5">
                            </li>
                            @if($errors->has('opt'))
                                <li class="list-group-item">
                                    <small class="text-danger">{{$errors->first("opt")}}</small>
                                </li>
                            @endif
                        </ul>
                        <!--</form>-->
                    </div>
                </div>
                <!-- category -->
                <div class="col-auto w-25 text-center">
                    <label for="" class="form-label">หมวดหมู่</label>
                </div>
                <div class="col-auto w-75">
                    <select class="form-select" aria-label="" name="category">
                        @foreach($category as $cate)
                            <option value="{{$cate->id}}" {{$cate->id == old('category') ? 'selected' : ''}}>{{$cate->option}}
                            </option>
                        @endforeach
                    </select>
                    @if($errors->has('category'))
                        <li class="list-group-item">
                            <small class="text-danger">{{$errors->first("category")}}</small>
                        </li>
                    @endif
                </div>
                <div class="d-grid gap-2 col-4 mx-auto">
                    <button class="btn btn-dark px-5 rounded-5" type="submit">อัพโหลด</button>
                </div>
            </div>
        </form>
    </div>
@endif
@endsection