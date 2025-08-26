@extends('user.layouts.master')

@section('content')
<!-- Container content -->
<main>
    <section class="section-b-space pt-0">
        <div class="heading-banner">
            <div class="custom-container container">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h4>Bài viết</h4>
                    </div>
                    {{-- <div class="col-sm-6">
                            <ul class="breadcrumb float-end">
                                <li class="breadcrumb-item"> <a href="index.html">Home </a></li>
                                <li class="breadcrumb-item active"> <a href="#">Blog Right Sidebar</a></li>
                            </ul>
                        </div> --}}
                </div>
            </div>
        </div>
    </section>
    <section class="section-b-space pt-0">
        <div class="custom-container container blog-page">
            <div class="row gy-4">
                <div class="col-xl-9 col-lg-8 ratio50_2">
                    <div class="row gy-4 sticky">
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/1.webp" alt=""></div>
                                </div>
                                <div class="blog-content"> <span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/2.webp" alt=""></div>
                                </div>
                                <div class="blog-content"><span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/3.webp" alt=""></div>
                                </div>
                                <div class="blog-content"> <span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/4.webp" alt=""></div>
                                </div>
                                <div class="blog-content"> <span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/5.webp" alt=""></div>
                                </div>
                                <div class="blog-content"><span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/6.webp" alt=""></div>
                                </div>
                                <div class="blog-content"> <span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/7.jpg" alt=""></div>
                                </div>
                                <div class="blog-content"> <span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/8.jpg" alt=""></div>
                                </div>
                                <div class="blog-content"><span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-6">
                            <div class="blog-main-box">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/blog/blog-page/9.jpg" alt=""></div>
                                </div>
                                <div class="blog-content"> <span class="blog-date">Aug 25, 2025 - Interior Design</span><a
                                        href="{{route('blog-detail')}}">
                                        <h4>Những Xu Hướng Nội Thất Hiện Đại Đang Thống Trị Năm 2025</h4>
                                    </a>
                                    <p>Trong vài năm gần đây, thiết kế nội thất đã trở thành một phần không thể thiếu của phong cách sống hiện đại.
                                        Từ không gian phòng khách, phòng ngủ cho đến văn phòng làm việc – mọi thứ đều được chú trọng để mang lại
                                        sự thoải mái,...</p>
                                    <div class="share-box">
                                        <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                                src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                            <h6>by John wiki on</h6>
                                        </div><a href="{{route('blog-detail')}}"> Đọc thêm..</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pagination-wrap mt-0">
                            <ul class="pagination">
                                <li> <a class="prev" href="#"><i class="iconsax" data-icon="chevron-left"></i></a>
                                </li>
                                <li> <a href="#">1</a></li>
                                <li> <a class="active" href="#">2</a></li>
                                <li> <a href="#">3 </a></li>
                                <li> <a class="next" href="#"> <i class="iconsax" data-icon="chevron-right"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4">
                    <div class="blog-sidebar">
                        <div class="row gy-4">
                            <div class="col-12">
                                <div class="blog-search"> <input type="search" placeholder="Tìm kiếm ở đây..."><i
                                        class="iconsax" data-icon="search-normal-2"></i></div>
                            </div>
                            <div class="col-12">
                                <div class="sidebar-box">
                                    <div class="sidebar-title">
                                        <div class="loader-line"></div>
                                        <h5> Danh mục</h5>
                                    </div>
                                    <ul class="categories">
                                        <li>
                                            <p>Phòng khách<span>30</span></p>
                                        </li>
                                        <li>
                                            <p>Phòng ngủ<span>20</span></p>
                                        </li>
                                        <li>
                                            <p>Văn phòng<span>3</span></p>
                                        </li>
                                        <li>
                                            <p>Decor<span>15</span></p>
                                        </li>
                                        <li>
                                            <p>Xu hướng 2025<span>11</span></p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="sidebar-box">
                                    <div class="sidebar-title">
                                        <div class="loader-line"></div>
                                        <h5>Các bài viết hàng đầu</h5>
                                    </div>
                                    <ul class="top-post">
                                        <li> <img class="img-fluid" src="../assets/images/blog/blog-page/6.webp"
                                                alt="">
                                            <div> <a href="{{route('blog-detail')}}">
                                                    <h6>10 Ý Tưởng Trang Trí Phòng Khách Khiến Ai Cũng Phải Trầm Trồ</h6>
                                                </a>
                                                <p>September 28, 2021</p>
                                            </div>
                                        </li>
                                        <li> <img class="img-fluid" src="../assets/images/blog/blog-page/7.jpg"
                                                alt="">
                                            <div> <a href="{{route('blog-detail')}}">
                                                    <h6>Top 10 Xu Hướng Nội Thất Thịnh Hành Tại New York 2025</h6>
                                                </a>
                                                <p>September 28, 2021</p>
                                            </div>
                                        </li>
                                        <li> <img class="img-fluid" src="../assets/images/blog/blog-page/8.jpg"
                                                alt="">
                                            <div> <a href="{{route('blog-detail')}}">
                                                    <h6>Cách Tạo Không Gian Ấm Cúng Với Nội Thất Gỗ Tự Nhiên</h6>
                                                </a>
                                                <p>September 28, 2021</p>
                                            </div>
                                        </li>
                                        <li> <img class="img-fluid" src="../assets/images/blog/blog-page/9.jpg"
                                                alt="">
                                            <div> <a href="{{route('blog-detail')}}">
                                                    <h6>5 Nguyên Tắc Vàng Trong Thiết Kế Nội Thất Hiện Đại</h6>
                                                </a>
                                                <p>September 28, 2021</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="sidebar-box">
                                    <div class="sidebar-title">
                                        <div class="loader-line"></div>
                                        <h5> Tag phổ biến</h5>
                                    </div>
                                    <ul class="popular-tag">
                                        <li>
                                            <p>Sofa</p>
                                        </li>
                                        <li>
                                            <p>Bàn ăn</p>
                                        </li>
                                        <li>
                                            <p>Decor</p>
                                        </li>
                                        <li>
                                            <p>Nội thất gỗ</p>
                                        </li>
                                        <li>
                                            <p>Minimalism</p>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="sidebar-box">
                                    <div class="sidebar-title">
                                        <div class="loader-line"></div>
                                        <h5>Theo dõi chúng tôi</h5>
                                    </div>
                                    <ul class="social-icon">
                                        <li> <a href="https://www.facebook.com/" target="_blank">
                                                <div class="icon"><i class="fa-brands fa-facebook-f"></i></div>
                                                <h6>Facebook</h6>
                                            </a></li>
                                        <li> <a href="https://www.instagram.com/" target="_blank">
                                                <div class="icon"><i class="fa-brands fa-instagram"> </i></div>
                                                <h6>Instagram</h6>
                                            </a></li>
                                        <li> <a href="https://twitter.com/" target="_blank">
                                                <div class="icon"><i class="fa-brands fa-x-twitter"></i></div>
                                                <h6>Twitter</h6>
                                            </a></li>
                                        <li> <a href="https://www.youtube.com/" target="_blank">
                                                <div class="icon"><i class="fa-brands fa-youtube"></i></div>
                                                <h6>Youtube</h6>
                                            </a></li>
                                        <li> <a href="https://www.whatsapp.com/" target="_blank">
                                                <div class="icon"><i class="fa-brands fa-whatsapp"></i></div>
                                                <h6>Whatsapp</h6>
                                            </a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-12 d-none d-lg-block">
                                <div class="blog-offer-box"> <img class="img-fluid"
                                        src="../assets/images/blog/blog-page/9.jpg" alt=""></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<!-- End container content -->
@endsection