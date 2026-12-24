  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add B2B Weight Entry</h3>
            <?= anchor('admin/truxcargo/weight','View Weight Entry',['class'=>'btn btn-success pull-right']);?>
		<div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
	 <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open('admin/truxcargo/insert_weight',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
             <div class="card">
                 <div class="card-body">  
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">LR No</label>
                  <input type="text" name="lrnum" class="form-control" required="required"> 
              </div>
              </div>
              
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">No. Of Box</label>
                  <input type="number" name="qty" id="box" class="form-control" required="required"> 
              </div>
              </div>
              
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Weight (Kg)</label>
                   <input type="number" name="kg" class="form-control" required="required"> 
              </div>
              </div>       
                     </div>
              </div>
             <div class="clearfix"></div>
         
         <div class="card">
        <div class="card-header">
           <strong class="card-title">Dimensions(cm) </strong>
        </div>
        <div class="card-body">            
           <div id="dimension">
              <div class="row" id="row0">
                  <div class="col-lg-2">     
                    <div class="form-group">
                      <label class="control-label mb-1">Qty <span class="red">*</span></label>
                      <input  name="count[]" id="count0" type="text" placeholder="Qty" class="count form-control" onkeyup="checkInput(this);getCounttotal(0)">
                      <span id="cerror" class="red"></span> 
                    </div>
                  </div>
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Length <span class="red">*</span></label>
                      <input  name="length[]" id="length0" type="text" placeholder="Length"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)">
                     <span id="lerror" class="red"></span> 
                    </div>
                  </div>
                  
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Width <span class="red">*</span></label>
                      <input  name="width[]" id="width0" type="text" placeholder="Width"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)">
                      <span id="wierror" class="red"></span>
                    </div>
                  </div>
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Height <span class="red">*</span></label>
                      <input  name="height[]" id="height0" type="text" placeholder="Height"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)">
                      <span id="herror" class="red"></span>
                    </div>
                  </div>
              </div>
           
 <script>
$(document).ready(function(){
 var i=1;
 $('#add2').click(function(){
 i++;
 $('#dimension').append('<div class="row" id="row'+i+'"><div class="col-lg-2"><div class="form-group"><input onkeyup="checkInput(this);getCounttotal('+i+')"  name="count[]" type="text" placeholder="Qty" class="count form-control" id="count'+i+'" required="required"><span id="cqerror'+i+'" class="red"></span> </div></div><div class="col-lg-3"><div class="form-group"><input  name="length[]" id="length'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="Length" class=" form-control" required="required"></div></div><div class="col-lg-3"><div class="form-group"><input  name="width[]" id="width'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="Width" class=" form-control" required="required"></div></div><div class="col-lg-3"><div class="form-group"><input  name="height[]" id="height'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="Height" class=" form-control" required="required"></div></div><div class="col-lg-1" style="padding:0"><div class="form-group"><button class="btn btn-default btn_remove2" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></div></div></div>');
	});
        $(document).on('click', '.btn_remove2', function(){
		var button_id = $(this).attr("id"); 
		$('#row'+button_id+'').remove();
                var sum = 0;
                $(".qty").each(function(){ sum += +$(this).val(); });	
         document.getElementById("box").innerHTML = sum;
	});
});
</script>  
          </div>
            <div id="counterror"></div>
            <div class="text-center mt-2">
               <button  id="add2" type="button" class=" btn btn-danger btn-sm" style="opacity:0">+ Add More</button> 
           </div>  
            </div>
      </div> 
          <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
            <script>
                function getCounttotal(num){  
        var c = document.getElementById("count0").value;
        var l = document.getElementById("length0").value;
        var h = document.getElementById("height0").value;
        var w = document.getElementById("width0").value;
        var count = 0;
         $(".count").each(function(){ count += +$(this).val(); });
         var box = $( "#box" ).val();
       var left  = box - count;  
         if(c!=="" && l!=="" && h!=="" && w!=="" && count<box){
             $('#add2').css('opacity', '1');} else{$('#add2').css('opacity', '0');}
        
        if(count<box){document.getElementById("counterror").innerHTML = '<font color="blue">'+left+' package(s) left!</font>';}
        else if(count>box){document.getElementById("counterror").innerHTML = '<font color="red">'+left+' package(s) are exceed!</font>';}
        else{document.getElementById("counterror").innerHTML = '';}          
     }
     </script>
   
            