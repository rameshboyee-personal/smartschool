<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-book"></i> Ledger Sub Head</h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo isset($ledgersubhead) ? 'Edit Sub Head' : 'Add Sub Head'; ?></h3>
                    </div>
                    <?php
                    $action_url = isset($ledgersubhead)
                        ? site_url('financereports/editledgersubhead/' . $ledgersubhead['id'])
                        : site_url('financereports/ledgersubhead');
                    ?>
                    <form id="ledgersubheadform" action="<?php echo $action_url; ?>" method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php if ($this->session->flashdata('msg')) { ?>
                                <?php echo $this->session->flashdata('msg'); ?>
                                <?php $this->session->unset_userdata('msg'); ?>
                            <?php } ?>
                            <?php if (isset($error_message)) { ?>
                                <div class="alert alert-danger"><?php echo $error_message; ?></div>
                            <?php } ?>
                            <?php echo $this->customlib->getCSRF(); ?>

                            <div class="form-group">
                                <label for="ledger_head_id">Ledger Head <small class="req">*</small></label>
                                <?php $selected_head = set_value('ledger_head_id', isset($ledgersubhead['ledger_head_id']) ? $ledgersubhead['ledger_head_id'] : ''); ?>
                                <select id="ledger_head_id" name="ledger_head_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php if (!empty($ledgerheadlist)) {
                                        foreach ($ledgerheadlist as $head) { ?>
                                            <option value="<?php echo $head['id']; ?>" <?php echo ($selected_head == $head['id']) ? 'selected="selected"' : ''; ?>>
                                                <?php echo htmlspecialchars($head['head_name']); ?>
                                            </option>
                                    <?php }
                                    } ?>
                                </select>
                                <span class="text-danger"><?php echo form_error('ledger_head_id'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="sub_head_name">Sub Head Name <small class="req">*</small></label>
                                <input id="sub_head_name" name="sub_head_name" type="text" class="form-control" value="<?php echo set_value('sub_head_name', isset($ledgersubhead['sub_head_name']) ? $ledgersubhead['sub_head_name'] : ''); ?>" />
                                <span class="text-danger"><?php echo form_error('sub_head_name'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="description"><?php echo $this->lang->line('description'); ?></label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description', isset($ledgersubhead['description']) ? $ledgersubhead['description'] : ''); ?></textarea>
                                <span class="text-danger"><?php echo form_error('description'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="is_active">Status <small class="req">*</small></label>
                                <?php $current_status = set_value('is_active', isset($ledgersubhead['is_active']) ? $ledgersubhead['is_active'] : 'yes'); ?>
                                <select id="is_active" name="is_active" class="form-control">
                                    <option value="yes" <?php echo ($current_status === 'yes') ? 'selected="selected"' : ''; ?>>Active</option>
                                    <option value="no" <?php echo ($current_status === 'no') ? 'selected="selected"' : ''; ?>>Inactive</option>
                                </select>
                                <span class="text-danger"><?php echo form_error('is_active'); ?></span>
                            </div>
                        </div>
                        <div class="box-footer">
                            <?php if (isset($ledgersubhead)) { ?>
                                <a href="<?php echo site_url('financereports/ledgersubhead'); ?>" class="btn btn-default">Cancel</a>
                            <?php } ?>
                            <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Sub Head List</h3>
                    </div>
                    <div class="box-body">
                        <div class="download_label">Sub Head List</div>
                        <div class="table-responsive mailbox-messages">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th>Ledger Head</th>
                                        <th>Sub Head Name</th>
                                        <th><?php echo $this->lang->line('description'); ?></th>
                                        <th>Status</th>
                                        <th class="text-right noExport"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($ledgersubheadlist)) {
                                        foreach ($ledgersubheadlist as $subhead) { ?>
                                            <tr>
                                                <td class="mailbox-name"><?php echo htmlspecialchars($subhead['head_name'] ?? ''); ?></td>
                                                <td class="mailbox-name"><?php echo htmlspecialchars($subhead['sub_head_name']); ?></td>
                                                <td class="mailbox-name"><?php echo htmlspecialchars($subhead['description']); ?></td>
                                                <td>
                                                    <?php if ($subhead['is_active'] === 'yes') { ?>
                                                        <span class="label label-success">Active</span>
                                                    <?php } else { ?>
                                                        <span class="label label-default">Inactive</span>
                                                    <?php } ?>
                                                </td>
                                                <td class="mailbox-date pull-right no-print">
                                                    <a href="<?php echo base_url(); ?>financereports/editledgersubhead/<?php echo $subhead['id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="<?php echo base_url(); ?>financereports/deleteledgersubhead/<?php echo $subhead['id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm'); ?>');">
                                                        <i class="fa fa-remove"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
