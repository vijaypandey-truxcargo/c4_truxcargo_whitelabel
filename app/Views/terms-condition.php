<div class="content-inner container-fluid pb-0" id="page_layout">       
         <div class="col-md-12 mb-2">
              <div class="row">
                <div class="col-12 col-xl-12">
                  <h3 class="font-weight-bold mt-2">Terms & Conditions</h3>
                 </div>                 
              </div>
            </div>
        
               
        <div class="card">
             <div class="card-body">  
                   <div class=" terms"> 
                          <?php foreach ($data as $key):?>
                <h2> <?= $key->title;?></h2>
                 <?= $key->detail;?>
                <?php endforeach;?> 
                  
                        
            </div>
               </div>
         </div>
</div> 
   