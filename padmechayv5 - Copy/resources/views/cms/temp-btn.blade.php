<div class="kt-subheader kt-grid__item" id="kt_subheader">
    <div class="kt-subheader__main">
        <h3 class="kt-subheader__title">
            {{$title ?? ''}}
        </h3>
        <span class="kt-subheader__separator kt-hidden"></span>
    </div>
    <div class="kt-portlet__head-toolbar" style="padding-top: 8px;">
        @if(empty($no_exit))
        <a href="{{$url_exit ?? '#'}}" class="btn-exit btn btn-clean kt-margin-r-10">
            <i class="la la-arrow-left"></i>
            <span class="kt-hidden-mobile">Thoát</span>
        </a>
        @endif
        <div class="btn-group">
            @if($save_draft == true)
            <button type="button" class="btn-save_draft btn btn-secondary button-submit kt-spinner--v2 kt-spinner--sm kt-spinner--brand" data-status="draft" data-type="edit">
                <i class="la la-cloud"></i>Lưu nháp
            </button>
            @endif

            @if(empty($no_save))
                @if(isset($_GET['db_save']))
                <button type="button" class="btn btn-primary btn-test kt-spinner--v2 kt-spinner--sm kt-spinner--brand" data-status="published" @if(isset($is_edit)) data-type="edit" @endif>
                    <i class="la la-check"></i>Lưu
                </button>
                @else
                <button type="@if(isset($is_submit)){{'submit'}}@else{{'button'}}@endif"
                        class="btn btn-primary @if(isset($btn_class)) {{$btn_class}} @else button-submit @endif kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                        data-status="published" @if(isset($is_edit)) data-type="edit" @endif>
                    <i class="la la-check"></i>Lưu
                </button>
                @endif
            @endif
            
            @if(empty($no_saveOut))
            <button type="@if(isset($is_submit)){{'submit'}}@else{{'button'}}@endif"
                    class="btn btn-danger @if(isset($btn_class)) {{$btn_class}} @else button-submit @endif kt-spinner--v2 kt-spinner--sm kt-spinner--brand"
                    data-status="published" data-event="save-out" @if(isset($is_edit)) data-type="edit" @endif>
                <i class="la la-check"></i>Lưu & thoát
            </button>
            @endif
        </div>
    </div>
</div>