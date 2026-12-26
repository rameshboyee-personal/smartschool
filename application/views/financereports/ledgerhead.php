<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-book"></i> Ledger Head</h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo isset($ledgerhead) ? 'Edit Ledger Head' : 'Add Ledger Head'; ?></h3>
                    </div>
                    <?php
                    $action_url = isset($ledgerhead)
                        ? site_url('financereports/editledgerhead/' . $ledgerhead['id'])
                        : site_url('financereports/ledgerhead');
                    ?>
                    <form id="ledgerheadform" action="<?php echo $action_url; ?>" method="post" accept-charset="utf-8">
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
                                <label for="head_name">Head Name <small class="req">*</small></label>
                                <input autofocus="" id="head_name" name="head_name" type="text" class="form-control" value="<?php echo set_value('head_name', isset($ledgerhead['head_name']) ? $ledgerhead['head_name'] : ''); ?>" />
                                <span class="text-danger"><?php echo form_error('head_name'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="description"><?php echo $this->lang->line('description'); ?></label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description', isset($ledgerhead['description']) ? $ledgerhead['description'] : ''); ?></textarea>
                                <span class="text-danger"><?php echo form_error('description'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="is_active">Status <small class="req">*</small></label>
                                <?php $current_status = set_value('is_active', isset($ledgerhead['is_active']) ? $ledgerhead['is_active'] : 'yes'); ?>
                                <select id="is_active" name="is_active" class="form-control">
                                    <option value="yes" <?php echo ($current_status === 'yes') ? 'selected="selected"' : ''; ?>>Active</option>
                                    <option value="no" <?php echo ($current_status === 'no') ? 'selected="selected"' : ''; ?>>Inactive</option>
                                </select>
                                <span class="text-danger"><?php echo form_error('is_active'); ?></span>
                            </div>
                        </div>
                        <div class="box-footer">
                            <?php if (isset($ledgerhead)) { ?>
                                <a href="<?php echo site_url('financereports/ledgerhead'); ?>" class="btn btn-default">Cancel</a>
                            <?php } ?>
                            <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Ledger Head List</h3>
                    </div>
                    <div class="box-body">
                        <div class="download_label">Ledger Head List</div>
                        <div class="table-responsive mailbox-messages">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th>Head Name</th>
                                        <th><?php echo $this->lang->line('description'); ?></th>
                                        <th>Status</th>
                                        <th class="text-right noExport"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($ledgerheadlist)) {
                                        foreach ($ledgerheadlist as $head) { ?>
                                            <tr>
                                                <td class="mailbox-name"><?php echo htmlspecialchars($head['head_name']); ?></td>
                                                <td class="mailbox-name"><?php echo htmlspecialchars($head['description']); ?></td>
                                                <td>
                                                    <?php if ($head['is_active'] === 'yes') { ?>
                                                        <span class="label label-success">Active</span>
                                                    <?php } else { ?>
                                                        <span class="label label-default">Inactive</span>
                                                    <?php } ?>
                                                </td>
                                                <td class="mailbox-date pull-right no-print">
                                                    <a href="<?php echo base_url(); ?>financereports/editledgerhead/<?php echo $head['id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="<?php echo base_url(); ?>financereports/deleteledgerhead/<?php echo $head['id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm'); ?>');">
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
