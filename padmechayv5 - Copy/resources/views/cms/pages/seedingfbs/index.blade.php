@extends($data->layout)
@extends('cms.layout')
@push('myscript')

@endpush
@push('mystyle')
    <style>
        .product-thumbnail {
            width: 100px;
        }
    </style>
@endpush
@section('content')
  <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{ $data->title }}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/admin">Trang Quản Trị</a></li>
              <li class="breadcrumb-item active">{{ $data->title }}</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    @php
      $seeding = $data['seeding'];
    @endphp

    <!-- Main content -->
    <section class="content">


	  <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ $data->title }}</h3>

          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fas fa-minus"></i></button>
          </div>
        </div>
        <div class="card-body p-0">
          <table class="table table-striped projects">
              <thead>
                  <tr>
                  <th style="width: 1%">
                        STT
                      </th>
                      <th>
                        Ảnh đại diện
                      </th>
                      <th>
                        Tên seeding
                      </th>
                      <th>
                        Nội dung
                      </th>
                      <th>
                        Thời gian
                      </th>
                      <th>
                        Likes
                      </th>
                      <th style="width: 20%">
                        
                      </th>
                  </tr>
              </thead>
              <tbody>

                  @foreach($seeding as $key => $item)
                    @php
                      $images = $item->images ?? asset('assets/admin/dist/img/no_image.png');
                    @endphp
                    <tr>
                      <td> {{ ($key + 1) }} </td>
                      <td> <img style="width:85px; margin: 0 auto" src="{{ $images }}"> </td>
                      <td>
                        <a href="{{ route('seeding.edit',$item->id) }}"> {{ $item->name }} </a>
                      </td>
                      <td>
                        <a href="{{ route('seeding.edit',$item->id) }}"> {{ $item->content }} </a>
                      </td>
                      <td>
                        <a href="{{ route('seeding.edit',$item->id) }}"> {{ $item->time }} </a>
                      </td> 
                      <td>
                        <a href="{{ route('seeding.edit',$item->id) }}"> {{ $item->likes }} </a>
                      </td> 
                      
                      <td class="project-actions text-right">
                        <a class="btn btn-primary btn-sm hide" href="{{ route('seeding.show',$item->id) }}">
                          <i class="fas fa-folder"></i> Xem
                        </a>
                        <a class="btn btn-info btn-sm" href="{{ route('seeding.edit',$item->id) }}">
                          <i class="fas fa-pencil-alt"></i> Sửa
                        </a>
                        <button type="button" class="btn btn-danger btn-sm deleteItemModal" data-toggle="modal" data-target="#modal-danger-delete" data-id="{{ $item->id }}" data-url="admin/seeding/{{ $item->id }}">
                          <i class="fas fa-trash"></i> Xóa
                        </button>
                    </td>
                    </tr>
                  @endforeach

              </tbody>
          </table>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
          <nav aria-label="Contacts Page Navigation">
            <ul class="pagination justify-content-center m-0">
              {{ $seeding->appends( request()->query() )->links() }}
            </ul>
          </nav>
        </div>
        <!-- /.card-footer -->

      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
@endsection
