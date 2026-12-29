@extends('cms.layout')

@push('mystyle')
<link href="{{asset('assets/cta/style.css')}}" rel="stylesheet" type="text/css"/>
@endpush

@push('myscript')
<script type="text/javascript">
    const clickSocial = '{{route("cta.clickSocial")}}';
    const urlSort = '{{route("post.cta.sort")}}';
    const statusCtaSocialLap = '{{route("post.cta.showLap")}}';
    const statusCtaSocialMb = '{{route("post.cta.showMb")}}';
    const delSocial = '{{route("post.cta.delete")}}';
    const urlPost = '{{route("post.cta.add")}}';
    const urlList = '{{route("cta.list")}}';
</script>
<script src="{{asset('assets/cta/style.js')}}" type="text/javascript"></script>
@endpush

@section('content')

<?php
$show_type = false;
?>

@php
$title = 'Lịch sử click';
$url_exit = route('cta.list');
$save_draft = false;
$no_btn_save = true;
//$is_edit = true;

//$is_submit = true;
@endphp
@include('cms.temp-btn')

<div class="box-socials-cl detail-social kt-content kt-grid__item kt-grid__item--fluid">
    <div class="content-page">

        <?php

            //Day week
            $monday = strtotime("last monday");
            $monday = date('w', $monday)==date('w') ? $monday + 7*86400 : $monday;
            $sunday = strtotime(date("Y-m-d",$monday) . " +6 days");
            $startW = strtotime(date("Y-m-d 00:00:00", $monday));
            $endW = strtotime(date("Y-m-d 23:59:59", $sunday));
            //End day week

            //Days month
            $dateOfEndMon = explode('-', date("Y-m-t"))[2];
            //echo $start_mon;
            
            $arr_dateW = [];
            $countW = 1;
            $keydayCurrent_OfW = 0;
            $dateCurrent = date("d");
            
            for($i = 1; $i <= $dateCurrent; $i++)
            {
                $date = $i;
                if($i < 10)
                {
                    $date = '0' . $date;
                }
                $dateItem = date("Y-m-" . $date);
                
                if($dateItem == date("Y-m-d"))
                {
                    $keydayCurrent_OfW = $countW;
                }
                
                $dateWeek = date('l', strtotime($dateItem));
                
                $arr_dateW[$countW][$dateWeek] = $dateItem;
                if($dateWeek == 'Sunday')
                {
                    $countW++;
                }
            }
            
            //Day of week of mon year
            
            $monCurrent = date("m");
            $arr_dateMon = [];
            $countW_OfMon = 1;
            $keydayCurrent_OfWM = 0;
            
            for($m = 1; $m <= $monCurrent; $m++)
            {
                $mon_item = $m;
                if($m < 10)
                {
                    $mon_item = '0' . $mon_item;
                }
                
                $dateOfEndMon_Year = explode('-', date("Y-".$mon_item."-t"))[2];
                
                for($d = 1; $d <= $dateOfEndMon_Year; $d++)
                {
                    $date = $d;
                    if($d < 10)
                    {
                        $date = '0' . $date;
                    }
                    $dateItem = date("Y-".$mon_item."-" . $date);
                    
                    $dateWeek = date('l', strtotime($dateItem));
                    
                    if($m != $monCurrent || ($m == $monCurrent && $d <= $dateCurrent))
                    {
                        $arr_dateMon[$m][$countW_OfMon][$dateWeek] = $dateItem;
                        if($dateWeek == 'Sunday')
                        {
                            $countW_OfMon++;
                        }
                    }
                }
                $countW_OfMon = 1;
            }
            
            if(isset($_GET['month']) && !empty($_GET['month']) && $_GET['sr_week'] == '')
            {
                $m = $_GET['month'];
                if($m < 10)
                {
                    $m = ltrim($m, '0');
                }
                $arr_dateW = $arr_dateMon[$m];
            }
            
            //dd($arr_dateMon);
        ?>
        
        <div class="col-lg-12 mb-3">
            <form method="get" action="{{route('cta.clickSocial')}}">
                <div class="row">
                    <input type="hidden" class="form-control" name="type" value="<?php echo $_GET['type'] ?>">
                    <input type="hidden" class="form-control" name="month" value="<?php echo date('m'); ?>">
                    <div class="<?php if(isset($_GET['month'])) echo 'col-lg-2'; else echo 'col-lg-3'; ?>">
                        <input type="date" class="form-control" name="date" data-date-format="yyyy-mm-dd" value="<?php echo $_GET['date'] ?? '' ?>">
                    </div>
                    <div class="col-lg-3">
                        <select class="form-control" name="sr_week">
                            <option value="">Tất cả các tuần</option>
                            <?php
                            foreach ($arr_dateW as $key => $value) {
                                $count_date = count($value);
                                $firstKey = array_key_first($value);
                                $lastKey = array_key_last($value);
                                $begin_date = $value[$firstKey];
                                $end_date = $value[$lastKey];
                                $js = json_encode($value);
                            ?>
                            <option value='<?php echo $key; ?>' <?php if(isset($_GET['sr_week']) && $_GET['sr_week'] == $key) echo 'selected'; //if($keydayCurrent_OfW == $key) echo 'selected'; ?>><?php echo 'Tuần '. $key . ' [ ' . $begin_date . ' đến ' . $end_date . ' ]'; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <select class="form-control" id="sr_month">
                            <?php
                            foreach ($arr_dateMon as $key => $value)
                            {
                                $mon = ($key < 10) ? '0' . $key : $key;
                            ?>
                            <option value='<?php echo json_encode($value); ?>' data-mon="<?php echo $mon;?>" <?php if(isset($_GET['month']) && $_GET['month'] == $mon || $monCurrent == $key) echo 'selected';//if($monCurrent == $key) echo 'selected'; ?>><?php echo 'Tháng '. $key; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <select class="form-control" name="sr_ip">
                            <option value="">Tìm theo địa chỉ IP</option>
                            <?php
                            foreach ($arr_ip as $key => $value) {
                            ?>
                            <option value="<?php echo $value; ?>" <?php if(isset($_GET['sr_ip']) && $_GET['sr_ip'] == $value) echo 'selected'; ?>><?php echo $value; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="<?php if(isset($_GET['month'])) echo 'col-lg-3'; else echo 'col-lg-2'; ?>">
                        <?php 
                        if(isset($_GET['month']))
                        { 
                        ?>
                        <a href="{{route('cta.clickSocial') . '?type=' . $_GET['type']}}" class="btn btn-cancel">Hủy tìm</a>
                        <?php
                        } 
                        ?>
                        <button type="submit" class="btn btn-schema m-0">Tìm kiếm</button>
                    </div>
                </div>
            </form>
        </div>
        
        <?php
        if(!empty($result))
        {
        ?>
        
        <div class="col-lg-12">
            <table>
                    <thead>
                        <tr>
                            <th class="active" width="20%">Loại</th>
                            <th class="active" width="20%">Ngày</th>
                            <th class="active" width="20%">Tuần</th>
                            <th class="active" width="20%">Ip</th>
                            <th class="active" width="20%">Số lần click</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(count($result) > 0)
                        {
                            foreach ($result as $key => $value) {
                            ?>
                                <tr class="js-parent">
                                    <td class="text-center">
                                        <?php
                                        if(!empty($value->type)){
                                            echo $value->type;
                                        }else{
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $value->updated_at; ?>
                                    </td>
                                    <td>
                                        <?php echo 'Tuần ' . $value->week; ?>
                                    </td>
                                    <td>
                                        <?php echo $value->ip ?>
                                    </td>
                                    <td>
                                        <?php echo $value->click ?>
                                    </td>
                                </tr>
                            <?php
                            }
                        }
                        else{
                            ?>
                            <tr>
                                <td colspan="5">Không có dữ liệu</td>
                            </tr>
                            <?php
                        }
                        ?>
                        
                    </tbody>
                </table>
        </div>
        <?php
        }
        else{
            echo 'Không có dữ liệu';
        }
        ?>
    </div>
</div>

@endsection