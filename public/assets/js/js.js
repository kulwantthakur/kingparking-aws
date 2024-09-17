/**
* Author: LimpidThemes
* Version: 1.0
* Description: Javascript file for the theme
* Date: 20-07-2015
 * Version ----> v1
**/

/**********************************************************
		BEGIN: PRELOADER
**********************************************************/
$(window).load(function() {
	"use strict";
	$("#loader").fadeOut("slow");
});

/**********************************************************
		BEGIN: OWL CAROUSELS
**********************************************************/
jQuery(document).ready(function($) {
   "use strict";
    if(jQuery().owlCarousel) { 
		/* BLOG POST CAROUSEL */
		if (jQuery("#post-list").length){
			jQuery("#post-list").owlCarousel({
				loop:true,
				margin:30,
				responsiveClass:true,
				autoplay:false,
				autoplayTimeout:5000,
				navigation:false,
				stopOnHover:true,
				responsive:{
					0:{
						items:1,
						loop:true
					},
					600:{
						items:2,
						loop:true
					},
					1000:{
						items:4,
						loop:true
					}
				}
			});	
		}
		
		/* HOMEPAGE OFFER SLIDER */
		if (jQuery("#offer1").length){
			jQuery("#offer1").owlCarousel({
				loop:true,
				responsiveClass:true,
				autoplay:true,
				autoplayTimeout:5000,
				navigation:false,
				stopOnHover:true,
				responsive:{
					1000:{
						items:1,
						loop:true
					}
				}
			});	
		}
		
		/* index-4.html FLIGHT OFFER SLIDER */
		if (jQuery("#flightoffer").length){
			jQuery("#flightoffer").owlCarousel({
				loop:true,
				responsiveClass:true,
				autoplay:false,
				autoplayTimeout:5000,
				navigation:false,
				stopOnHover:true,
				responsive:{
					0:{
						items:1,
						loop:true
					}
				}
			});	
		}
		
		/* ABOUT US PAGE PRTNERS SLIDER */
		if (jQuery("#partner").length){
			jQuery("#partner").owlCarousel({
				loop:true,
				margin:20,
				responsiveClass:true,
				autoplay:true,
				autoplayTimeout:5000,
				navigation:false,
				stopOnHover:true,
				responsive:{
					0:{
						items:1,
						loop:true
					},
					600:{
						items:2,
						loop:true
					},
					1000:{
						items:4,
						loop:true
					}
				}
			});	
		}
		
		/* LAST MINUTE DEALS SLIDER */
		
		if (jQuery("#lastminute").length){
			jQuery("#lastminute").owlCarousel({
				loop:true,
				responsiveClass:true,
				margin:30,
				autoplay:false,
				autoplayTimeout:5000,
				navigation:false,
				stopOnHover:true,
				responsive:{
					0:{
						items:1,
						loop:true
					},
					600:{
						items:2,
						loop:true
					},
					1000:{
						items:4,
						loop:true
					}
				}
			});
		}
		if (jQuery("#review-customer").length){
			jQuery("#review-customer").owlCarousel({
				loop:true,
				margin: 10,
				responsiveClass:true,
				autoplay:true,
				autoplayTimeout:5000,
				navigation:false,
				stopOnHover:true,
				responsive:{
					0:{
						items:1,
						loop:true
					},
					600:{
						items:1,
						loop:true
					},
					1000:{
						items:1,
						loop:true
					}
				}
			});
		}
		if (jQuery("#lowest-fare").length){
			jQuery("#lowest-fare").owlCarousel({
				loop:true,
				margin:10,
				responsiveClass:true,
				autoplay:true,
				autoplayTimeout:5000,
				navigation:true,
				stopOnHover:true,
				responsive:{
					0:{
						items:2,
						loop:true,
						navText:["<i class='fa fa-chevron-left owl-navigation-icon-blue'>","<i class='fa fa-chevron-right owl-navigation-icon-blue'>"],
						nav:true
					},
					600:{
						items:3,
						loop:true,
						navText:["<i class='fa fa-chevron-left owl-navigation-icon-blue'>","<i class='fa fa-chevron-right owl-navigation-icon-blue'>"],
						nav:true
					},
					1000:{
						items:5,
						loop:true,
						navText:["<i class='fa fa-chevron-left owl-navigation-icon-blue'>","<i class='fa fa-chevron-right owl-navigation-icon-blue'>"],
						nav:true
					}
				}
			});
		}
	}
});


