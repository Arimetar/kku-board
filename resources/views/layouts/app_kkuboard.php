<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | KKU Board</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body style="background-color:#efefef;">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
        crossorigin="anonymous"></script>
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black fixed-top">
        <div class=" container-fluid">
            <!-- logo -->
            <a class="navbar-brand img-fluid" href="/">
                <img src="/images/logo.png" alt="" width="80" height="60">
            </a>
            <!-- menu -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a href="/" class="nav-link">หน้าหลัก</a>
                    </li>
                    <li class="nav-item">
                        <a href="/category" class="nav-link">หมวดหมู่</a>
                    </li>
                    <li class="nav-item">
                        <a href="/myblogs" class="nav-link">บล็อกของฉัน</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <form class="d-flex" role="search">
                            <input class="form-control rounded-start-pill" type="search"
                                placeholder="ค้นหาด้วยชื่อบล็อก" aria-label="Search">
                            <button class="btn btn-outline-light rounded-end-pill me-4" type="submit">ค้นหา</button>
                        </form>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}">
                                <button class="btn btn-outline-light rounded-start-pill" type="button">เข้าสู่ระบบ</button>
                            </a>
                            <a href="{{ route('register') }}">
                                <button class="btn btn-outline-light rounded-end-pill" type="button">ลงทะเบียน</button>
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                        document.getElementById('logout-form').submit();">
                                    ออกจากระบบ
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>

                    @endguest
                </ul>
                <!--  -->
            </div>
        </div>
    </nav>
    <main class="container" style="margin-top:130px;">
        @yield('content')
    </main>
</body>

</html>