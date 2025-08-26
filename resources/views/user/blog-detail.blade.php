@extends('user.layouts.master')

@section('content')
<!-- Container content -->
<main>
    <section class="section-b-space pt-0">
        <div class="heading-banner">
            <div class="custom-container container">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h4>Bài viết chi tiết</h4>
                    </div>
                    {{-- <div class="col-sm-6">
                            <ul class="breadcrumb float-end">
                                <li class="breadcrumb-item"> <a href="index.html">Home </a></li>
                                <li class="breadcrumb-item active"> <a href="#">Blog Details</a></li>
                            </ul>
                        </div> --}}
                </div>
            </div>
        </div>
    </section>
    <section class="section-b-space pt-0">
        <div class="custom-container container blog-page">
            <div class="row gy-4">
                <div class="col-xl-9 col-lg-8 col-12 ratio50_2">
                    <div class="row">
                        <div class="col-12">
                            <div class="blog-main-box blog-details">
                                <div>
                                    <div class="blog-img"> <img class="img-fluid bg-img"
                                            src="../assets/images/other-img/blog-details.jpg" alt=""></div>
                                </div>
                                <div class="blog-content">
                                    <span class="blog-date">Aug 25, 2025 Interior </span>
                                    <a href="{{route('blog-detail')}}">
                                        <h4>Không Gian Nội Thất Hiện Đại: Khi Thiết Kế Gặp Gỡ Sự Tiện Nghi</h4>
                                    </a>
                                    <p>Trong những năm gần đây, nhu cầu về một không gian sống thoải mái và thẩm mỹ ngày càng được chú trọng.
                                        Nội thất không chỉ dừng lại ở chức năng sử dụng, mà còn là một phần quan trọng thể hiện cá tính và phong cách sống.
                                        Chúng tôi đã ghé thăm một căn hộ mẫu tại trung tâm thành phố, nơi phòng khách được bài trí với sofa bọc vải linen, bàn gỗ sồi,
                                        cùng ánh sáng tự nhiên chan hòa mang lại cảm giác dễ chịu như đang nghỉ dưỡng.</p>

                                    <span>Điểm thú vị là mặc dù căn hộ nằm trong khu đô thị đông đúc, không gian bên trong lại vô cùng yên tĩnh.
                                        Có lẽ nhờ sự kết hợp khéo léo giữa cửa kính cách âm, rèm voan nhẹ nhàng và thiết kế mở giữa phòng khách – bếp – ban công
                                        đã khiến căn hộ trở nên thoáng đãng, không bị gò bó như nhiều căn hộ khác.</span>

                                    <span class="mb-0">Ngay cả khi diện tích không quá lớn, nội thất thông minh vẫn giúp tối ưu công năng.
                                        Giường ngủ tích hợp hộc kéo, bàn ăn gấp gọn và tủ âm tường mang lại sự tiện nghi.
                                        Không gian nhỏ nhưng vẫn có thể trở nên sang trọng nếu biết cách lựa chọn vật liệu, màu sắc và ánh sáng phù hợp.</span>

                                    <div class="quote-title">
                                        <h6><i class="fa-solid fa-quote-left"></i>
                                            <span>“Một thiết kế nội thất đẹp không phải ở việc đắt tiền, mà ở chỗ nó phản ánh đúng phong cách sống và cá tính của chủ nhân.”</span>
                                        </h6>
                                    </div>

                                    <span class="mt-0">Ban đầu, nhiều người thường nghĩ rằng nội thất hiện đại quá khô khan,
                                        nhưng trải nghiệm thực tế lại hoàn toàn ngược lại. Khi được bố trí hợp lý, màu sắc trung tính kết hợp
                                        với chất liệu gỗ tự nhiên tạo nên sự ấm áp và gần gũi. Sau khi rời căn hộ, cảm giác như vừa bước ra từ một không gian
                                        vừa tiện nghi vừa nghệ thuật, để lại nhiều ấn tượng khó quên.</span>

                                    <h5 class="pt-3">Bạn có thể quan tâm đến</h5>
                                    <ul>
                                        <li>Thiết kế phòng khách mở kết nối với bếp và ban công hiện đại.</li>
                                        <li>Cách sử dụng ánh sáng tự nhiên trong căn hộ nhỏ.</li>
                                        <li>Xu hướng nội thất gỗ tự nhiên được ưa chuộng năm 2025.</li>
                                    </ul>
                                    <div class="comments-box">
                                        <h5>Bình luận</h5>
                                        <ul class="theme-scrollbar">
                                            <li>
                                                <div class="comment-items">
                                                    <div class="user-img">
                                                        <img src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                                    </div>
                                                    <div class="user-content">
                                                        <div class="user-info">
                                                            <div class="d-flex justify-content-between gap-3">
                                                                <h6><i class="iconsax" data-icon="user-1"></i>Michel Poe</h6>
                                                                <span><i class="iconsax" data-icon="clock"></i>29 Tháng 3, 2022</span>
                                                            </div>
                                                            <ul class="rating p-0 mb">
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-regular fa-star"></i></li>
                                                            </ul>
                                                        </div>
                                                        <p>Bố trí phòng khách rất hợp lý, ghế sofa vải kết hợp bàn gỗ sồi
                                                            vừa tiện nghi vừa tạo cảm giác ấm cúng. Ánh sáng tự nhiên được tận dụng tối đa,
                                                            khiến không gian thoáng đãng hơn hẳn.</p>
                                                        <a href="#"><span><i class="iconsax" data-icon="undo"></i> Trả lời</span></a>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="reply">
                                                <div class="comment-items">
                                                    <div class="user-img">
                                                        <img src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                                    </div>
                                                    <div class="user-content">
                                                        <div class="user-info">
                                                            <div class="d-flex justify-content-between gap-3">
                                                                <h6><i class="iconsax" data-icon="user-1"></i>Anna Lee</h6>
                                                                <span><i class="iconsax" data-icon="clock"></i>29 Tháng 3, 2022</span>
                                                            </div>
                                                            <ul class="rating p-0 mb">
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-regular fa-star"></i></li>
                                                            </ul>
                                                        </div>
                                                        <p>Đúng rồi, mình cũng rất thích cách họ kết hợp màu trung tính
                                                            với chi tiết gỗ tự nhiên, vừa hiện đại vừa gần gũi.
                                                            Thực sự là không gian đáng sống.</p>
                                                        <a href="#"><span><i class="iconsax" data-icon="undo"></i> Trả lời</span></a>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="comment-items">
                                                    <div class="user-img">
                                                        <img src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                                    </div>
                                                    <div class="user-content">
                                                        <div class="user-info">
                                                            <div class="d-flex justify-content-between gap-3">
                                                                <h6><i class="iconsax" data-icon="user-1"></i>David Tran</h6>
                                                                <span><i class="iconsax" data-icon="clock"></i>29 Tháng 3, 2022</span>
                                                            </div>
                                                            <ul class="rating p-0 mb">
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-solid fa-star"></i></li>
                                                                <li><i class="fa-regular fa-star"></i></li>
                                                            </ul>
                                                        </div>
                                                        <p>Mình nghĩ nếu thêm một vài món decor như tranh treo tường
                                                            hoặc cây xanh thì căn hộ này sẽ càng hoàn hảo hơn nữa.</p>
                                                        <a href="#"><span><i class="iconsax" data-icon="undo"></i> Trả lời</span></a>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>

                                    <h5 class="pt-3">Để lại bình luận</h5>
                                    <div class="row gy-3 message-box">
                                        <div class="col-sm-6">
                                            <label class="form-label">Họ và tên</label>
                                            <input class="form-control" type="text" placeholder="Nhập họ tên của bạn">
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label">Địa chỉ Email</label>
                                            <input class="form-control" type="email" placeholder="Nhập Email của bạn">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Nội dung</label>
                                            <textarea class="form-control" id="message" rows="6" placeholder="Nhập nội dung bình luận của bạn"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn_black rounded sm" type="submit">Gửi bình luận</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 order-lg-first col-12">
                    <div class="blog-sidebar sticky">
                        <div class="row gy-4">
                            <div class="col-12">
                                <div class="blog-search"> <input type="search" placeholder="Tìm kiếm tại đây..."><i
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
                                        <h5>Follow Us</h5>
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