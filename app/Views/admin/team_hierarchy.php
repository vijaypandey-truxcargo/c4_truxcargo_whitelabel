<script>
    function validate(form) {
        return confirm('Do you really want to delete this record ?');   
    }
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/orgchart/2.1.3/css/jquery.orgchart.min.css">
  
<style>
    .title {
    text-transform: capitalize;
}
    #chart-container {
  font-family: Arial;
  height: 420px;
  border: 2px dashed #aaa;
  border-radius: 5px;
  overflow: auto;
  text-align: center;
}

.orgchart {
  background: #fff; 
}
.orgchart td.left, .orgchart td.right, .orgchart td.top {
  border-color: #aaa;
}
.orgchart td>.down {
  background-color: #aaa;
}
.orgchart .middle-level .title {
  background-color: #006699;
}
.orgchart .middle-level .content {
  border-color: #006699;
}
.orgchart .product-dept .title {
  background-color: #009933;
}
.orgchart .product-dept .content {
  border-color: #009933;
}
.orgchart .rd-dept .title {
  background-color: #993366;
}
.orgchart .rd-dept .content {
  border-color: #993366;
}
.orgchart .pipeline1 .title {
  background-color: #996633;
}
.orgchart .pipeline1 .content {
  border-color: #996633;
}
.orgchart .frontend1 .title {
  background-color: #cc0066;
}
.orgchart .frontend1 .content {
  border-color: #cc0066;
} 
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/orgchart/2.1.3/js/jquery.orgchart.min.js"></script>
<div id="page-wrapper">
  <div class="col-md-12 graphs">
     <div class="xs">
  	<h3 class="pull-left"><?= $page_title;?> </h3>
        <?= anchor('admin/hierarchy/add','Add Team Hierarchy',['class'=>'btn btn-success pull-right']);?>
	<div class="clearfix"></div>
        <div class="well1 white" style="min-height: 600px">
            <div id="chart-container"></div>
            
            <table class="table table-responsive" style="margin-top: 40px">
                  <thead>
                      <tr>
                          <th>Team Members</th> 
                          <th>Designation</th> 
                          <th>Reporting Manager</th>
                          <?php if(in_array("Add Hierarchy", $GLOBALS['permission'])) {?><th>ACTION</th>    <?php }?> 
                       </tr>
                  </thead>
                  <tbody>
                   <?php   foreach ($hier as $key): ?>
                      <tr class="active">
                        <td><?= $key->child;?></td>
                         <td><?= $key->type;?></td>
                         <td><?= $key->parent;?></td>
                        <?php if(in_array("Add Hierarchy", $GLOBALS['permission'])) {?> <td>
                            <?php 
                             echo anchor("admin/hierarchy/edit/{$key->id}",'Edit',['class'=>'btn btn-primary mr-1 pull-left']);
                             echo form_open('admin/hierarchy/delete',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger ml-1']),
                           form_close();
                            ?>
                        </td>    <?php }?>                                    
                       </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
        </div>
     </div>
    <?php $parent = $member('Admin');?>
      
      <script id="rendered-js">
        'use strict';
(function($){

  $(function() {

    var datascource = {
      'name': '<?= $ceo;?>',
      'title': 'CEO',
      'children': [
        <?php foreach ($parent as $parent){ ?>  
        { 'name': '<?= $parent->child;?>', 'title': '<?= $parent->type;?>', 'className': 'middle-level',
          'children': [
           <?php $child = $member($parent->child);
            foreach ($child as $child){ ?>   
            { 'name': '<?= $child->child;?>', 'title': '<?= $child->type;?>', 'className': 'product-dept',
              'children': [
                <?php $child1 = $member($child->child);
                foreach ($child1 as $child1){ ?>     
                { 'name': '<?= $child1->child;?>', 'title': '<?= $child1->type;?>', 'className': 'pipeline1' },
                 <?php }?>           
              ]
            },
            <?php }?>        
          ]
        },
        <?php }?>
      ]
    };
      var oc = $('#chart-container').orgchart({
      'data' : datascource,
      'nodeContent': 'title'
    });

  });

})(jQuery);
    </script>
    
    
