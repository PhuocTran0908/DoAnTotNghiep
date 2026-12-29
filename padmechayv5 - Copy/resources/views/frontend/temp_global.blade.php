<!-- Temp popup contact service -->
@php
$show_popupcontact = false;
@endphp
@if($show_popupcontact == true)
<template id="js-temp_popup_contact">
  <div class="box-popup-contact">
    <form class="form form--contact" action="{{route('send.popupcontact')}}" id="form_price_contact" method="POST">
      @csrf
      <input type="hidden" name="title_contact" id="title_contact" class="form-control">
    <div class="form-group">
      <label>Họ tên*</label>
      <input type="text" name="customer_name" id="customer_name" class="form-control">
    </div>
    <div class="form-group">
      <label>Điện thoại*</label>
      <input type="text" name="customer_phone" id="customer_phone" class="form-control">
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="text" name="customer_email" id="customer_email" class="form-control">
    </div>
    <div class="form-group">
      <label>Nội dung</label>
      <textarea name="customer_message" id="customer_message" class="form-control" style="height: 70px">
      </textarea>
    </div>
    </form>
  </div>
</template>
@endif