/***************************************************************
		BEGIN: VARIOUS DATEPICKER & SPINNER INITIALIZATION
***************************************************************/

document.addEventListener('DOMContentLoaded', function() {
	
	$('#parking_check_in_time, #parking_check_out_time, #cruise_check_in_time,#cruise_check_out_time, #check_in_time, #check_out_time').select2({
		minimumResultsForSearch: Infinity
	});

	//Function to round time to the nearest future time
	function getNearestFutureTime(minutesToAdd = 0) {
		const now = new Date();
		now.setMinutes(Math.ceil(now.getMinutes() / 30) * 30); // Round to nearest 30 minutes
		now.setMinutes(now.getMinutes() + minutesToAdd); // Add extra minutes if needed
		const hours = now.getHours();
		const minutes = now.getMinutes();
		const period = hours >= 12 ? "PM" : "AM";
		const hours12 = hours % 12 === 0 ? 12 : hours % 12; // Convert to 12-hour format
		const formattedTime = `${("0" + hours12).slice(-2)}:${("0" + minutes).slice(-2)} ${period}`;
		return formattedTime;
	}

	//Function to filter time options
	function filterTimeOptions(selector, baseTimeMinutes, enableAll, autoSelect) {
		let autoSelected = false;
		$(selector + ' option').each(function () {
			const optionText = $(this).val();
			if (optionText !== "") {
				const [hours, minutes] = optionText.match(/(\d+):(\d+) (\wM)/).slice(1, 3);
				let hours24 = parseInt(hours);
				const period = optionText.slice(-2);
				if (period === "PM" && hours24 !== 12) hours24 += 12;
				if (period === "AM" && hours24 === 12) hours24 = 0;
				const optionTime = hours24 * 60 + parseInt(minutes); // Convert option time to minutes
	
				if (baseTimeMinutes == null && enableAll == true) {
					$(this).prop('disabled', false); // Enable all options
				} else if (baseTimeMinutes !== null && optionTime <= baseTimeMinutes) {
					$(this).prop('disabled', true); // Disable past time options
				} else {
					$(this).prop('disabled', false); // Enable valid time options
					if (autoSelect && !autoSelected) {
						// Auto-select the nearest future time
						$(selector).val(optionText).trigger('change');
						autoSelected = true; // Mark that we auto-selected a time
					}
				}
			}
		});
	}
	
	function futureTime(checkInDateSelector, checkOutDateSelector, checkOutTimeSelector, checkInTimeSelector) {
		const selectedDate = new Date($(checkInDateSelector).val());
		const checkOutDate = new Date($(checkOutDateSelector).val());
		const selectedTime = $(checkInTimeSelector).val();
	
		// Convert selected check-in time to minutes
		if(selectedTime != "") {
			const [hours, minutes] = selectedTime.match(/(\d+):(\d+) (\wM)/).slice(1, 3);
			let hours24 = parseInt(hours);
			const period = selectedTime.slice(-2);
			if (period === "PM" && hours24 !== 12) hours24 += 12;
			if (period === "AM" && hours24 === 12) hours24 = 0;
			const checkInTimeMinutes = hours24 * 60 + parseInt(minutes);

			// Filter check-out time options based on check-in time
			if (selectedDate.toDateString() === checkOutDate.toDateString()) {
				filterTimeOptions(checkOutTimeSelector, checkInTimeMinutes, false, true);
			} else {
				filterTimeOptions(checkOutTimeSelector, null, true, true); // Enable all options if the date is different
			}
		}
	}	
		    
	// Initialize the date picker
	flatpickr("#parking_check_in_date, #cruise_check_in_date, #check_in_date", {
		enableTime: false,
		dateFormat: 'm-d-Y',
		minDate: "today",
		disableMobile:true,
		onChange: function(selectedDates, dateStr, instance) {
			// Get the selected date
			const selectedDate = new Date(dateStr);
			const today = new Date();
			const minCheckOutDate = new Date(selectedDate);
			const isToday = selectedDate.toDateString() === today.toDateString();
			const currentTime = today.getHours() * 60 + today.getMinutes();
			// minCheckOutDate.setDate(minCheckOutDate.getDate() + 1); // Add one day to ensure the check-out date is after check-in
						
			if(instance.element.id === "parking_check_in_date") {
				$('#parking_check_out_date').val(dateStr);
				flatpickr("#parking_check_out_date", {
					enableTime: false,
					dateFormat: 'm-d-Y',
					minDate: minCheckOutDate,
					disableMobile: true,
					onClose: function(selectedDates, dateStr, instance) {
						futureTime('#parking_check_in_date', '#parking_check_out_date', '#parking_check_out_time', '#parking_check_in_time');
					}
				});	

				filterTimeOptions("#parking_check_in_time", isToday ? currentTime : null, true, true);
				$('#parking_check_in_time').select2('focus');
				$('#parking_check_in_time').select2('open');
				// $('#parking_check_in_time').val(null).trigger('change');
			}
			else if(instance.element.id === "cruise_check_in_date") {
				$('#cruise_check_out_date').val(dateStr);
				flatpickr("#cruise_check_out_date", {
					enableTime: false,
					dateFormat: 'm-d-Y',
					minDate: minCheckOutDate,
					disableMobile: true,
					onClose: function(selectedDates, dateStr, instance) {
						futureTime('#cruise_check_in_date', '#cruise_check_out_date', '#cruise_check_out_time', '#cruise_check_in_time');
					}
				});

				filterTimeOptions("#cruise_check_in_time", isToday ? currentTime : null, true, true);
				$('#cruise_check_in_time').select2('focus');
				$('#cruise_check_in_time').select2('open');
				// $('#cruise_check_in_time').val(null).trigger('change');
			} 
			else if(instance.element.id === "check_in_date") {
				$('#check_out_date').val(dateStr);
				flatpickr("#check_out_date", {
					enableTime: false,
					dateFormat: 'm-d-Y',
					minDate: minCheckOutDate,
					disableMobile: true,
					onClose: function(selectedDates, dateStr, instance) {
						futureTime('#check_in_date', '#check_out_date', '#check_out_time', '#check_in_time');
					}
				});
				
				filterTimeOptions("#check_in_time", isToday ? currentTime : null, true, true);
				$('#check_in_time').select2('focus');
				$('#check_in_time').select2('open');
				// $('#check_in_time').val(null).trigger('change');
			}
		},
	});

	$('#parking_check_in_time').on('change', function() {
		// $('#parking_check_out_time').val(null).trigger('change');
		futureTime('#parking_check_in_date', '#parking_check_out_date', '#parking_check_out_time', '#parking_check_in_time');
	});
	
	$('#cruise_check_in_time').on('change', function() {
		// $('#cruise_check_out_time').val(null).trigger('change');
		futureTime('#cruise_check_in_date', '#cruise_check_out_date', '#cruise_check_out_time', '#cruise_check_in_time');
	});
	
	$('#check_in_time').on('change', function() {
		// $('#check_out_time').val(null).trigger('change');
		futureTime('#check_in_date', '#check_out_date', '#check_out_time', '#check_in_time');
	});

	var parkCheckInDate = $('#parking_check_in_date').val();
    if (parkCheckInDate) {
		flatpickr("#parking_check_out_date", {
			enableTime: false,
			dateFormat: 'm-d-Y',
			minDate:new Date($('#parking_check_in_date').val()),
			disableMobile: true,
			onOpen: function(selectedDates, dateStr, instance) {            
				futureTime('#parking_check_in_date', '#parking_check_out_date', '#parking_check_out_time', '#parking_check_in_time');           
			},
			onClose: function(selectedDates, dateStr, instance) {           
				futureTime('#parking_check_in_date', '#parking_check_out_date', '#parking_check_out_time', '#parking_check_in_time');           
			}
		});
	}

	var cruseCheckInDate = $('#cruise_check_in_date').val();
    if (cruseCheckInDate) {
		flatpickr("#cruise_check_out_date", {
			enableTime: false,
			dateFormat: 'm-d-Y',
			minDate:new Date($('#cruise_check_in_date').val()),
			disableMobile: true,
			onOpen: function(selectedDates, dateStr, instance) {
				futureTime('#cruise_check_in_date', '#cruise_check_out_date', '#cruise_check_out_time', '#cruise_check_in_time');            
			},
			onClose: function(selectedDates, dateStr, instance) {            
				futureTime('#cruise_check_in_date', '#cruise_check_out_date', '#cruise_check_out_time', '#cruise_check_in_time');            
			}
		});
	}

	var checkInDate = $('#check_in_date').val();
    if (checkInDate) {
		flatpickr("#check_out_date", {
			enableTime: false,
			dateFormat: 'm-d-Y',
			minDate:new Date($('#check_in_date').val()),
			disableMobile: true,
			onOpen: function(selectedDates, dateStr, instance) {
				futureTime('#check_in_date', '#check_out_date', '#check_out_time', '#check_in_time');
			},
			onClose: function(selectedDates, dateStr, instance) {            
				futureTime('#check_in_date', '#check_out_date', '#check_out_time', '#check_in_time');            
			}
		});
	}

	$('#parking_check_out_date').on('change', function() {		
		setTimeout(function() {
			$('#parking_check_out_time').val(null).trigger('change');			
			$('#parking_check_out_time').select2('focus');
			$('#parking_check_out_time').select2('open');
			futureTime('#parking_check_in_date', '#parking_check_out_date', '#parking_check_out_time', '#parking_check_in_time');
		}, 100); 
		
	});

	$('#cruise_check_out_date').on('change', function() {
		setTimeout(function() {
			$('#cruise_check_out_time').val(null).trigger('change');
			$('#cruise_check_out_time').select2('focus');
			$('#cruise_check_out_time').select2('open');
			futureTime('#cruise_check_in_date', '#cruise_check_out_date', '#cruise_check_out_time', '#cruise_check_in_time');
		}, 100);
	});

	$('#check_out_date').on('change', function() {
		setTimeout(function() {
			$('#check_out_time').val(null).trigger('change');
			$('#check_out_time').select2('focus');
			$('#check_out_time').select2('open');
			futureTime('#check_in_date', '#check_out_date', '#check_out_time', '#check_in_time');
		}, 100);
	});

	// airport change field
	$('#location').on('change', function() {
		setTimeout(function() {
            $('#parking_check_in_date').focus();
        }, 0);
    });

	$('#parking_check_in_time').on('input', function() {
		setTimeout(function() {
            $('#parking_check_out_date').focus();
        }, 100);
    });

	$('#check_in_time').on('input', function() {
		setTimeout(function() {
            $('#check_out_date').focus();
        }, 0);
    });

	// cruse change field
	$('#cruse_location').on('change', function() {
		setTimeout(function() {
            $('#cruise_check_in_date').focus();
        }, 0);
    });

	$('#cruise_check_in_time').on('input', function() {
		setTimeout(function() {
            $('#cruise_check_out_date').focus();
        }, 0);
    });
});


