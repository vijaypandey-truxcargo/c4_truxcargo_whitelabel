<div class="content-inner container-fluid pb-0" id="page_layout">  
        <?php include 'wallet_top.php';?>
        <div class="card">               
            <div class="card-body">                     
                <div class="custom-tab">
                    <div class="tab-content pt-2" id="nav-tabContent">
                        <div class="table-responsive border rounded">
                             <table class="table m-0">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                     <th> Particulars</th>
                                     <th> Transaction Id</th>                                    
                                    <th> Credit (<i class="fa fa-inr"></i>)</th>
                                    <th> Debit (<i class="fa fa-inr"></i>)</th>
                                    <th> Closing Balance (<i class="fa fa-inr"></i>)</th>
                                </tr>
                            </thead>
                            <tbody id="result">
                            <?php foreach ($code as $key):                               
                                $debit=$credit=0;
                                if($key->amount<0){$debit=number_format(str_replace('-', '',$key->amount),2);}else{$credit=number_format(str_replace('-', '',$key->amount),2);}
                                
                                ?>
                                <tr class="active">         
                                    <td width="18%"><i class="fa fa-calendar"></i> &nbsp; <?= date('d M, Y h:i',strtotime($key->date)); ?></td>
                                    <td width="20%"><?= $key->reason; ?> </td>
                                    <td width="20%"><?php if(!empty($key->transaction)){ echo $key->transaction ;}?></td>                                   
                                    <td><?php if($credit>0){?><span style="color:green"><?= $credit;?></span><?php } else{ echo '-';} ?></td> 
                                    <td><?php if($debit>0){?><span style="color:red"><?= $debit;?></span><?php } else{ echo '-';} ?></td> 
                                    <td><?= round($balance($key->id),2);?></td> 
                                </tr>
                           <?php endforeach;?>
                           </tbody>
                          </table>                         
                        </div>   
                         <p class="pagination" id="pagination"><?php echo $links; ?></p>
                    </div>
                </div>
            </div>
        </div> 
    </div>   
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
