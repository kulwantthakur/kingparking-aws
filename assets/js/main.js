$(function(){
  addGuestOption();
});

$("#room").change(function(){
  //$("#hotel_adult_count").attr('aria-valuemax', $("#room").val() * 4);
  // $("#hotel_adult_count").attr('max', $("#room").val() * 4).val(1);
  // $( "#hotel_adult_count" ).spinner({
  //     min: 1,
  //     max: ($("#room").val() * 4)
  //   });
  addGuestOption();
});


//functions
function addGuestOption(){
    var selectedGuest=$("#guests").val();
    var room=($("#room").val() * 4);
    var guests='';
    for(i=$("#room").val(); i<room+1; i++){
      guests = guests + '<option value='+i+'>'+i+'</option>';
    }
    $("#guests").html(guests);
    $("#guests").val(selectedGuest);
    $(".selectpicker").selectpicker('refresh');
}

function activeTab(id){
  if(id=="cruise"){
    $('#tab-flight').removeClass('active');
    $('#tab-'+id+'').addClass('active');
  }else{
    $('#tab-cruise').removeClass('active');
    $('#tab-'+id+'').addClass('active');
  }
  $(window).scrollTop(0);
}

function openModal(id){
  console.log(id);
  $('#'+id).modal("show");
}
function closeModal(id){
  $('#'+id).modal("hide");
  $("#continue").attr('disabled', true);
}