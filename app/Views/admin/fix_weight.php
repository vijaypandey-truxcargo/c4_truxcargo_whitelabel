 <style>#partner{ display: none} .card h4{color: #0076cb}</style>
<div id="page-wrapper">
   <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left"><?= $page_title;?></h3>        
        <div class="clearfix"></div>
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
  	    <div class="well1 white mt-3">
  <?= form_open('admin/activity/fix_weight',['class'=>'form-floating'])?>  
 <div class="content">
    <div class="animated fadeIn">
       <div class="row">
          <div class="col-lg-5">              
              <div class="card">
                <div class="card-header"><strong class="card-title">LR Details</strong></div>
                <div class="card-body">                 
                    <div class="card-body">
                        <div class="col-lg-12">     
                            <div class="form-group">
                               <input type="text" name="lrnum" id="lrnum" class="form-control" onkeyup="checkInput(this);lrn()" placeholder=" LR No. *" required="required">
                            </div>
                            <div class="form-group">
                              <label class="control-label mb-1"> Weight(Kg) <span class="red">*</span></label>
                              <input name="weight" id="weight" placeholder="Weight" onkeyup="checkInput(this);" class="form-control" required="required">
                            </div>
                        </div>
                    </div>                   
               </div>
            </div> 
          </div> 
           <div class="col-lg-7">
               <div class="card">
                   <div class="card-header"><strong class="card-title">Dimensions(cm) </strong></div>
                   <div class="card-body">  
                       <div id="dimension">
                           <div class="row" id="row0">
                  <div class="col-lg-2">     
                    <div class="form-group">
                      <label class="control-label mb-1">Qty <span class="red">*</span></label>
                      <input  name="count[]" id="count0" type="text" placeholder="Qty" class="count form-control" onkeyup="checkInput(this);getCounttotal(0)" required="required">
                      <span id="cerror" class="red"></span> 
                    </div>
                  </div>
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Length <span class="red">*</span></label>
                      <input  name="length[]" id="length0" type="text" placeholder="Length"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)" required="required">
                     <span id="lerror" class="red"></span> 
                    </div>
                  </div>
                  
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Width <span class="red">*</span></label>
                      <input  name="width[]" id="width0" type="text" placeholder="Width"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)" required="required">
                      <span id="wierror" class="red"></span>
                    </div>
                  </div>
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Height <span class="red">*</span></label>
                      <input  name="height[]" id="height0" type="text" placeholder="Height"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)" required="required">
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
               <button  id="add2" type="button" class=" btn btn-danger btn-sm">+ Add More</button> 
           </div>  
            </div>
      </div> 
           </div>
           <div class="form-group col-lg-12 text-center">
                   <?= form_submit(['name'=>'submit','value'=>'Submit','class'=>'btn btn-primary'])?>
                  </div>  
       </div>
    </div>
  </div>
   <?= form_close();?>
  <div class="clearfix"></div> 
 