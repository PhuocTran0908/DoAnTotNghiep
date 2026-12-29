@extends('cms.layout')
@push('myscript')
    <script type="text/javascript"
            src="{{asset('assets/cms/js/demo1/pages/components/charts/flotcharts.min.js')}}"></script>
@endpush
@section('content')
    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet">
                <div class="kt-portlet__body">
                    <h3 class="kt-font-info font-weight-bold">Một vài thông tin về dự án</h3>
                    <hr>
                    <h4>1. Mã nguồn sử dụng</h4>
                    <ul>
                        <li>Laravel 6 LTS</li>
                        <li>Boostrap 4.3.1</li>
                        <li>Jquery 3.3.1</li>
                        <li>PHP phiên bản: {{phpversion()}}</li>
                        <li>Template Admin : <a
                                href="https://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469"
                                target="_blank">Metronic v6.0.3</a> - Tải Template tại
                            <a href="https://drive.google.com/file/d/1dzqCEidpwCvoWh6O61YRlHV1OUOozBDl/view?usp=sharing"
                               class="text-success" target="_blank">đây</a></li>
                        <li>Và nhiều package khác...</li>
                    </ul>
                    <h4>2. Về quy chuẩn</h4>
                    <ul>
                        <li>Đặt tên Module theo chuẩn <a href="https://www.php-fig.org/psr/psr-2/"
                                                         target="_blank">PSR</a> -
                            <a href="https://viblo.asia/p/dat-ten-trong-laravel-63vKjRp6K2R">Đọc thêm về PSR</a></li>
                        <li>Dự án này sử dụng VSC: Github. Mọi người gửi username Github để mình add vào dự án.</li>
                    </ul>
                    <h4 class="kt-font-danger">Lưu ý</h4>
                    <ul>
                        <li>Hãy tạo 1 Branch riêng của mình để Push. <strong class="text-danger">Không được Push vào
                                nhánh Master.</strong></li>
                        <li>Hãy commit code sau khi xong 1 chức năng nào đó và commit message phải có nghĩa.</li>
                        <li>Sau khi <strong>Push</strong> thì hãy tạo Pull Request để mình Merge.</li>
                        <hr>
                        <li>Khuyến khích sử dụng IDE PHP Storm để code dễ dàng hơn.</li>
                        <hr>
                        <li>Sử dụng Migrate để thao tác với CSDL.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
