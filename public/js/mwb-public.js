jQuery(document).ready(function($){
    jQuery('.mwb-mbfw-user-booking-meta-data-listing').slideUp();
    jQuery('.mwb-mbfw-ser-booking-toggler').on('click',function(){
        jQuery(this).toggleClass('booking-toggler-reverse');
        jQuery(this).siblings('.mwb-mbfw-user-booking-meta-data-listing').slideToggle('slow');
    })



    
    jQuery('.single_add_to_cart_button').on('click',function(e){
       
        dataaa =  jQuery('#wps_booking_single_calendar_form').val();
        if ( dataaa != '' ) {
            if ( dataaa != undefined ) {

                $check_valid = dataaa.split(' ');
                if ( $check_valid.length == 1 ) {
                    jQuery('#wps_booking_single_calendar_form').val('');
                    alert( mwb_mbfw_public_obj.validation_message );
                    e.preventDefault();
                }

            }
        }
    })
  
   

    if( mwb_mbfw_public_obj.daily_start_time != '' && mwb_mbfw_public_obj.daily_end_time != '' ) {
        
        $('.mwb_mbfw_time_date_picker_frontend').datetimepicker({
            format  : 'd-m-Y H:00',
            minTime: mwb_mbfw_public_obj.daily_start_time,
            maxTime : mwb_mbfw_public_obj.daily_end_time + 1,
        });
    }
    jQuery('#wps_booking_single_calendar_form').on('blur',function(){
        
        dataaa =  jQuery('#wps_booking_single_calendar_form').val();
        if ( dataaa != '' ) {
            
            if ( mwb_mbfw_public_obj.booking_slot_array_max_limit[dataaa] != undefined ) {
                length_limit = mwb_mbfw_public_obj.booking_slot_array_max_limit[dataaa];
                jQuery('.qty').attr('max',length_limit);
            }
        }
    })


    var booking_product = mwb_mbfw_public_obj.booking_product;
    if (booking_product == 'yes') {
        
        jQuery('.cart .single_add_to_cart_button').prop('disabled', true);
        jQuery(document).on('change', '.mwb_mbfw_time_date_picker_frontend', function () {
            if (jQuery('#mwb-mbfw-booking-from-time').val() == '' || jQuery('#mwb-mbfw-booking-to-time').val() == '') {
                
                jQuery('.cart .single_add_to_cart_button').prop('disabled', true);
            } else {
                jQuery('.cart .single_add_to_cart_button').prop('disabled', false);
            }
        });

       
        




        $(document).on('focusout blur keydown paste focus mousedown mouseover mouseout', '.mwb-mbfw-cart-page-data', function () {

          
            if ( jQuery('#wps_booking_single_calendar_form').val() != undefined ) {
                if (jQuery('#wps_booking_single_calendar_form').val() == '') {
                
                    jQuery('.cart .single_add_to_cart_button').prop('disabled', true);
                } else {
                    jQuery('.cart .single_add_to_cart_button').prop('disabled', false);
                }
            }

            if ( jQuery('#wps_booking_single_calendar_form_').val() != undefined ) {
                if (jQuery('#wps_booking_single_calendar_form_').val() == '') {
                
                    jQuery('.cart .single_add_to_cart_button').prop('disabled', true);
                } else {
                    jQuery('.cart .single_add_to_cart_button').prop('disabled', false);
                }
            }
        
            if ( jQuery('#mwb-mbfw-booking-from-time').val() != undefined ) {
                if (jQuery('#mwb-mbfw-booking-from-time').val() == '' || jQuery('#mwb-mbfw-booking-to-time').val() == '') {
                
                    jQuery('.cart .single_add_to_cart_button').prop('disabled', true);
                } else {
                    jQuery('.cart .single_add_to_cart_button').prop('disabled', false);
                }
            }
           
        });
    }

    var upcoming_holiday = mwb_mbfw_public_obj.upcoming_holiday[0];
    var is_pro_active = mwb_mbfw_public_obj.is_pro_active
    var available_dates = mwb_mbfw_public_obj.single_available_dates;
    var from_time = '';
    var to_time = '';
         from_time =  'mwb-mbfw-booking-from-time';
         to_time =  'mwb-mbfw-booking-to-time';
    const time_format =('twelve_hour' == mwb_mbfw_public_obj.wps_diaplay_time_format )? false:true;
	const fp_date_fmt = mwb_mbfw_public_obj.flatpickr_date_format || 'd-m-Y';
	const date_time_format = ( 'twelve_hour' == mwb_mbfw_public_obj.wps_diaplay_time_format ) ? fp_date_fmt + " h:i K" : fp_date_fmt + " H:i";

    if( is_pro_active != 'yes' ) {

        if( upcoming_holiday.length > 0 ){

            if ( jQuery('.wps_single_cal_hourly').length > 0 ) {
                

                flatpickr('#mwb-mbfw-booking-from-time', {  
                    enableTime: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                    dateFormat: date_time_format,
                    disableMobile: true,
                            
                    time_24hr: time_format,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                      if (upcoming_holiday.includes(dateString)) {
                        dayElem.classList.add("disabled-date");
                      }
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                    
                }); 
        
                flatpickr('#mwb-mbfw-booking-to-time', {  
                    
                    enableTime: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                    dateFormat: date_time_format,
                    time_24hr: time_format,
                    disableMobile: true,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                      if (upcoming_holiday.includes(dateString)) {
                        dayElem.classList.add("disabled-date");
                      }
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                }); 
            } else if ( mwb_mbfw_public_obj.mwb_mbfw_show_date_with_time == 'yes'){

                flatpickr('#'+from_time, {  
                    
                    enableTime: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                    dateFormat: date_time_format,
                    time_24hr: time_format,
                    disableMobile: true,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      if (upcoming_holiday.includes(dateString)) {
                        dayElem.classList.add("disabled-date");
                      }
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                      
                    
                    
                    },

                    
                    
                }); 
        
                flatpickr('#mwb-mbfw-booking-to-time', {  
                    enableTime: true,
                    
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                    dateFormat: date_time_format,
                    time_24hr: time_format,
                    disableMobile: true,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      if (upcoming_holiday.includes(dateString)) {
                        dayElem.classList.add("disabled-date");
                      }
                    if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                }); 


            } else {
                flatpickr('#'+from_time, {
                    disableMobile: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        },
                    dateFormat: fp_date_fmt,

                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                      if (upcoming_holiday.includes(dateString)) {
                        dayElem.classList.add("disabled-date");
                      }
                     
                    if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                      if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                        }else{
                            dayElem.classList.add("wps-unavailable-day");
                                dayElem.classList.add("disabled-date");
                        }
                    },
                    
                }); 
        
                flatpickr('#'+to_time, {
                    disableMobile: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        },
                    dateFormat: fp_date_fmt,

                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                      if (upcoming_holiday.includes(dateString)) {
                        dayElem.classList.add("disabled-date");
                      }
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                }); 
            }
           
    
        } else{
            if ( jQuery('.wps_single_cal_hourly').length > 0 ) {
                

                flatpickr('#'+from_time, {  
                    enableTime: true,
                    
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                    dateFormat: date_time_format,
                    time_24hr: time_format,
                    disableMobile: true,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        
                        dObj = dayElem.dateObj;
                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                    
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                    
                    
                });
        
                flatpickr('#'+to_time, {  
                    
                    enableTime: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                        dateFormat: date_time_format,
                    disableMobile: true,
                    time_24hr: time_format,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      

                    
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                }); 
            }else if ( mwb_mbfw_public_obj.mwb_mbfw_show_date_with_time == 'yes'){

                flatpickr('#'+from_time, {  
                    
                    enableTime: true,
                    disableMobile: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                        dateFormat: date_time_format,
                    time_24hr: time_format,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){

                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                    
                    
                }); 
        
                flatpickr('#'+to_time, {  
                    enableTime: true,
                    
                    disableMobile: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                        dateFormat: date_time_format,
                    time_24hr: time_format,
                    minTime: mwb_mbfw_public_obj.daily_start_time, 
                    maxTime: mwb_mbfw_public_obj.daily_end_time, 
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                    
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                }); 


            }
            else{
                flatpickr('#'+from_time, {
                    disableMobile: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        },
                    dateFormat: fp_date_fmt,
                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                    
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                    
                   
                }); 
        
                flatpickr('#'+to_time, {
                    disableMobile: true,
                    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        },
                    dateFormat: fp_date_fmt,

                    onDayCreate: function(dObj, dStr, fp, dayElem){
                        dObj = dayElem.dateObj;

                      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
                      
                      
                    
                      if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                        
                    }
                      
                      var date1 = new Date( mwb_mbfw_public_obj.today_date_check);
                      var date2 = new Date(dateString);
                      
                    
                    if (date1 <= date2) {
                    
                        dayElem.classList.add("wps-available-day");			
                    }else{
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.add("disabled-date");
                    }
                    },
                    
                }); 
            }

        }
       
   
    }

    var wps_available_slots = mwb_mbfw_public_obj.wps_available_slots;
    var booking_unit = mwb_mbfw_public_obj.booking_unit;
    var booking_unavailable = mwb_mbfw_public_obj.booking_unavailable;
    if (mwb_mbfw_public_obj.single_unavailable_dates==''){
        mwb_mbfw_public_obj.single_unavailable_dates.push("1970-01-01");
    }
    if (booking_unit === 'hour') {

        if (wps_available_slots != '') {
            
  
            flatpickr('#wps_booking_single_calendar_form', {  
                mode: "single",
                locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
                dateFormat: "Y-m-d",
                disableMobile: true,
                
                enable: available_dates ,
            
            
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    dObj = dayElem.dateObj;
                    // Convert the date string to match the format of availableDates and unavailableDates
                  var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
            
                  var selected_date = moment(dateString).format('D-M-Y');
                  var date_array = selected_date.split("-");
                  
                  var date = date_array[0];
                  var month = date_array[1];
                  var year = date_array[2];
                  
                  
                  
                  if (month.length === 1) {
                      month = '0' + month;
                  }
                  if (date.length === 1) {
                    date = '0' + date;
                    }
                  var temp_date = date + '-' + month + '-' + year + ' ';
                  var temp_date1 = date + '-' + month + '-' + year ;

              if ( mwb_mbfw_public_obj.is_pro_active != ''){
                  var daywise_slot = [];
                if ( undefined != bfwp_public_param.wps_daywise_slot_available ) {
                    if (temp_date1 in bfwp_public_param.wps_daywise_slot_available) {
                        daywise_slot =(bfwp_public_param.wps_daywise_slot_available[temp_date1]);
                    }
                }
                  
                  if( Object.keys(daywise_slot).length > 0  ) { 
                      var date_slots =Object.values(daywise_slot);
                  } else {
                      var date_slots = wps_available_slots;

                  }
              } else {
                  var date_slots = wps_available_slots;
              }
              var count =0;
              var is_today_date = moment(temp_date1, 'DD-MM-YYYY').isSame(moment(), 'day');
              var current_time_hhmm = moment().format('HH:mm');
              //custom code
            if ( 'object' == typeof(date_slots)) {
                date_slots1 = Object.values(date_slots);
            } else {
                date_slots1 = date_slots;
            }
            for(let i=0; i< date_slots1.length; i++ ) {
                var slot_from = date_slots1[i]._from;
                var temp =  slot_from + ' - ' + date_slots1[i]._to;
                var temp_check = temp_date + temp;
                // Exclude past slots on today from the available count
                if (is_today_date && !moment(slot_from, "HH:mm").isAfter(moment(current_time_hhmm, "HH:mm"))) {
                    continue;
                }
                if (booking_unavailable.length > 0) {

                    if (!booking_unavailable.includes(temp_check)) {
                        count ++;


                    }
                } else {
                    count ++;
                }
            }




                  year_current = (dayElem.dateObj.getFullYear()).toString();
                  month_current =dayElem.dateObj.getMonth()+1;
                  var dateString__ = ("0" + dObj.getDate()).slice(-2)+ '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + dObj.getFullYear() ;
                if (count > 0 ){
                    if (mwb_mbfw_public_obj.single_available_dates_till != '' ) {
                        var datas_till= mwb_mbfw_public_obj.single_available_dates_till.split('-');
                        month_till = datas_till[1];
                        year_till = datas_till[2];
                
                        if ( moment( mwb_mbfw_public_obj.today_date, 'DD-MM-YYYY' ) <= moment( dateString__, 'DD-MM-YYYY' ) ) {

                            if ( moment( mwb_mbfw_public_obj.single_available_dates_till, 'DD-MM-YYYY' ) >= moment( dateString__, 'DD-MM-YYYY' ) ) {
                                if(mwb_mbfw_public_obj.wps_mbfw_day_and_days_upto_togather_enabled){
                                    if ( '1970-01-01' != available_dates[0] ) {
                                        if (available_dates.includes(dateString)) {
                
                                            if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                                dayElem.classList.add("wps-unavailable-day");
                                                dayElem.classList.add("disabled-date");
                                            } else {
                                                dayElem.classList.add("wps-available-day");
                                                dayElem.classList.remove("flatpickr-disabled");
                                            }
                                        }
                                    } else {
                                        if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                            dayElem.classList.add("wps-unavailable-day");
                                            dayElem.classList.add("disabled-date");
                                        } else{
                                            dayElem.classList.add("wps-available-day");
                                            dayElem.classList.remove("flatpickr-disabled");
                                        }  
                                    }
                
                                } else {
                
                                    if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                            dayElem.classList.add("wps-unavailable-day");
                                            dayElem.classList.add("disabled-date");
                                        } else{
                                            dayElem.classList.add("wps-available-day");
                                            dayElem.classList.remove("flatpickr-disabled");
                
                                    }
                                }
                
                
                            } else {
                                    dayElem.classList.add("flatpickr-disabled");
                            }
                        }
                    } else{
                        if (available_dates.includes(dateString)) {
                            if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                dayElem.classList.add("wps-unavailable-day");
                            
                                dayElem.classList.add("flatpickr-disabled");
                            } else{
                                dayElem.classList.add("wps-available-day");
                            }
                        
                        }
                    }
                } else{
                    dayElem.classList.add("wps-unavailable-day");
                        
                    dayElem.classList.add("flatpickr-disabled");
                }
                  
            
                
                  month =dayElem.dateObj.getMonth()+1;

                  if ( mwb_mbfw_public_obj.is_pro_active != ''){
                    if ( bfwp_public_param.global_unaviable_month.includes(month.toString())){
                        if ( moment( mwb_mbfw_public_obj.today_date, 'DD-MM-YYYY' ) <= moment( dateString__, 'DD-MM-YYYY' ) ) {
                            if ( bfwp_public_param.global_unaviable_day.includes( dObj.getDay().toString() ) || bfwp_public_param.upcoming_holiday.includes( dateString ) ){
                                dayElem.classList.add("wps-unavailable-day");
                                dayElem.classList.remove("wps-available-day");
                                dayElem.classList.add("flatpickr-disabled");
                            }
                        }
                        
                    } else if(bfwp_public_param.upcoming_holiday.includes( dateString )){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.remove("wps-available-day");
                        dayElem.classList.add("flatpickr-disabled");
                    }
                  }
            
            
                  if ( month < 10 ) {
                      month = 0+''+month;
                  }
                  current_date = dayElem.dateObj.getDate();
                  if ( current_date < 10 ) {
                      current_date = 0+''+current_date;
                  }
                  date_selected = year_current+'-'+month+'-'+current_date;
                  var price = mwb_mbfw_public_obj.single_unavailable_prices[date_selected];
                  if (price) {
                    var tooltip = document.createElement('div');
                    tooltip.className = 'wps_booking_tooltip';
                    tooltip.textContent = 'Price: ' + price + '$';
                    dayElem.appendChild(tooltip);                  
                  }   
            
            
                },
                onChange: function(selectedDates, dateStr, instance) {

                    const selected = moment(selectedDates[0]);
                    const today = moment();
                    const today_date = today.format('HH:mm');

                    document.querySelectorAll(".flatpickr-day").forEach(day => {
                        if (day.classList.contains("custom-selected")) {
                        day.classList.remove("custom-selected");
                        day.classList.add("wps-available-day");
                        }
                      });
                
                     var $calendarContainer = $(instance.calendarContainer);
                    $calendarContainer.find('.custom-content').remove();
                    var selected_date = moment(dateStr).format('D-M-Y');
                    var date_array = selected_date.split("-");
                    
                    var date = date_array[0];
                    var month = date_array[1];
                    var year = date_array[2];
                    
                    
                    
                    if (month.length === 1) {
                        month = '0' + month;
                    }
                    if (date.length === 1) {
                        date = '0' + date;
                    }
                    var temp_date = date + '-' + month + '-' + year + ' ';
                    var temp_date1 = date + '-' + month + '-' + year ;

                    var html = '<div class="wps_cal_timeslot">\n\ ';

                if ( mwb_mbfw_public_obj.is_pro_active != ''){
                    var daywise_slot = [];
                    if (temp_date1 in bfwp_public_param.wps_daywise_slot_available) {
                        daywise_slot =(bfwp_public_param.wps_daywise_slot_available[temp_date1]);
                    }
                    
                    if( Object.keys(daywise_slot).length > 0  ) { 
                        var date_slots =Object.values(daywise_slot);
                    } else {
                        var date_slots = wps_available_slots;

                    }
                } else {
                    var date_slots = wps_available_slots;
                }
                //custom code.
                    if ( 'object' == typeof(date_slots)) {
 						date_slots = Object.values(date_slots);
					}
                    for(let i=0; i< date_slots.length; i++ ) { 
                        var start_time = date_slots[i]._from;
                        var end_time = date_slots[i]._to;

                        

                        if ('twelve_hour' == mwb_mbfw_public_obj.wps_diaplay_time_format ) {
                            start_time_disp = moment(date_slots[i]._from, "HH:mm").format("h:mm A");
                            end_time_disp = moment(date_slots[i]._to, "HH:mm").format("h:mm A");
                        } else {
                            start_time_disp = start_time;
                            end_time_disp = end_time;
                        }
                        var temp =  start_time_disp + ' - ' + end_time_disp;
                        var temp_check = temp_date + temp;
                        if ("disable_slot" == mwb_mbfw_public_obj.hide_or_disable_slot ) {

                            if (booking_unavailable.length > 0) {
                                if (!booking_unavailable.includes(temp_check)) {
                                    if ((selected.isSame(today, 'day')) && ! (moment(start_time,"HH:mm").isAfter(moment(today_date,"HH:mm")))){
                                        html += '\n\ <span><button disabled=disabled>' + temp + '</button>\n\ </span>';

                                } else {
                                    html += '\n\ <span><button>' + temp + '</button>\n\ </span>';

                                }
                                        
                                    
                                } else {
                                    html += '\n\ <span><button disabled=disabled>' + temp + '</button>\n\ </span>';

                                }
                            } else {
                                if ((selected.isSame(today, 'day')) && ! (moment(start_time,"HH:mm").isAfter(moment(today_date,"HH:mm")))){
                                    html += '\n\ <span><button disabled=disabled>' + temp + '</button>\n\ </span>';

                                    continue;
                                    
                                } else {
                                    html += '\n\ <span><button>' + temp + '</button>\n\ </span>';
                                }
                            }
                        } else {
                            if (booking_unavailable.length > 0) {

                                if (!booking_unavailable.includes(temp_check)) {
                                    if ((selected.isSame(today, 'day')) && ! (moment(start_time,"HH:mm").isAfter(moment(today_date,"HH:mm")))){
                                            continue;
                                    } else {
                                        html += '\n\ <span><button>' + temp + '</button>\n\ </span>';
                                    }
                                }
                            } else { 
                                if ((selected.isSame(today, 'day')) && ! (moment(start_time,"HH:mm").isAfter(moment(today_date,"HH:mm")))){
                                    continue;
                                } else {
                                    html += '\n\ <span><button>' + temp + '</button>\n\ </span>';
                                }
                                
                            }
                        }
                    }
                    html += '\n\  </div>'
                    jQuery('.wps_cal_timeslot').remove();  
                    $calendarContainer.find('.wps_cal_timeslot').remove();          // Create custom HTML using jQuery based on the selected date

                    // Append the custom HTML to the Flatpickr calendar container
                    $calendarContainer.append(html);
                    instance.open();
                    if (selectedDates.length > 0) {
                        const date = selectedDates[0]; // Get the first selected date
                        const formattedDateStr = instance.formatDate(date,  "F j, Y"); // Format the date

                        const dateStr = instance.formatDate(date,  "F j, Y");
                            const dayElement = instance.calendarContainer.querySelector(
                              `.flatpickr-day[aria-label="${dateStr}"]`
                            );
                            if (null != dayElement) {
                                dayElement.classList.remove("wps-available-day");

                              dayElement.classList.add("custom-selected");
                            }
                      } else {
                        console.log("No dates selected.");
                      }
                    jQuery('.wps_cal_timeslot button').on('click', function (e) {
                        e.preventDefault();
                        // Full or past slots are rendered disabled and must not be selectable.
                        if (this.disabled) {
                            return;
                        }

                        jQuery(".wps_cal_timeslot button.wps_timeslot_button").removeClass("wps_timeslot_button");
						jQuery(this).addClass('wps_timeslot_button');
                        var selected_slot_val = temp_date + jQuery(this).text().trim();
                        jQuery("#wps_booking_single_calendar_form").val(selected_slot_val);
                        jQuery("#wps_booking_single_calendar_form").trigger('change');

                        var slot_max_to_set = null;
                        if ( mwb_mbfw_public_obj.is_pro_active != '') {
                            if ( typeof bfwp_public_param !== 'undefined' &&
                                bfwp_public_param.max_limit_for_hour !== undefined &&
                                bfwp_public_param.max_limit_per_slot_for_all_time !== undefined ) {
                                var already_booked = bfwp_public_param.max_limit_per_slot_for_all_time[selected_slot_val];
                                if ( already_booked !== undefined ) {
                                    slot_max_to_set = parseInt( bfwp_public_param.max_limit_for_hour ) - parseInt( already_booked );
                                }
                            }
                        }

						setTimeout(function(){
							instance.close();
                            if ( mwb_mbfw_public_obj.is_pro_active != '') {

                                if ( slot_max_to_set !== null ) {
                                    var qtyInput = document.querySelector('input.qty');

                                    if ( qtyInput ) {
                                        var newMax = slot_max_to_set > 0 ? slot_max_to_set : 0;
                                        qtyInput.setAttribute('max', newMax);
                                        if ( parseInt( qtyInput.value ) > newMax ) {
                                            qtyInput.value = newMax;
                                            jQuery(qtyInput).trigger('change');
                                        }
                                    }
                                }
                            }
						}, 1000);
                        
                        
                    });
            }
            });

            
        } else{
        flatpickr('#wps_booking_single_calendar_form', {  
        mode: "single",
        locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
                            firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
                        }, 
        dateFormat: "Y-m-d",
        disableMobile: true,
        
        enable: available_dates ,
    
    
        onDayCreate: function(dObj, dStr, fp, dayElem) {
            dObj = dayElem.dateObj;
            // Convert the date string to match the format of availableDates and unavailableDates
            var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);
        
            year_current = (dayElem.dateObj.getFullYear()).toString();
            month_current =dayElem.dateObj.getMonth()+1;
            var dateString__ = ("0" + dObj.getDate()).slice(-2)+ '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + dObj.getFullYear() ;
        
            if (mwb_mbfw_public_obj.single_available_dates_till != '' ) {
                var datas_till= mwb_mbfw_public_obj.single_available_dates_till.split('-');
                month_till = datas_till[1];
                year_till = datas_till[2];
        
        
                if ( moment( mwb_mbfw_public_obj.today_date, 'DD-MM-YYYY' ) <= moment( dateString__, 'DD-MM-YYYY' ) ) {

                    if ( moment( mwb_mbfw_public_obj.single_available_dates_till, 'DD-MM-YYYY' ) >= moment( dateString__, 'DD-MM-YYYY' ) ) {
                        if(mwb_mbfw_public_obj.wps_mbfw_day_and_days_upto_togather_enabled){
                            if ( '1970-01-01' != available_dates[0] ) {
                                if (available_dates.includes(dateString)) {
        
                                    if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                        dayElem.classList.add("wps-unavailable-day");
                                        dayElem.classList.add("disabled-date");
                                    } else {
                                        dayElem.classList.add("wps-available-day");
                                        dayElem.classList.remove("flatpickr-disabled");
                                    }
                                }
                            } else {
                                if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                    dayElem.classList.add("wps-unavailable-day");
                                    dayElem.classList.add("disabled-date");
                                } else{
                                    dayElem.classList.add("wps-available-day");
                                    dayElem.classList.remove("flatpickr-disabled");
                                }  
                            }
        
                        } else {
        
                            if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                    dayElem.classList.add("wps-unavailable-day");
                                    dayElem.classList.add("disabled-date");
                                } else{
                                    dayElem.classList.add("wps-available-day");
                                    dayElem.classList.remove("flatpickr-disabled");
        
                            }
                        }
        
        
                    } else {
                            dayElem.classList.add("flatpickr-disabled");
                    }
                }
            } else{
                if (available_dates.includes(dateString)) {
                    if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                        dayElem.classList.add("wps-unavailable-day");
                    
                        dayElem.classList.add("flatpickr-disabled");
                    } else{
                        dayElem.classList.add("wps-available-day");
                    }
                
                }
            }
          
    
        
          month =dayElem.dateObj.getMonth()+1;
         
          if ( mwb_mbfw_public_obj.is_pro_active != ''){
            if (bfwp_public_param.global_unaviable_month,includes(month.toString())){
                if ( moment( mwb_mbfw_public_obj.today_date, 'DD-MM-YYYY' ) <= moment( dateString__, 'DD-MM-YYYY' ) ) {
                
                    if ( bfwp_public_param.global_unaviable_day.includes( dObj.getDay().toString() ) || bfwp_public_param.upcoming_holiday.includes( dateString ) ){
                        dayElem.classList.add("wps-unavailable-day");
                        dayElem.classList.remove("wps-available-day");
                        dayElem.classList.add("flatpickr-disabled");
                    }
                }
                
            } else if(bfwp_public_param.upcoming_holiday.includes( dateString )){
                dayElem.classList.add("wps-unavailable-day");
                dayElem.classList.remove("wps-available-day");
                dayElem.classList.add("flatpickr-disabled");
            }
          }
    
    
          if ( month < 10 ) {
              month = 0+''+month;
          }
          current_date = dayElem.dateObj.getDate();
          if ( current_date < 10 ) {
              current_date = 0+''+current_date;
          }
          date_selected = year_current+'-'+month+'-'+current_date;
          var price = mwb_mbfw_public_obj.single_unavailable_prices[date_selected];
          if (price) {
            var tooltip = document.createElement('div');
            tooltip.className = 'wps_booking_tooltip';
            tooltip.textContent = 'Price: ' + price + '$';
            dayElem.appendChild(tooltip);                  
          }   
    
    
        },
          
        });
     }
    } else {
   
       


   flatpickr('#wps_booking_single_calendar_form_', {  
        mode: mwb_mbfw_public_obj.single_cal_booking_single_date,
    locale: {...flatpickr.l10ns[mwb_mbfw_public_obj.lang] , // Set language
        firstDayOfWeek: mwb_mbfw_public_obj.firstDayOf_Week,  // Set first day of the week
    }, 
    dateFormat: "Y-m-d",
    disableMobile: true,
    
    enable: available_dates ,


    onDayCreate: function(dObj, dStr, fp, dayElem) {
        dObj = dayElem.dateObj;
        // Convert the date string to match the format of availableDates and unavailableDates
      var dateString = dObj.getFullYear() + '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + ("0" + dObj.getDate()).slice(-2);

      year_current = (dayElem.dateObj.getFullYear()).toString();
      month_current =dayElem.dateObj.getMonth()+1;
      var dateString__ = ("0" + dObj.getDate()).slice(-2)+ '-' + ("0" + (dObj.getMonth() + 1)).slice(-2) + '-' + dObj.getFullYear() ;

      
      if (mwb_mbfw_public_obj.single_available_dates_till != '' ) {
        var datas_till= mwb_mbfw_public_obj.single_available_dates_till.split('-');
        month_till = datas_till[1];
        year_till = datas_till[2];


        if ( moment( mwb_mbfw_public_obj.today_date, 'DD-MM-YYYY' ) <= moment( dateString__, 'DD-MM-YYYY' ) ) {

            if ( moment( mwb_mbfw_public_obj.single_available_dates_till, 'DD-MM-YYYY' ) >= moment( dateString__, 'DD-MM-YYYY' ) ) {
                if(mwb_mbfw_public_obj.wps_mbfw_day_and_days_upto_togather_enabled){
                    if ( '1970-01-01' != available_dates[0] ) {
                        if (available_dates.includes(dateString)) {

                            if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                                dayElem.classList.add("wps-unavailable-day");
                                dayElem.classList.add("disabled-date");
                            } else {
                                dayElem.classList.add("wps-available-day");
                                dayElem.classList.remove("flatpickr-disabled");
                            }
                        } else {
                            dayElem.classList.add("wps-unavailable-day");
                            dayElem.classList.add("disabled-date");
                        }
                    } else {
                        if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                            dayElem.classList.add("wps-unavailable-day");
                            dayElem.classList.add("disabled-date");
                        } else{
                            dayElem.classList.add("wps-available-day");
                            dayElem.classList.remove("flatpickr-disabled");
                        }  
                    }

                } else {

                    if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                            dayElem.classList.add("wps-unavailable-day");
                            dayElem.classList.add("disabled-date");
                        } else{
                            dayElem.classList.add("wps-available-day");
                            dayElem.classList.remove("flatpickr-disabled");

                    }
                }


            } else {
                    dayElem.classList.add("flatpickr-disabled");
            }
        }
    } else{
        if (available_dates.includes(dateString)) {
            if (mwb_mbfw_public_obj.single_unavailable_dates.includes(dateString)) {
                dayElem.classList.add("wps-unavailable-day");
             
                dayElem.classList.add("flatpickr-disabled");
            } else{
				
					let todayDateFormatted = moment(mwb_mbfw_public_obj.today_date_check, 'YYYY-MM-DD').format('YYYY-MM-DD');
			let dateStringFormatted = moment(dateString__, 'DD-MM-YYYY').format('YYYY-MM-DD');

			
			
           if (moment(todayDateFormatted).isAfter(moment(dateStringFormatted))) {

            dayElem.classList.add("wps-unavailable-day");
             
            dayElem.classList.add("flatpickr-disabled");
            } else{
				 dayElem.classList.add("wps-available-day");
			}
				
               
            }
           
        } else {
			
			let todayDateFormatted = moment(mwb_mbfw_public_obj.today_date_check, 'YYYY-MM-DD').format('YYYY-MM-DD');
			let dateStringFormatted = moment(dateString__, 'DD-MM-YYYY').format('YYYY-MM-DD');

			
			
           if (moment(todayDateFormatted).isBefore(moment(dateStringFormatted))) {

            dayElem.classList.add("wps-unavailable-day");
             
            dayElem.classList.add("flatpickr-disabled");
            }
        }
    }
      


      month =dayElem.dateObj.getMonth()+1;
     
      if ( mwb_mbfw_public_obj.is_pro_active != ''){
        if (bfwp_public_param.global_unaviable_month.includes(month.toString())){
            if ( moment( mwb_mbfw_public_obj.today_date, 'DD-MM-YYYY' ) <= moment( dateString__, 'DD-MM-YYYY' ) ) {
                if ( bfwp_public_param.global_unaviable_day.includes( dObj.getDay().toString() ) || bfwp_public_param.upcoming_holiday.includes( dateString ) ){
                    dayElem.classList.add("wps-unavailable-day");
                    dayElem.classList.remove("wps-available-day");
                    dayElem.classList.add("flatpickr-disabled");
                }
            }
            
        } else if(bfwp_public_param.upcoming_holiday.includes( dateString )){
            dayElem.classList.add("wps-unavailable-day");
            dayElem.classList.remove("wps-available-day");
            dayElem.classList.add("flatpickr-disabled");
        }
      }


      if ( month < 10 ) {
          month = 0+''+month;
      }
      current_date = dayElem.dateObj.getDate();
      if ( current_date < 10 ) {
          current_date = 0+''+current_date;
      }
      date_selected = year_current+'-'+month+'-'+current_date;
      var price = mwb_mbfw_public_obj.single_unavailable_prices[date_selected];
      if (price) {
        var tooltip = document.createElement('div');
        tooltip.className = 'wps_booking_tooltip';
        tooltip.textContent = 'Price: ' + price + '$';
        dayElem.appendChild(tooltip);                  
      }   
      if (fp.selectedDates.some(date => fp.formatDate(date, "Y-m-d") === dateString)) {
        dayElem.classList.add("selected");
    } else {
        dayElem.classList.remove("selected");
    }

    },
    onChange: function(selectedDates, dateStr, instance) {
       

        // Reapply "selected" class for multiple mode
        document.querySelectorAll(".flatpickr-day").forEach(dayElem => {
            let currentDay = dayElem.getAttribute('aria-label');
            if (selectedDates.some(date => instance.formatDate(date, "F j, Y") === currentDay)) {
                dayElem.classList.add("selected");
            } else {
                dayElem.classList.remove("selected");
            }
        });
    }
    });

    }

    // Prevent reverse date selection in dual-calendar (booking type: dual, unit: day).
    // Runs after all conditional flatpickr initialisations above.
    var fromEl = document.getElementById( 'mwb-mbfw-booking-from-time' );
    var toEl   = document.getElementById( 'mwb-mbfw-booking-to-time' );

    if ( fromEl && toEl ) {
        fromEl.addEventListener( 'change', function () {
            var fromFp = fromEl._flatpickr;
            var toFp   = toEl._flatpickr;

            if ( ! fromFp || ! toFp ) return;

            if ( fromFp.selectedDates.length > 0 ) {
                toFp.set( 'minDate', fromFp.selectedDates[0] );

                // If a to-date was already chosen and is now before the from-date, clear it.
                if ( toFp.selectedDates.length > 0 && toFp.selectedDates[0] < fromFp.selectedDates[0] ) {
                    toFp.clear();
                }
            } else {
                toFp.set( 'minDate', null );
            }
        } );
    }

});
