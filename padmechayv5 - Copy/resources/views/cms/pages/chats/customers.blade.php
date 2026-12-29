@extends('cms.pages.chats.layout')

@section('content')

@push('mystyle')
    <script type="text/javascript">
        const urlListChat = '{{route("chats.list")}}';
        const urlReplyChat = '{{route("chats.sendMessage")}}';
        const urlReply = '{{route("chats.reply")}}';
        const urlFinish = '{{route("chats.finish")}}';
        const urlBlock = '{{route("chats.block")}}';
        const urlUpdateStatusMess = '{{route("chats.updateStatusMess")}}';
    </script>
@endpush

@push('myscript')
    <script src="{{asset('assets/cms/vendors/custom/datatables/datatables.bundle.js')}}" type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            $("#filter_category").select2({
                placeholder: "Chọn"
            })
            $('#list_customers').DataTable({
                "language": {
                    "lengthMenu": "Hiển thị _MENU_ bản ghi mỗi trang",
                    "zeroRecords": "Không có dữ liệu",
                    "info": "Trang _PAGE_ / _PAGES_",
                    "infoEmpty": "Không có dữ liệu",
                    "infoFiltered": "(filtered from _MAX_ total records)"
                },
                order: [[0, 'desc']],
                pageLength: 50,
                columnDefs: [{
                    targets: [ 6 ],
                    orderData: [ 6, 0 ]
                }]
            });
        });
    </script>