//check in
function checkInPicker(check_in, check_out, dateToShow) {
	$('#'+check_in).daterangepicker({
			autoUpdateInput: true,
		    timePicker: true,
		    minDate:dateToShow,
		    autoApply: true,
		    singleDatePicker: true,
		    locale: {
		      format: 'MM-DD-YYYY hh:mm A'
		      // format: 'MM-DD-YYYY'
		    }
	}).on("apply.daterangepicker", function (e, picker) {
        picker.element.val(picker.startDate.format(picker.locale.format));
        checkOutPicker(check_out, picker.startDate.format(picker.locale.format));
    });

    // CSS to hide Apply and Cancel buttons
    $('<style>')
	.prop('type', 'text/css')
	.html(`
		.daterangepicker .drp-buttons { display: none !important; }
	`)
	.appendTo('head');
}
function checkOutPicker(check_out, dateToShow) {
	//$('#'+check_out).val('');
	$('#'+check_out).daterangepicker({
			autoUpdateInput: true,
		    timePicker: true,
		    minDate:dateToShow,
		    autoApply: true,
		    singleDatePicker: true,
		    locale: {
		      format: 'MM-DD-YYYY hh:mm A'
		      //format: 'MM-DD-YYYY'
		    }
	}).on("apply.daterangepicker", function (e, picker) {
        picker.element.val(picker.startDate.format(picker.locale.format));
   });
   $('#'+check_out).focus();
}
//check out
$('#parking_check_out').click(function(){
	var dateToShow = new Date();
	var check_in=$('#parking_check_in').val();
	if(check_in !=""){
		dateToShow=check_in;
	}
	checkOutPicker('parking_check_out', dateToShow);
});

