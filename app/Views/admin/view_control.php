<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Access Control</h3>
         <?php if(in_array("Add Access Control", $GLOBALS['permission'])){ echo anchor('admin/control/add','Add Access Control',['class'=>'btn btn-danger pull-right']);}?>
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
          </div>  
		 
          <div class="bs-example4" data-example-id="contextual-table">
              <form method="get" action="<?= base_url('admin/control'); ?>" id="controlFilters" class="row" style="margin: 0 0 20px;">
                  <div class="col-md-4">
                      <input type="text" name="username" class="form-control"
                             placeholder="Search by Admin Username"
                             value="<?= html_escape($selected_username); ?>">
                  </div>
                  <div class="col-md-3">
                      <select name="role" class="form-control">
                          <option value="">All Roles</option>
                          <?php foreach ($roles as $role): ?>
                              <option value="<?= (int) $role->id; ?>"
                                  <?= ((string) $selected_role === (string) $role->id) ? 'selected' : ''; ?>>
                                  <?= html_escape($role->name); ?>
                              </option>
                          <?php endforeach; ?>
                      </select>
                  </div>
                  <div class="col-md-3">
                      <button type="submit" class="btn btn-primary">Search</button>
                      <a href="<?= base_url('admin/control'); ?>" id="resetControlFilters" class="btn btn-default">Reset</a>
                  </div>
              </form>

              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                           <th>User Name</th>
                           <th>Role</th>
                          <th width="60%">Permission</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                      <?php $this->load->view('admin/control_rows', ['code' => $code, 'count' => $count]); ?>
                  </tbody>
              </table> 
               <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>

<script>
(function ($) {
    var $form = $('#controlFilters');
    var $username = $form.find('[name="username"]');
    var $role = $form.find('[name="role"]');
    var request = null;
    var debounceTimer = null;

    function updateUrl(username, role) {
        var params = {};
        if (username) {
            params.username = username;
        }
        if (role) {
            params.role = role;
        }

        var query = $.param(params);
        window.history.replaceState(
            null,
            '',
            <?= json_encode(base_url('admin/control')); ?> + (query ? '?' + query : '')
        );
    }

    function searchControls() {
        var username = $.trim($username.val());
        var role = $role.val();

        if (request) {
            request.abort();
        }

        request = $.ajax({
            url: <?= json_encode(base_url('admin/control/ajax_search')); ?>,
            type: 'GET',
            dataType: 'json',
            data: {
                username: username,
                role: role
            }
        }).done(function (response) {
            var table = $.fn.DataTable && $.fn.DataTable.isDataTable('#example')
                ? $('#example').DataTable()
                : null;

            if (table) {
                table.clear();
                $(response.rows).filter('tr').each(function () {
                    table.row.add(this);
                });
                table.draw();
            } else {
                $('#example tbody').html(response.rows);
            }

            $('.pagination').html(response.links || '');
            updateUrl(username, role);
        });
    }

    $form.on('submit', function (event) {
        event.preventDefault();
        searchControls();
    });

    $username.on('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(searchControls, 300);
    });

    $role.on('change', searchControls);

    $('#resetControlFilters').on('click', function (event) {
        event.preventDefault();
        $username.val('');
        $role.val('').trigger('change.select2');
        searchControls();
    });
})(jQuery);
</script>