@endpush

    @php

    $svg_image = '<svg xmlns="http://www.w3.org/2000/svg" class="image-svg" height="511pt" viewBox="0 -21 511.98744 511" width="511pt"><path d="m377.652344 469.828125c-4.03125 0-8.148438-.511719-12.226563-1.578125l-329.898437-88.34375c-25.449219-7.019531-40.617188-33.34375-33.960938-58.773438l36.265625-139.070312c2.21875-8.535156 10.945313-13.71875 19.519531-11.433594 8.535157 2.21875 13.675782 10.964844 11.4375 19.519532l-36.269531 139.09375c-2.238281 8.574218 2.859375 17.425781 11.394531 19.773437l329.707032 88.300781c8.46875 2.238282 17.214844-2.796875 19.433594-11.222656l11.261718-45.441406c2.136719-8.574219 10.796875-13.78125 19.371094-11.6875 8.578125 2.132812 13.804688 10.792968 11.691406 19.367187l-11.304687 45.65625c-5.699219 21.609375-25.152344 35.839844-46.421875 35.839844zm0 0"/><path d="m463.988281 341.828125h-330.667969c-26.472656 0-48-21.527344-48-48v-245.335937c0-26.472657 21.527344-48 48-48h330.667969c26.472657 0 48 21.527343 48 48v245.335937c0 26.472656-21.527343 48-48 48zm-330.667969-309.335937c-8.832031 0-16 7.167968-16 16v245.335937c0 8.832031 7.167969 16 16 16h330.667969c8.832031 0 16-7.167969 16-16v-245.335937c0-8.832032-7.167969-16-16-16zm0 0"/><path d="m191.988281 149.828125c-23.53125 0-42.667969-19.136719-42.667969-42.667969s19.136719-42.667968 42.667969-42.667968 42.664063 19.136718 42.664063 42.667968-19.132813 42.667969-42.664063 42.667969zm0-53.335937c-5.890625 0-10.667969 4.78125-10.667969 10.667968 0 5.886719 4.777344 10.667969 10.667969 10.667969 5.886719 0 10.664063-4.78125 10.664063-10.667969 0-5.886718-4.777344-10.667968-10.664063-10.667968zm0 0"/><path d="m101.746094 320.066406c-4.09375 0-8.191406-1.558594-11.304688-4.691406-6.25-6.25-6.25-16.386719 0-22.636719l96.425782-96.425781c14.59375-14.59375 38.335937-14.59375 52.90625 0l25.792968 25.792969 79.230469-95.105469c7.082031-8.492188 17.472656-13.398438 28.503906-13.460938 11.859375-.660156 21.460938 4.734376 28.605469 13.121094l106.199219 123.902344c5.757812 6.699219 4.96875 16.8125-1.730469 22.570312-6.71875 5.761719-16.808594 4.972657-22.570312-1.726562l-106.238282-123.945312c-1.410156-1.6875-3.136718-1.601563-4.097656-1.902344-.914062 0-2.6875.277344-4.09375 1.941406l-90.453125 108.589844c-2.882813 3.453125-7.082031 5.546875-11.5625 5.738281-4.566406.253906-8.875-1.496094-12.035156-4.671875l-38.183594-38.1875c-2.710937-2.710938-4.949219-2.710938-7.660156 0l-96.425781 96.40625c-3.117188 3.132812-7.210938 4.691406-11.308594 4.691406zm0 0"/></svg>';

    $svg_attachmentfile = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="attachment-svg" x="0px" y="0px" viewBox="0 0 52.623 52.623" style="enable-background:new 0 0 52.623 52.623;" xml:space="preserve">
    <path d="M14.371,52.623c-3.535,0-6.849-1.368-9.332-3.852s-3.852-5.797-3.852-9.332c0-3.534,1.368-6.848,3.852-9.331L32.333,2.814  c3.905-3.903,9.973-3.728,14.114,0.413c4.141,4.141,4.319,10.208,0.414,14.114L21.22,42.982c-2.407,2.407-6.327,2.411-8.738,0  c-2.409-2.41-2.408-6.33,0-8.738l17.369-17.369c0.586-0.586,1.535-0.586,2.121,0c0.586,0.586,0.586,1.535,0,2.121L14.603,36.365  c-1.239,1.239-1.239,3.256,0,4.496c1.241,1.239,3.257,1.237,4.496,0L44.74,15.22c2.695-2.696,2.518-6.94-0.414-9.872  s-7.176-3.109-9.872-0.413L7.16,32.229c-1.917,1.917-2.973,4.478-2.973,7.21c0,2.733,1.056,5.294,2.973,7.211  s4.478,2.973,7.211,2.973c2.732,0,5.293-1.056,7.21-2.973l27.294-27.294c0.586-0.586,1.535-0.586,2.121,0s0.586,1.535,0,2.121  L23.702,48.771C21.219,51.254,17.905,52.623,14.371,52.623z"/>
    </svg>';

    $svg_threeDots = '<svg xmlns="http://www.w3.org/2000/svg" class="threeDots-svg" enable-background="new 0 0 515.555 515.555" height="512" viewBox="0 0 515.555 515.555" width="512"><path d="m303.347 18.875c25.167 25.167 25.167 65.971 0 91.138s-65.971 25.167-91.138 0-25.167-65.971 0-91.138c25.166-25.167 65.97-25.167 91.138 0"/><path d="m303.347 212.209c25.167 25.167 25.167 65.971 0 91.138s-65.971 25.167-91.138 0-25.167-65.971 0-91.138c25.166-25.167 65.97-25.167 91.138 0"/><path d="m303.347 405.541c25.167 25.167 25.167 65.971 0 91.138s-65.971 25.167-91.138 0-25.167-65.971 0-91.138c25.166-25.167 65.97-25.167 91.138 0"/></svg>';

    $svg_bookmark = '<svg xmlns="http://www.w3.org/2000/svg" height="30" viewBox="-58 0 404 404.54235" width="30"><path d="m277.527344 0h-267.257813c-5.519531 0-10 4.476562-10 10v374.527344c-.007812 7.503906 4.183594 14.378906 10.855469 17.808594 6.675781 3.425781 14.707031 2.828124 20.796875-1.550782l111.976563-80.269531 111.980468 80.265625c6.09375 4.371094 14.117188 4.964844 20.789063 1.539062 6.667969-3.425781 10.863281-10.296874 10.863281-17.792968v-374.527344c0-5.523438-4.480469-10-10.003906-10zm-10 384.523438-117.796875-84.441407c-3.484375-2.496093-8.171875-2.496093-11.652344 0l-117.800781 84.445313v-364.527344h247.25zm0 0"/></svg>';

    $svg_dropdown = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="dropdown-svg" x="0px" y="0px" viewBox="0 0 512.011 512.011" style="enable-background:new 0 0 512.011 512.011;" xml:space="preserve">
    <g>
        <g>
            <path d="M505.755,123.592c-8.341-8.341-21.824-8.341-30.165,0L256.005,343.176L36.421,123.592c-8.341-8.341-21.824-8.341-30.165,0    s-8.341,21.824,0,30.165l234.667,234.667c4.16,4.16,9.621,6.251,15.083,6.251c5.462,0,10.923-2.091,15.083-6.251l234.667-234.667    C514.096,145.416,514.096,131.933,505.755,123.592z"/>
        </g>
    </g>
    </svg>';

    $svg_print = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="svg-print" height="15" width="15" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
    <g>
      <g>
        <path d="M329.956,399.834H182.044c-9.425,0-17.067,7.641-17.067,17.067s7.641,17.067,17.067,17.067h147.911    c9.425,0,17.067-7.641,17.067-17.067S339.381,399.834,329.956,399.834z"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M329.956,346.006H182.044c-9.425,0-17.067,7.641-17.067,17.067s7.641,17.067,17.067,17.067h147.911    c9.425,0,17.067-7.641,17.067-17.067S339.381,346.006,329.956,346.006z"/>
      </g>
    </g>
    <g>
      <g>
        <path d="M472.178,133.907h-54.303V35.132c0-9.425-7.641-17.067-17.067-17.067H111.192c-9.425,0-17.067,7.641-17.067,17.067v98.775    H39.822C17.864,133.907,0,151.772,0,173.73v171.702c0,21.958,17.864,39.822,39.822,39.822h54.306v91.614    c0,9.425,7.641,17.067,17.067,17.067h289.61c9.425,0,17.067-7.641,17.067-17.067v-91.614h54.306    c21.958,0,39.822-17.864,39.822-39.822V173.73C512,151.773,494.136,133.907,472.178,133.907z M128.258,52.199h255.483v81.708    H128.258V52.199z M383.738,459.801H128.262c0-3.335,0-135.503,0-139.628h255.477C383.738,324.402,383.738,456.594,383.738,459.801    z M400.808,234.122h-43.443c-9.425,0-17.067-7.641-17.067-17.067s7.641-17.067,17.067-17.067h43.443    c9.425,0,17.067,7.641,17.067,17.067S410.234,234.122,400.808,234.122z"/>
      </g>
    </g>
    </svg>';

    @endphp
    
    <table class="table_scroll list_sample_table" id="list_customers">
       <thead>
          <tr>
             <th class="list_template_table__name">Họ tên / ID</th>
             <th class="list_template_table__scope">Địa chỉ Email</th>
             <th class="list_template_table__scope">Điện thoại</th>
             <th class="list_template_table__action" width="150">Thời gian mở hội thoại</th>
             <th class="list_template_table__action">Chi tiết</th>
             <th class="list_template_table__scope" width="200">Đơn hàng</th>
          </tr>
       </thead>
       <tbody>
           @if(!empty($customers))
              @foreach($customers as $key => $item)
                @php
                 $email = $item->email;
                 
                 $phone = null;
                 
                 if($item->phone != '')
                 {
                    $phone = explode(',', $item->phone);
                 }
                @endphp
                <tr>
                    <td>{{$item->name ?? $item->id}}</td>
                    <td>{{$email}}</td>
                    <td>
                        @if(!empty($phone))
                            @foreach($phone as $keyP => $itemP)
                                <p>{{$itemP}}</p>
                            @endforeach
                        @else
                            Trống
                        @endif
                    </td>
                    <td>{{$item->created_at}}</td>
                    <td>
                        <a href="{{route('chats.list')}}?id={{$item->id}}" data-id="{{$item->id}}">Chi tiết</a>
                    </td>
                    <td>
                      @if(count($item->orders) > 0)
                        @foreach($item->orders as $key => $order)
                        <div class="item-order-customer">
                          <a href="/cms/order/detail/{{$order->order_id}}" target="_blank"><b>{{$order->order_code}}</b></a>
                          <button class="btn-schema btn-schema-small btn_print_item_order cursor"
                          data-customer_id="{{$order->customer_id}}"
                          data-order_customer="{{$order->order_customer}}"
                          data-order_address="{{$order->order_address}}"
                          data-order_phone="{{$order->order_phone}}"
                          data-order_email="{{$order->order_email}}"
                          data-order_note="{{$order->order_note}}"
                          data-order_content="{{$order->order_content}}" title="In đơn">
                            {!!$svg_print!!}
                          </button>
                        </div>
                        @endforeach
                      @else
                        Chưa có đơn hàng
                      @endif
                    </td>
                </tr>
              @endforeach
          @else
              <td colspan="4">Chưa có dữ liệu</td>
          @endif
       </tbody>
    </table>

    <!-- html in đơn hàng -->
    <template id="js-list-order_table">

        <div class="mb-2">
          <b>Thông tin người nhận</b>
        </div>

        <table class="table_scroll customer_table">
          <tr>
            <td width="100">Họ và tên</td>
            <td>_Name_</td>
          </tr>
          <tr>
            <td width="100">Số điện thoại</td>
            <td>_Phone_</td>
          </tr>
          <tr>
            <td width="100">Email</td>
            <td>_Email_</td>
          </tr>
          <tr>
            <td width="100">Địa chỉ</td>
            <td>_Address_</td>
          </tr>
          <tr>
            <td width="100">Ghi chú</td>
            <td>_Note_</td>
          </tr>
        </table>
        <div class="title-table">
          <b>Chi tiết đơn hàng</b>
        </div>
        <table class="table_scroll order_table">
          <thead>
            <tr>
              <td><b>STT</b></td>
              <td><b>Sản phẩm</b></td>
              <td><b>Giá</b></td>
              <td><b>Số lượng</b></td>
              <td><b>Tổng</b></td>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
    </template>

    @include('cms.components.modal')

@endsection
