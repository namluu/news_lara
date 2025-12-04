@extends('layouts.layout_bootstrap')

@section('title', 'HomePage')

@section('content')
    <div class="mb-4 rounded text-body-emphasis container border-bottom pb-4">
        <div class="row">
            <div class="col-sm p-0">
                <img src="{{ asset('img/download1-1764734738-8776-1764735510.png') }}" alt="">
            </div>
            <div class="col-sm ms-4">
                <h1 class=""><a href="#" class="text-decoration-none link-body-emphasis">Thông điệp cứng rắn của ông Putin trong xung đột Ukraine</a></h1>
                <p class="lead my-3">Tổng thống Putin gần đây thường xuyên truyền đi những thông điệp cứng rắn, dường như nhằm củng cố vị thế để tạo đòn bẩy trên bàn đàm phán về Ukraine.</p>
                <small class="text-body-secondary">January 15, 2024</small>
            </div>
        </div>
    </div>
    <div class="row mb-4 border-bottom">
        <div class="col-md-6">
            <div class="row g-0 overflow-hidden flex-md-row mb-4 position-relative">
                <div class="col-auto d-none d-lg-block">
                    <img src="{{ asset('img/download1-1764734738-8776-1764735511.png') }}" alt="" width="200">
                </div>
                <div class="col ms-4 d-flex flex-column position-static">
                    <strong class="d-inline-block mb-2 text-primary-emphasis"><a href="#" class="text-decoration-none link-body-emphasis">Dấu hiệu tuổi tác bắt đầu đè nặng lên ông Trump.</a></strong>
                    <p class="card-text mb-auto">Thượng nghị sĩ Rand Paul cáo buộc ông Hegseth hoặc nói dối về vụ tập kích kép vào "xuồng ma túy" ngoài khơi Venezuela, hoặc không biết cấp dưới đang làm gì.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="row g-0 overflow-hidden flex-md-row mb-4 position-relative">
                <div class="col-auto d-none d-lg-block">
                    <img src="{{ asset('img/download1-1764734738-8776-1764735512.png') }}" alt="" width="200">
                </div>
                <div class="col ms-4 d-flex flex-column position-static">
                    <strong class="d-inline-block mb-2 text-primary-emphasis"><a href="#" class="text-decoration-none link-body-emphasis">Nam Phi 'tạm ngừng tham gia' G20 giữa căng thẳng với Mỹ</a></strong>
                    <p class="card-text mb-auto">Nam Phi cho biết nước này sẽ "tạm ngừng tham gia" các hoạt động thuộc khuôn khổ G20 trong thời gian Mỹ đảm nhận vai trò nước chủ tịch.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-5">
        <div class="col-md-7">
            @for($i = 0; $i < 5; $i++)
            <article class="blog-post">
                <div class="row">
                    <div class="col-auto d-none d-lg-block">
                        <svg aria-label="Placeholder: Thumbnail" class="bd-placeholder-img " width="200" role="img" height="130" xmlns="http://www.w3.org/2000/svg"><title>Placeholder</title><rect width="100%" height="100%" fill="#777"></rect><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                    </div>
                    <div class="col">
                        <h6 class="link-body-emphasis mb-2"><a href="#" class="text-decoration-none link-body-emphasis">Sample blog post Sample blog post</a></h6>
                        <p>This is some additional paragraph placeholder content. It has been written to fill the available space and show how a longer snippet of text affects the surrounding content. We'll repeat it often to keep the demonstration flowing.</p>
                    </div>
                </div>
            </article>
            @endfor
            <nav class="blog-pagination" aria-label="Pagination"> <a class="btn btn-outline-primary rounded-pill" href="#">Older</a> <a class="btn btn-outline-secondary rounded-pill disabled" aria-disabled="true">Newer</a> </nav>
        </div>
        <div class="col-md-5">
            <div class="position-sticky" style="top: 2rem;">
                <div>
                    <ul class="list-unstyled">
                        @for($i = 0; $i < 5; $i++)
                        <li>
                            <a class="d-flex flex-column flex-lg-row gap-3 align-items-start align-items-lg-center py-3 link-body-emphasis text-decoration-none" href="#">
                                <svg aria-hidden="true" class="bd-placeholder-img " height="96" preserveAspectRatio="xMidYMid slice" width="100%" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#777"></rect></svg>
                                <div class="col-lg-8">
                                    <h6 class="mb-0">Những dự án metro và cao tốc tăng kết nối TP.HCM - sân bay Long Thành</h6>
                                </div>
                            </a>
                        </li>
                        @endfor
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
