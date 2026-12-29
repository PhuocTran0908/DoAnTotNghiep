@extends('cms.layout')
@push('mystyle')

    <style type="text/css">
        p{
            margin-bottom: 0;
        }
    </style>
    
    <script>
        const urlCreate = "{{route('post.domain.create')}}";
        const urlList = "{{route('domain.list')}}";
        const urlStatus = "{{route('status.domain.edit')}}";
    </script>
    
@endpush

@push('myscript')

<script type="text/javascript" src="{{asset('assets/cms/js/domain.js')}}"></script>

@endpush

@section('content')

    <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
        <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <span class="kt-portlet__head-icon">
                            <i class="flaticon-symbol"></i>
                        </span>
                        <h3 class="kt-portlet__head-title">
                            Danh sách
                        </h3>
                    </div>
                    
                    <div class="kt-portlet__head-toolbar">
                        <div class="kt-portlet__head-wrapper">
                            <div class="kt-portlet__head-actions">&nbsp;
                                <a href="{{ route('domain.create') }}" class="btn btn-brand btn-elevate btn-icon-sm">
                                    <i class="la la-plus"></i>
                                    Thêm mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="kt-portlet__body">

                    <!--begin: Datatable -->
                    <table class="table table-striped- table-bordered table-hover table-checkable" id="kt_table_1">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Domain</th>
                            <th>Giá</th>
                            <th>Giá khuyến mãi [ Nếu có]</th>
                            <th>Phổ biến</th>
                            <th>Việt Nam</th>
                            <td>Quốc tế</td>
                            <td>Tắt/Mở kích hoạt</td>
                            <td>Thao tác</td>
                        </tr>
                        </thead>
                        <tbody>
                        @if(count($domains)>0)
                            @foreach($domains as $key => $domain)
                                <tr class="item-domain" data-id="{{$domain->id}}">
                                    <td>{{++$key}}</td>
                                    <td>
                                        {{$domain->domain}}
                                    </td>
                                    <td>
                                        <?php echo number_format($domain->price)?>đ
                                    </td>
                                    <td>
                                        <?php echo number_format($domain->sale_off)?>đ
                                    </td>
                                    <td>
                                        <input type="checkbox" name="phobien" class="phobien" id="type" value="1" @if($domain->phobien == 1) checked @endif>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="vietnam" class="vietnam" id="type" value="1" @if($domain->vietnam == 1) checked @endif>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="quocte" class="quocte" id="type" value="1" @if($domain->quocte == 1) checked @endif>
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        @if($domain->status == 1)
                                        <span class="kt-link js-change-status text-success" data-url="{{route('status.domain.edit')}}" data-key="{{$domain->status}}" data-id="{{$domain->id}}">Đang hoạt động</span>
                                        @else
                                        <span class="kt-link js-change-status text-danger" data-url="{{route('status.domain.edit')}}" data-key="{{$domain}}" data-id="{{$domain->id}}">Không hoạt động</span>
                                        @endif
                                    </td>
                                    <td class="" style="cursor: pointer">
                                        <a href="{{route('domain.detail', $domain->id)}}" class="kt-link" title="Xem chi tiết">Chỉnh sửa</a>
                                        |
                                        <span class="kt-link js-delete text-danger" data-url="{{route('domain.delete', $domain->id)}}" data-id="{{$domain->id}}">Xóa</span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center">Chưa có dữ liệu</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

