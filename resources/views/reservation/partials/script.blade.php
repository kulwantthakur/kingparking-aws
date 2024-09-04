@push('script')
<script>
    /* Price Range Slider */
    $(function() {
        $("#continue").attr('disabled', false);
        var price=$("#price_range").val();
        if(price!=""){
            price=JSON.parse("["+price.toString()+"]");
        }else{
            price=[1,1000];
        }
        
        "use strict";
        $( "#price-range" ).slider({
            range: true,
            min: 0,
            max: 1000,
            values: price,
            slide: function( event, ui ) {
                $("#amount").val( "$ " + ui.values[ 0 ] + " - $ " + ui.values[ 1 ] );
                //console.log(ui.values[0]+","+ui.values[ 1 ]);
                $("#price_range").val(ui.values[0]+","+ui.values[ 1 ]);
                reloadPage();
            }
        });
        $( "#amount" ).val("$" + $("#price-range").slider("values", 0) +
        " - $" + $( "#price-range" ).slider("values", 1));
        
        //check if date is selected
        // $('.rating-price-box').click(function(){
        // 	$('#location_id').val($(this).attr("id"));
        // 	$('#dateModal').modal("show");
        //   // if($('.check_in').val()==''){
        //   // 		$('.check_in').focus();
        //   // 		return false;
        //   // 	}else if($('.check_out').val()==''){
        //   // 		$('.check_out').focus();
        //   // 		return false;
        // 	 //  //}else if($('#type').val()==''){
        //   // }
        // });
                        
        });
        function showModal(id, sold_out, go_to, api){
            if(sold_out==0){
                $('#location_id').val(id);
                $('#go_to').val(go_to);
                $('#api_location').val(api);
                
                /* Undo the go_to == detail commented block and removed openModal('dateModal') in else block start */
                if(go_to=='detail'){
                    let from_date=$('#modal_check_in_date').val()!="" ? $('#modal_check_in_date').val():'<?= \Carbon\Carbon::now()->addDays(7)->format('m-d-Y') ?>';
                    let to_date=$('#modal_check_out_date').val()!="" ? $('#modal_check_out_date').val():'<?= \Carbon\Carbon::now()->addDays(12)->format('m-d-Y') ?>';

                    let from_time=$('#modal_check_in_time').val()!="" ? $('#modal_check_in_time').val():'12:00 AM';
                    let to_time=$('#modal_check_out_time').val()!="" ? $('#modal_check_out_time').val():'11:59 PM';
                    
                    let check_in=from_date+' '+from_time;
                    let check_out=to_date+' '+to_time;   

                    let queryString='location='+$('#location_id').val()+'&check_in='+check_in+'&check_out='+check_out+'&type=parking&go_to='+$('#go_to').val()+'&api='+$('#api_location').val();
                    let link=base_url+'/reservation/detail?'+queryString;
                        if(api==0){
                            link=base_url+'/reservation/parking-detail?'+queryString;
                        }
                        window.location.href=link;
                }
                /* Undo the go_to == detail commented block and removed openModal('dateModal') in else block end */

                /* Added to skip the again modal popup confirmation of datepicker from filtered results start */
                else if(go_to=='summary'){
                    let from_date=$('#modal_check_in_date').val()!="" ? $('#modal_check_in_date').val():'<?= \Carbon\Carbon::now()->addDays(7)->format('m-d-Y') ?>';
                    let to_date=$('#modal_check_out_date').val()!="" ? $('#modal_check_out_date').val():'<?= \Carbon\Carbon::now()->addDays(12)->format('m-d-Y') ?>';

                    let from_time=$('#modal_check_in_time').val()!="" ? $('#modal_check_in_time').val():'12:00 AM';
                    let to_time=$('#modal_check_out_time').val()!="" ? $('#modal_check_out_time').val():'11:59 PM';
                    
                    let check_in=from_date+' '+from_time;
                    let check_out=to_date+' '+to_time;   
                    
                    let queryString='location='+$('#location_id').val()+'&check_in='+check_in+'&check_out='+check_out+'&type=parking&go_to='+$('#go_to').val()+'&api='+$('#api_location').val();
                    let link=base_url+'/reservation/parking?'+queryString;
                    if(api==0){
                        link=base_url+'/reservation/parking-detail?'+queryString;
                    }
                    window.location.href=link;
                }
                /* Added to skip the again modal popup confirmation of datepicker from filtered results end */

                else {
                    openModal('dateModal');
                }
            }
        }

        function openReviewModal(id){
            $('#review-modal-body').html('loading...');
            $.ajax({
                // headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: "get",
                //async: false,
                url: base_url+'/location-reviews/'+id,
                contentType: "application/json",
                success: function(res) {
                    $('#review-modal-body').html(getReviewString(res));  
                },
                error: function(response) {
                },
            });
            openModal('reviewModal');
        }
        function getReviewString(data){
            var dark_review="dark-review";
            var str='';
            // for(i=0; i < reviews.length; i++){
                $.each(data,function(index,item){
                    str +=`<div class="individual-review `+dark_review+`">
                        <h4>`+item['author_name']+`
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </h4>
                        <div>`+item['time_description']+`</div>
                        <p>`+item['review_text']+`</p>
                    </div>
                    <div class="clearfix"></div>`;
                    //<p>(`+item['review_date']+`)</p>
                    if(dark_review==""){
                        dark_review="dark-review";
                    }
                    else{
                        dark_review="";
                    }
                });
                return str;
            }
            
            // $('#modifySearch').click(function(){
            // 	if($('.check_in').val()==''){
            //   		$('.check_in').focus();
            //   		return false;
            // 	}else if($('.check_out').val()==''){
            // 		$('.check_out').focus();
            //   		return false;
            // 	}
            // });
                        
        $('#continue').click(function(){
            if($('#modal_check_in').val()==''){
                $('#modal_check_in').focus();
                $('#check_in_msg').text('Check in date/time required');
                return false;
            }else if($('#modal_check_out').val()==''){
                $('#modal_check_out').focus();
                $('#check_out_msg').text('Check out date/time required');
                return false;
            }
            // else if($('#from_time').val()==''){
            //     $('#from_time').focus();
            //     $('#check_in_msg').text('Check in time required');
            //     return false;
            // }else if($('#to_time').val()==''){
            //     $('#to_time').focus();
            //     $('#check_out_msg').text('Check out time required');
            //     return false;
            // }
            else{
                // let check_in=$('#modal_check_in').val()+' '+$('#from_time').val();
                // let check_out=$('#modal_check_out').val()+' '+$('#to_time').val();

                let check_in=$('#modal_check_in').val();
                let check_out=$('#modal_check_out').val();
                
                let now = new Date();
                if(Date.parse(check_in)-Date.parse(new Date())<0){
                    $('#check_in_msg').text('Please choose date after '+  now.toLocaleString());
                    return false;
                }
                // $("#continue").attr('disabled', true);
                // $("#continue").text('Loading...');

                let queryString='location='+$('#location_id').val()+'&check_in='+check_in+'&check_out='+check_out+'&type=parking&go_to='+$('#go_to').val()+'&api='+$('#api_location').val();
                let link=base_url+'/reservation/detail?'+queryString;
                if($('#api_location').val()==0){
                    link=base_url+'/reservation/parking-detail?'+queryString;
                }
                window.location.href=link;
            }
        });

        // function enableContinueBtn(){
        //     setTimeout(function () {
        //         $("#continue").text('Continue');
        //         $("#continue").attr('disabled', false);
        //     }, 1500);
        // }
        
        var interval;
        function reloadPage(){
            clearInterval(interval);
            interval = setTimeout(function() {
                $("#loader").fadeIn();
                var currentUrl = document.location.toString();
                var url = new URL(currentUrl);
                url.searchParams.set("price", $("#price_range").val());
                window.location.href=url.href;
            }, 1000);
        }
    </script>
    @endpush