$('#cruise_check_out').click(function(){
	var dateToShow = new Date();
	var check_in=$('#cruise_check_in').val();
	if(check_in !=""){
		dateToShow=check_in;
	}
	checkOutPicker('cruise_check_out', dateToShow);
});

$('#modal_check_out').click(function(){
	var dateToShow = new Date();
	var check_in=$('#modal_check_in').val();
	if(check_in !=""){
		dateToShow=check_in;
	}
	checkOutPicker('modal_check_out', dateToShow);
});

$(function() {
		"use strict";
		new WOW().init();
		var today = new Date();

		checkInPicker('parking_check_in', 'parking_check_out', today);
		checkInPicker('cruise_check_in', 'cruise_check_out', today);
		checkInPicker('modal_check_in', 'modal_check_out', today);

		//for update reservation
		if($('.check_in_update').val() ==""){
			$('.check_in_update, .check_out_update').daterangepicker({
			    timePicker: true,
			    minDate:-0,
			    autoApply: false,
			    singleDatePicker: true,
			    locale: {
			      format: 'MM-DD-YYYY hh:mm A'
			    }
			});
			$('.check_in_update').val('');
			$('.check_out_update').val('');
		}else{
			$('.check_in_update, .check_out_update').daterangepicker({
			    timePicker: true,
			    autoApply: false,
			    minDate:-0,
			    singleDatePicker: true,
			    locale: {
			      format: 'MM-DD-YYYY hh:mm A'
			    }
			});
		}
		//end update reservation

		//check_in_out
		if($('.check_in_out').val() !=""){
			$('.check_in_out').daterangepicker({
			    timePicker: true,
			    locale: {
			      format: 'MM-DD-YYYY hh:mm A'
			    }
			});
		}else{
			$('.check_in_out').daterangepicker({
			    timePicker: true,
			    // startDate: moment().startOf('day').add(2, 'day'),
			    // endDate: moment().startOf('day').add(6, 'day'),
			    locale: {
			      format: 'MM-DD-YYYY hh:mm A'
			    }
			});
			$('.check_in_out').val('');
		}

		//hotel
		if($('.check_in_out_hotel').val() !=""){
			$('.check_in_out_hotel').daterangepicker({
			    timePicker: false,
			    locale: {
			      format: 'MM-DD-YYYY'
			    }
			});
		}else{
			$('.check_in_out_hotel').daterangepicker({
			    timePicker: false,
			    // startDate: moment().startOf('day').add(2, 'day'),
			    // endDate: moment().startOf('day').add(6, 'day'),
			    locale: {
			      format: 'MM-DD-YYYY'
			    }
			});
			$('.check_in_out_hotel').val('');
		}
		//check_in_out_end


		// $( "#departure_date" ).datepicker({ minDate: -0, maxDate: "+3M" });
		// $( "#return_date" ).datepicker({ minDate: -0, maxDate: "+3M" });
		$( "#check_out" ).datepicker({ minDate: -0, maxDate: "+3M" });
		$( "#check_in" ).datepicker({ minDate: -0, maxDate: "+3M" });

		$( "#package_start" ).datepicker({ minDate: -0, maxDate: "+3M" });
		$( "#car_start" ).datepicker({ minDate: -0, maxDate: "+3M" });
		$( "#car_end" ).datepicker({ minDate: -0, maxDate: "+3M" });
		$( "#cruise_start" ).datepicker({ minDate: -0, maxDate: "+3M" });
		$( "#number_of_spots" ).spinner({
			min: 1
		});
		$( "#child_count" ).spinner( {
			min: 1
		});
		$( "#hotel_adult_count" ).spinner( {
			min: 1
		});
		$( "#hotel_child_count" ).spinner( {
			min: 1
		});
		$('.selectpicker').selectpicker({
			style: 'custom-select-button'
		});
});

/**********************************************************************
		BEGIN: VIEW SWITCHER 
***********************************************************************/
$(document).ready(function () {  
	"use strict";     
	$('.view-switcher a').on('click',function(e) {
		if ($(this).hasClass('switchgrid')) {
			$('.switchable > div').removeClass('hotel-list-view').addClass('product-grid-view');     
		}
		else if($(this).hasClass('switchlist')) {
			$('.switchable > div').removeClass('product-grid-view').addClass('hotel-list-view');       
		}
	});
});
/**********************************************************************
		BEGIN: STYLESHEET SWITCHER 
***********************************************************************/
$('#color-switcher ul li').on('click', function(){
	"use strict";	
    var path = $(this).data('path');
    $('#select-style').attr('href', path);
});

$('#stoggle').on('click', function(){
	"use strict";	
	var effect;
	var direction;
	var duration;
	effect = 'slide';
	duration = 400;
    $('#color-switcher').toggle(effect, duration);
});