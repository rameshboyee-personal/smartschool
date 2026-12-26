<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$is_edit         = isset($edit_ledger) && !empty($edit_ledger);
$default_tx      = $is_edit ? $edit_ledger['entry_type'] : ($can_add_income ? 'income' : 'expense');
$selected_tx     = set_value('transaction_type', $default_tx);
$form_action     = $is_edit
    ? base_url('financereports/editledger/' . $edit_ledger['entry_type'] . '/' . $edit_ledger['id'])
    : base_url('financereports/addledger');
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-book"></i> <?php echo $is_edit ? 'Edit Ledger' : 'Add Ledger'; ?></h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $is_edit ? 'Edit Ledger' : 'Add Ledger'; ?></h3>
                    </div>
                    <form id="addLedgerForm" action="<?php echo $form_action; ?>" name="addLedgerForm" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                        <div class="box-body">
                            <?php if (form_error('validate_storage')) { ?>
                                <div class="alert alert-danger"><?php echo form_error('validate_storage'); ?></div>
                            <?php } ?>
                            <?php if ($this->session->flashdata('msg')) {
                                echo $this->session->flashdata('msg');
                                $this->session->unset_userdata('msg');
                            } ?>
                            <?php echo $this->customlib->getCSRF(); ?>

                            <div class="form-group">
                                <label for="transaction_type">Transaction Type <small class="req">*</small></label>
                                <?php if ($is_edit) { ?>
                                    <input type="hidden" name="transaction_type" value="<?php echo $edit_ledger['entry_type']; ?>" />
                                    <select id="transaction_type" class="form-control" disabled="disabled">
                                        <option value="income" <?php echo ($selected_tx === 'income') ? 'selected="selected"' : ''; ?>>Income</option>
                                        <option value="expense" <?php echo ($selected_tx === 'expense') ? 'selected="selected"' : ''; ?>>Expense</option>
                                    </select>
                                <?php } else { ?>
                                    <select id="transaction_type" name="transaction_type" class="form-control">
                                        <?php if ($can_add_income) { ?>
                                            <option value="income" <?php echo ($selected_tx === 'income') ? 'selected="selected"' : ''; ?>>Income</option>
                                        <?php } ?>
                                        <?php if ($can_add_expense) { ?>
                                            <option value="expense" <?php echo ($selected_tx === 'expense') ? 'selected="selected"' : ''; ?>>Expense</option>
                                        <?php } ?>
                                    </select>
                                <?php } ?>
                                <span class="text-danger"><?php echo form_error('transaction_type'); ?></span>
                            </div>

                            <div class="form-group" id="ledger_head_group">
                                <label for="ledger_head_id">Ledger Head <small class="req">*</small></label>
                                <?php $selected_head = set_value('ledger_head_id', $is_edit ? ($edit_ledger['ledger_head_id'] ?? '') : ''); ?>
                                <select id="ledger_head_id" name="ledger_head_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php if (!empty($ledgerheadlist)) {
                                        foreach ($ledgerheadlist as $lhead) { ?>
                                            <option value="<?php echo $lhead['id']; ?>" <?php echo ($selected_head == $lhead['id']) ? 'selected="selected"' : ''; ?>>
                                                <?php echo htmlspecialchars($lhead['head_name']); ?>
                                            </option>
                                    <?php }
                                    } ?>
                                </select>
                                <span class="text-danger"><?php echo form_error('ledger_head_id'); ?></span>
                            </div>

                            <div class="form-group" id="ledger_sub_head_group">
                                <label for="ledger_sub_head_id">Sub Head</label>
                                <?php $selected_sub_head = set_value('ledger_sub_head_id', $is_edit ? ($edit_ledger['ledger_sub_head_id'] ?? '') : ''); ?>
                                <select id="ledger_sub_head_id" name="ledger_sub_head_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php if (!empty($ledgersubheadlist)) {
                                        foreach ($ledgersubheadlist as $lsub) { ?>
                                            <option value="<?php echo $lsub['id']; ?>" <?php echo ($selected_sub_head == $lsub['id']) ? 'selected="selected"' : ''; ?>>
                                                <?php echo htmlspecialchars($lsub['sub_head_name']); ?>
                                            </option>
                                    <?php }
                                    } ?>
                                </select>
                                <span class="text-danger"><?php echo form_error('ledger_sub_head_id'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="name"><?php echo $this->lang->line('name'); ?> <small class="req">*</small></label>
                                <input id="name" name="name" type="text" class="form-control" value="<?php echo set_value('name', $is_edit ? $edit_ledger['name'] : ''); ?>" />
                                <span class="text-danger"><?php echo form_error('name'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="invoice_no"><?php echo $this->lang->line('invoice_number'); ?></label>
                                <input id="invoice_no" name="invoice_no" type="text" class="form-control" value="<?php echo set_value('invoice_no', $is_edit ? $edit_ledger['invoice_no'] : ''); ?>" />
                                <span class="text-danger"><?php echo form_error('invoice_no'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="date"><?php echo $this->lang->line('date'); ?> <small class="req">*</small></label>
                                <?php $default_date = $is_edit ? date($this->customlib->getSchoolDateFormat(), strtotime($edit_ledger['date'])) : date($this->customlib->getSchoolDateFormat()); ?>
                                <input id="date" name="date" type="text" class="form-control date" value="<?php echo set_value('date', $default_date); ?>" readonly="readonly" />
                                <span class="text-danger"><?php echo form_error('date'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="amount"><?php echo $this->lang->line('amount'); ?> (<?php echo $currency_symbol; ?>) <small class="req">*</small></label>
                                <?php $default_amount = $is_edit ? convertBaseAmountCurrencyFormat($edit_ledger['amount']) : ''; ?>
                                <input id="amount" name="amount" type="text" class="form-control" value="<?php echo set_value('amount', $default_amount); ?>" />
                                <span class="text-danger"><?php echo form_error('amount'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="documents"><?php echo $this->lang->line('attach_document'); ?></label>
                                <input id="documents" name="documents" type="file" class="filestyle form-control" data-height="40" />
                                <span class="text-danger"><?php echo form_error('documents'); ?></span>
                            </div>

                            <div class="form-group">
                                <label for="description"><?php echo $this->lang->line('description'); ?></label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description', $is_edit ? $edit_ledger['note'] : ''); ?></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <?php if ($is_edit) { ?>
                                <a href="<?php echo base_url('financereports/addledger'); ?>" class="btn btn-default">Cancel</a>
                            <?php } ?>
                            <button type="submit" class="btn btn-info pull-right" id="submitbtn"><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Recent Ledger Entries (This Month)</h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo base_url('financereports/incomeexpenseledger?from=sidebar'); ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-book"></i> View Full Ledger
                            </a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover example" data-export-title="Recent Ledger Entries">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('date'); ?></th>
                                        <th>Type</th>
                                        <th><?php echo $this->lang->line('name'); ?></th>
                                        <th>Head</th>
                                        <th>Sub Head</th>
                                        <th><?php echo $this->lang->line('invoice_number'); ?></th>
                                        <th class="text-right">Credit (<?php echo $currency_symbol; ?>)</th>
                                        <th class="text-right">Debit (<?php echo $currency_symbol; ?>)</th>
                                        <th class="text-right noExport"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recent_ledger)) {
                                        foreach ($recent_ledger as $row) { ?>
                                            <tr>
                                                <td><?php echo date($this->customlib->getSchoolDateFormat(), strtotime($row['date'])); ?></td>
                                                <td>
                                                    <?php if ($row['entry_type'] === 'income') { ?>
                                                        <span class="label label-success">Income</span>
                                                    <?php } else { ?>
                                                        <span class="label label-danger">Expense</span>
                                                    <?php } ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars($row['head_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars($row['sub_head_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars($row['invoice_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="text-right"><?php echo ((float) $row['credit'] > 0) ? $currency_symbol . amountFormat($row['credit']) : '-'; ?></td>
                                                <td class="text-right"><?php echo ((float) $row['debit'] > 0) ? $currency_symbol . amountFormat($row['debit']) : '-'; ?></td>
                                                <td class="mailbox-date pull-right no-print">
                                                    <?php if ($this->rbac->hasPrivilege($row['entry_type'], 'can_edit')) { ?>
                                                        <a href="<?php echo base_url('financereports/editledger/' . $row['entry_type'] . '/' . $row['id']); ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                    <?php } ?>
                                                    <?php if ($this->rbac->hasPrivilege($row['entry_type'], 'can_delete')) { ?>
                                                        <a href="<?php echo base_url('financereports/deleteledger/' . $row['entry_type'] . '/' . $row['id']); ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm'); ?>');">
                                                            <i class="fa fa-remove"></i>
                                                        </a>
                                                    <?php } ?>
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

<script type="text/javascript">
(function ($) {
    $(document).ready(function () {
        $('#ledger_head_id').on('change', function () {
            var headId = $(this).val();
            var $subSelect = $('#ledger_sub_head_id');
            $subSelect.html('<option value=""><?php echo $this->lang->line('select'); ?></option>');

            if (!headId) {
                return;
            }

            var postData = { ledger_head_id: headId };
            var $csrf = $('#addLedgerForm input[name="ci_csrf_token"]');
            if ($csrf.length) {
                postData.ci_csrf_token = $csrf.val();
            }

            $.ajax({
                url: '<?php echo base_url("financereports/getledgersubheadsbyhead"); ?>',
                type: 'POST',
                dataType: 'json',
                data: postData,
                success: function (res) {
                    if ($.isArray(res) && res.length > 0) {
                        $.each(res, function (i, item) {
                            $('<option>')
                                .val(item.id)
                                .text(item.sub_head_name)
                                .appendTo($subSelect);
                        });
                    }
                }
            });
        });
    });
})(jQuery);
</script>
