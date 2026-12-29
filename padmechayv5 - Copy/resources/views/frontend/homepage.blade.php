@extends('frontend.layout.layout')
@push('mystyle')
    @if(!empty($schema_breadrum_detail_landingpage))
        {!!$schema_breadrum_detail_landingpage->data!!}
    @endif
@endpush
@section('content')
    <div class="main-content-wrapper landing-page">
        @if(!empty($modules))
            @foreach($modules as $module)
                @php
                $convertArr = explode('|', trim($module, '|'));
                @endphp

                @if(count($convertArr) > 1)
                    @php
                        $count_blades = count($convertArr);
                        $grid_number = 'grid grid_' . $count_blades;
                    @endphp
                    <div class="container section-in-col">
                        <div class="row row-item-section {{$grid_number}}">
                            @foreach($convertArr as $blade)
                                @if(view()->exists('frontend.components.'.$blade))
                                    @include('frontend.components.'.$blade)
                                @endif
                            @endforeach
                        </div>
                    </div>
                @else
                    @if(view()->exists('frontend.components.'.$module))
                        @include('frontend.components.'.$module)
                    @endif
                @endif
            @endforeach
        @endif
        @if(!empty($seeding))
            @include('frontend.components.seeding')
        @endif
    </div>
@endsection
