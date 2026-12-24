<div id="customer-results">
    <table class="table table-responsive" style="margin-top: 40px" id="example">
        <thead>
            <tr>
                <th> ID</th>
                <th> Date</th>
                <!-- <th> Username</th> -->
                <th> Customer Code</th>
                <!-- <th> Name</th> -->
                <th> Type</th>
                <th> Contact Info</th>
                <th> Company Name</th>
                <th>GST & Preference</th>
                <th>COD Plan</th>
                <th>POC</th>
                <th> Status</th>
                <th> Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $companyMap = [];
            foreach ($company as $companyRow) {
                $companyMap[$companyRow->id] = $companyRow->name;
            }

            foreach ($code as $key): $count++;
        ?>
            <tr>
                <td><?= $count; ?></td>
                <td><?= date('d M Y', strtotime($key->date)); ?></td>
                <!-- <td><b><?= $key->username; ?></b> <br>(<?= $key->panel; ?>)</td> -->
                <td>
                    <a href="#"
                       class="customer-code-popover"
                       data-toggle="popover"
                       data-placement="right"
                       data-trigger="hover"
                       data-container="body"
                       data-content="<?= html_escape(trim($key->first . ' ' . $key->last)); ?>">
                        <?= html_escape($key->code); ?>
                    </a>
                </td>
                <!-- <td><?= $key->first; ?> <?= $key->last; ?></td> -->
                <td><?= $key->wallet; ?>
                    <!-- <br>(<?= $key->type; ?>) -->
                </td>
                <td><?= $key->phone; ?></td>
                <td><?= $companyMap[$key->company] ?? ''; ?></td>
                <td>
                    <?php if (!empty($key->gst)) { echo $key->gst; } else { echo 'NA'; } ?><br>
                    <b>(<?= $key->gstpre; ?>)</b>
                </td>
                <td><?= $key->cod_plan; ?></td>
                <td><?= $poc($key->id); ?></td>
                <td>
                    <?php if ($key->status == 1) { echo '<span class="gactive">Active</span>'; } else { echo '<span class="inactive">Inactive</span>'; } ?>
                </td>
                <td width="15%">
                    <?php
                        echo anchor("admin/customer/edit_customer/{$key->id}", '<i class="fa fa-pencil"></i>', ['class' => 'btn btn-primary pull-left', 'title' => 'Edit Profile']);
                        echo anchor("admin/billing/ledger/{$key->id}", '<i class="fa fa-bookmark"></i>', ['class' => 'btn btn-success pull-left ml-1', 'title' => 'Ledger', 'target' => '_blank']);
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="pagination"><?= $links; ?></p>
</div>
