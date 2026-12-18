// JavaScript Document
$("#show").change(function(){
   if($(this).val()=="1")
   {    
       $("#fullpayment").show();
   }
    else
    {
        $("#fullpayment").hide();
    }
});
$("#show").change(function(){
   if($(this).val()=="2")
   {    
       $("#partpayment").show();
   }
    else
    {
        $("#partpayment").hide();
    }
});

$("#sms").change(function(){
   if($(this).val()=="6")
   {    
       $("#package").show();
   }
    else
    {
        $("#package").hide();
    }
});
$("#sms").change(function(){
   if($(this).val()=="7")
   {    
       $("#individual").show();
   }
    else
    {
        $("#individual").hide();
    }
});

$(document).ready(function(){
	$('.add').click(function() {
		$('.block:last').after('<div class="block"><div class="form-group row"><div class="col-sm-4"><label for="customFieldCount">Package Counting</label><input type="text" class="form-control" id="customFieldCount" required data-validation-required-message="This field is required" name="customFieldCount[]" value="" placeholder="Enter Package Counting" /></div><div class="col-sm-4"><label for="customFieldTitle">Pacakge Title</label><input type="text" required data-validation-required-message="This field is required" class="form-control" id="customFieldTitle" name="customFieldTitle[]" value="" placeholder="Enter Package Title" /></div><span class="remove">Remove Option</span></div></div></div>');
	});
	$('.optionBox').on('click','.remove',function() {
		$(this).parent().remove();
	});
});