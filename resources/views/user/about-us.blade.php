@extends('user.layouts.master')

@section('content')
<!-- Container content -->
<main>
    <section class="section-b-space pt-0">
        <div class="heading-banner">
            <div class="custom-container container">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h4>Về chúng tôi </h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-b-space pt-0">
        <div class="custom-container container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6 order-1 order-lg-1 ratio_55">
                    <div class="about-img">
                        <img class="bg-img img-fluid" src="{{asset('assets/images/blog/blog-page/9.jpg')}}" alt="Nội thất hiện đại">
                        <div class="about-tag">
                            <a href="{{route('product')}}">.
                                <h5>Nội thất</h5><i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-2 order-lg-2">
                    <div class="about-content">
                        <div class="sidebar-title">
                            <div class="loader-line"></div>
                            <h3>Không gian sống đẳng cấp & hiện đại</h3>
                        </div>
                        <p>Chúng tôi mang đến giải pháp nội thất toàn diện, từ thiết kế tinh tế đến chất liệu bền vững.
                            Nội thất không chỉ là đồ dùng, mà còn là cách bạn thể hiện phong cách sống.
                            Mỗi sản phẩm đều được lựa chọn kỹ lưỡng để tạo nên không gian tiện nghi, thoải mái và thẩm mỹ.</p>
                        <ul>
                            <li><i class="iconsax" data-icon="cloud"></i>
                                <div>
                                    <h6>Chất liệu cao cấp</h6>
                                    <p>Sử dụng gỗ tự nhiên, da thật và vải cao cấp mang lại sự bền bỉ cùng vẻ đẹp sang trọng.</p>
                                </div>
                            </li>
                            <li><i class="iconsax" data-icon="clock"></i>
                                <div>
                                    <h6>Thiết kế tiện nghi</h6>
                                    <p>Mỗi chi tiết đều được tính toán kỹ lưỡng để mang lại sự thoải mái trong từng khoảnh khắc sử dụng.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- phần tiếp theo (nội thất văn phòng/khác) bạn muốn mình chỉnh luôn hay giữ nguyên để bạn tự sửa? -->
            </div>
        </div>
    </section>

    <section class="section-b-space layout-light">
        <div class="custom-container container">
            <div class="row gy-4">
                <div class="col-12">
                    <div class="title-1">
                        <p>Giá Trị Cốt Lõi<span></span></p>
                        <h3>Chất lượng luôn là ưu tiên hàng đầu.</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-icon"> <i class="iconsax" data-icon="blur"></i>
                        <h5>Chất Liệu Đỉnh Cao</h5>
                        <p>Trang phục thể thao được chế tác tỉ mỉ để mang lại sự thoải mái vượt trội và độ bền lâu dài,
                            sử dụng vải cao cấp cùng kỹ thuật hiện đại.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-icon"> <i class="iconsax" data-icon="diamonds"></i>
                        <h5>Phong Cách Tối Giản</h5>
                        <p>Thanh lịch, tinh gọn. Mỗi thiết kế toát lên sự tự nhiên nhưng đầy khí chất,
                            mang tinh thần tối giản hiện đại vào phong cách sống hằng ngày.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-icon"> <i class="iconsax" data-icon="media-sliders-3"></i>
                        <h5>Phù Hợp Mọi Dáng Người</h5>
                        <p>Đa dạng kích cỡ và form dáng, bộ sưu tập tôn vinh sự khác biệt,
                            khuyến khích mỗi cá nhân tự tin thể hiện bản thân theo cách riêng.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-b-space pb-0 fashion-girl">
        <div class="custom-container container">
            <div class="row gy-4 align-items-end">
                <div class="col-12">
                    <div class="title-1 mb-0">
                        <p>Phong Cách Nội Thất<span></span></p>
                        <h3>Lời chào từ Kỷ Nguyên Nội Thất Mới</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="fashion-box-1">
                        <p>
                            Chúng tôi mang đến giải pháp nội thất tinh tế, kết hợp hài hòa giữa công năng và thẩm mỹ.
                            Từng chi tiết được thiết kế tỉ mỉ, mang lại không gian sống hiện đại nhưng vẫn giữ trọn
                            sự ấm áp và gần gũi.
                        </p>
                        <a href="{{route('product')}}">Khám Phá Ngay <i class="fa-solid fa-arrow-right-long"></i></a>
                        <img class="img-fluid" src="{{asset('assets/images/blog/blog-page/7.jpg')}}" alt="Nội thất cao cấp">
                    </div>
                </div>
                <div class="col-md-4 d-none d-md-block">
                    <div class="product-img">
                        <img class="img-fluid" src="{{asset('assets/images/about/1.png')}}" alt="Thiết kế nội thất">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="fashion-box-1 fashion-item">
                        <img class="img-fluid" src="{{asset('assets/images/blog/blog-page/8.jpg')}}" alt="Không gian nội thất">
                        <a href="{{route('product')}}">Khám Phá Ngay <i class="fa-solid fa-arrow-right-long"></i></a>
                        <p>
                            Bộ sưu tập nội thất mới đem lại sự cân bằng hoàn hảo giữa xu hướng đương đại và nét
                            tối giản tinh tế. Mỗi sản phẩm không chỉ là một món đồ, mà còn là điểm nhấn tạo nên
                            phong cách riêng cho ngôi nhà của bạn.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-b-space layout-light">
        <div class="custom-container container">
            <div class="row">
                <div class="col-12">
                    <div class="title-1">
                        <p>Đội Ngũ Sáng Tạo<span></span></p>
                        <h3>Những Người Đứng Sau Không Gian Của Bạn</h3>
                    </div>
                </div>
                <div class="col-12">
                    <div class="swiper our-team">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="our-team-content">
                                    <div class="team-img">
                                        <img class="img-fluid" src="{{asset('assets/images/about/1.jpg')}}" alt="Thiết kế nội thất">
                                        <ul class="social-group">
                                            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                            <li><a href="https://www.pinterest.com/" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="team-content">
                                        <h5>Nguyễn Minh Hoàng</h5>
                                        <p>Kiến Trúc Sư Trưởng</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="our-team-content">
                                    <div class="team-img">
                                        <img class="img-fluid" src="{{asset('assets/images/about/2.jpg')}}" alt="Chuyên gia nội thất">
                                        <ul class="social-group">
                                            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                            <li><a href="https://www.pinterest.com/" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="team-content">
                                        <h5>Trần Thu Hà</h5>
                                        <p>Nhà Thiết Kế Nội Thất</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="our-team-content">
                                    <div class="team-img">
                                        <img class="img-fluid" src="{{asset('assets/images/about/3.jpg')}}" alt="Giám đốc sáng tạo">
                                        <ul class="social-group">
                                            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                            <li><a href="https://www.pinterest.com/" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="team-content">
                                        <h5>Lê Quang Dũng</h5>
                                        <p>Giám Đốc Sáng Tạo</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="our-team-content">
                                    <div class="team-img">
                                        <img class="img-fluid" src="{{asset('assets/images/about/4.jpg')}}" alt="Kỹ sư thi công">
                                        <ul class="social-group">
                                            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                            <li><a href="https://www.pinterest.com/" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="team-content">
                                        <h5>Phạm Anh Tuấn</h5>
                                        <p>Kỹ Sư Thi Công</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="our-team-content">
                                    <div class="team-img">
                                        <img class="img-fluid" src="{{asset('assets/images/about/5.jpg')}}" alt="Stylist nội thất">
                                        <ul class="social-group">
                                            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                            <li><a href="https://www.pinterest.com/" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="team-content">
                                        <h5>Vũ Khánh Linh</h5>
                                        <p>Stylist Không Gian</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="our-team-content">
                                    <div class="team-img">
                                        <img class="img-fluid" src="{{asset('assets/images/about/6.jpg')}}" alt="Co-founder">
                                        <ul class="social-group">
                                            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                            <li><a href="https://www.pinterest.com/" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="team-content">
                                        <h5>Ngô Thảo Vy</h5>
                                        <p>Đồng Sáng Lập</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-b-space">
        <div class="custom-container container">
            <div class="row">
                <div class="col-12">
                    <div class="title-1">
                        <p>Đánh giá mới nhất<span></span></p>
                        <h3>Khách hàng nói gì về chúng tôi</h3>
                    </div>
                </div>
                <div class="col-12">
                    <div class="swiper our-testimonials">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide testimonials-box">
                                <div class="customer-item"><i class="fa-solid fa-quote-left"></i>
                                    <div class="customer-box">
                                        <p>“Bộ sofa phòng khách vừa mua thật sự ưng ý, chất liệu nệm rất êm, màu sắc sang trọng và giao hàng cực nhanh.”</p>
                                    </div>
                                </div>
                                <div class="customer-img">
                                    <img class="img-fluid" src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                    <div>
                                        <h5>Nguyễn Văn Minh</h5>
                                        <p>@minhhome</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide testimonials-box">
                                <div class="customer-item"><i class="fa-solid fa-quote-left"></i>
                                    <div class="customer-box">
                                        <p>“Tôi mua bàn ăn 6 ghế, gỗ tự nhiên rất chắc chắn, thiết kế hiện đại. Cả nhà đều khen.”</p>
                                    </div>
                                </div>
                                <div class="customer-img">
                                    <img class="img-fluid" src="{{asset('assets/images/user/user-icon.jpg')}}" alt="">
                                    <div>
                                        <h5>Trần Thị Lan</h5>
                                        <p>@lantran</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide testimonials-box">
                                <div class="customer-item"><i class="fa-solid fa-quote-left"></i>
                                    <div class="customer-box">
                                        <p>“Nhân viên tư vấn nhiệt tình, giúp tôi chọn được tủ quần áo phù hợp diện tích phòng. Lắp đặt gọn gàng, chuyên nghiệp.”</p>
                                    </div>
                                </div>
                                <div class="customer-img">
                                    <img class="img-fluid" src="{{asset('assets/images/user/3.jpg')}}" alt="">
                                    <div>
                                        <h5>Lê Hoàng</h5>
                                        <p>@hoangle</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide testimonials-box">
                                <div class="customer-item"><i class="fa-solid fa-quote-left"></i>
                                    <div class="customer-box">
                                        <p>“Mình đặt đóng kệ sách theo yêu cầu, thành phẩm rất đẹp, đúng kích thước. Giá cả hợp lý.”</p>
                                    </div>
                                </div>
                                <div class="customer-img">
                                    <img class="img-fluid" src="{{asset('assets/images/user/8.jpg')}}" alt="">
                                    <div>
                                        <h5>Phạm Thu Hà</h5>
                                        <p>@hapham</p>
                                    </div>
                                </div>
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