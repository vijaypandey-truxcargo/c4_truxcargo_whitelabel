<style> ul li, ol li, dl li { line-height:1.9}</style>
<div class="content-inner container-fluid pb-0" id="page_layout">    
         <div class="col-md-12 mb-2">
              <div class="row">
                <div class="col-12 col-xl-12">
                  <h3 class="font-weight-bold mt-2"><?= html_escape($policy_title ?? 'Terms & Conditions'); ?></h3>
                 </div>                 
              </div>
            </div>
        
               
        <div class="card">
             <div class="card-body">  
                 <div class="col-12 col-xl-12">
                   <div class=" terms"> 
                          <?php foreach ($data as $key):?>
                <h2> <?= html_escape($key->title);?></h2>
                 <?= $key->detail;?>
                <?php endforeach;?> 
                <?php if (empty($data)): ?><p>Content has not been published yet.</p><?php endif; ?>
                  
                  </div>      
            </div>
               </div>
         </div>
    </div> 
   
