<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-book"></i> Ledger Head Report</h1>
    </section>
    <section class="content">
        <?php $this->load->view('financereports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <form id="ledgerHeadReportForm" method="post">
                        <div class="box-body row">
                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('search_type'); ?></label>
                                    <select class="form-control" name="search_type" id="search_type" onchange="toggleCustomDates(this.value)">
                                        <?php foreach ($searchlist as $key => $search) { ?>
                                            <option value="<?php echo $key; ?>" <?php echo ($key === 'this_month') ? 'selected' : ''; ?>><?php echo $search; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-4">
                                <div class="form-group">
                                    <label>Ledger Head</label>
                                    <select class="form-control" name="ledger_head_id" id="ledger_head_id">
                                        <option value="">All</option>
                                        <?php if (!empty($ledgerheadlist)) {
                                            foreach ($ledgerheadlist as $lhead) { ?>
                                                <option value="<?php echo $lhead['id']; ?>"><?php echo htmlspecialchars($lhead['head_name']); ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div id="customDateRange" style="display:none;">
                                <div class="col-sm-2 col-md-2">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('date_from'); ?></label>
                                        <input type="text" name="date_from" id="date_from" class="form-control date" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-sm-2 col-md-2">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('date_to'); ?></label>
                                        <input type="text" name="date_to" id="date_to" class="form-control date" autocomplete="off" />
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary btn-sm pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="box-body">
                        <div class="row" style="margin-bottom: 15px;">
                            <div class="col-md-4 col-sm-6">
                                <div class="info-box bg-green">
                                    <span class="info-box-icon"><i class="fa fa-arrow-down"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Income</span>
                                        <span class="info-box-number" id="sum_income"><?php echo $currency_symbol; ?>0.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="info-box bg-red">
                                    <span class="info-box-icon"><i class="fa fa-arrow-up"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Expense</span>
                                        <span class="info-box-number" id="sum_expense"><?php echo $currency_symbol; ?>0.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="info-box bg-yellow">
                                    <span class="info-box-icon"><i class="fa fa-calculator"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Net Total</span>
                                        <span class="info-box-number" id="sum_net"><?php echo $currency_symbol; ?>0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><i class="fa fa-money"></i> Ledger Head Report</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover ledger-head-report-list" data-export-title="Ledger Head Report">
                            <thead>
                                <tr>
                                    <th>Ledger Head</th>
                                    <th>Total Income (<?php echo $currency_symbol; ?>)</th>
                                    <th>Total Expense (<?php echo $currency_symbol; ?>)</th>
                                    <th>Total / Balance (<?php echo $currency_symbol; ?>)</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
function toggleCustomDates(val) {
    if (val === 'period') {
        $('#customDateRange').show();
    } else {
        $('#customDateRange').hide();
    }
}

$(document).ready(function () {
    var table = $('.ledger-head-report-list').DataTable({
        processing: true,
        serverSide: false,
        ordering: false,
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copyHtml5', text: '<i class="fa fa-files-o"></i>', titleAttr: 'Copy', className: 'btn-copy' },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i>', titleAttr: 'Excel', className: 'btn-excel' },
            { extend: 'csvHtml5', text: '<i class="fa fa-file-text-o"></i>', titleAttr: 'CSV', className: 'btn-csv' },
            { extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i>', titleAttr: 'PDF', className: 'btn-pdf' },
            { extend: 'print', text: '<i class="fa fa-print"></i>', titleAttr: 'Print', className: 'btn-print' }
        ],
        ajax: {
            url: '<?php echo base_url("financereports/getledgerheadreport"); ?>',
            type: 'POST',
            data: function (d) {
                d.search_type    = $('#search_type').val();
                d.ledger_head_id = $('#ledger_head_id').val();
                d.date_from      = $('#date_from').val();
                d.date_to        = $('#date_to').val();
            },
            dataSrc: function (json) {
                if (json.summary) {
                    $('#sum_income').text(json.summary.income);
                    $('#sum_expense').text(json.summary.expense);
                    $('#sum_net').text(json.summary.net);
                }
                return json.data || [];
            }
        }
    });

    $('#ledgerHeadReportForm').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload();
    });
});
</script>
