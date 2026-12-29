<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-book"></i> Cashbook</h1>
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
                    <form id="cashbookForm" method="post">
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
                            <div id="customDateRange" style="display:none;">
                                <div class="col-sm-3 col-md-3">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('date_from'); ?></label>
                                        <input type="text" name="date_from" id="date_from" class="form-control date" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3">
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
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-aqua">
                                    <span class="info-box-icon"><i class="fa fa-balance-scale"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Opening Balance</span>
                                        <span class="info-box-number" id="cb_opening"><?php echo $currency_symbol; ?>0.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-green">
                                    <span class="info-box-icon"><i class="fa fa-arrow-down"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Period Income</span>
                                        <span class="info-box-number" id="cb_income"><?php echo $currency_symbol; ?>0.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-red">
                                    <span class="info-box-icon"><i class="fa fa-arrow-up"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Period Expense</span>
                                        <span class="info-box-number" id="cb_expense"><?php echo $currency_symbol; ?>0.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="info-box bg-yellow">
                                    <span class="info-box-icon"><i class="fa fa-money"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Cash in Hand / Closing</span>
                                        <span class="info-box-number" id="cb_closing"><?php echo $currency_symbol; ?>0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><i class="fa fa-book"></i> Cash Books</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover cashbook-list" data-export-title="Cash Books">
                            <thead>
                                <tr>
                                    <th>Account</th>
                                    <th>Account Name</th>
                                    <th>Sub Head</th>
                                    <th>Income (<?php echo $currency_symbol; ?>)</th>
                                    <th>Expense (<?php echo $currency_symbol; ?>)</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                        <div class="text-right" style="margin-top: 10px; font-size: 16px;">
                            <strong>Cash in Hand / Closing Balance : <span id="cb_closing_footer"><?php echo $currency_symbol; ?>0.00</span></strong>
                        </div>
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
    var table = $('.cashbook-list').DataTable({
        processing: true,
        serverSide: false,
        ordering: false,
        paging: false,
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copyHtml5', text: '<i class="fa fa-files-o"></i>', titleAttr: 'Copy', className: 'btn-copy' },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel-o"></i>', titleAttr: 'Excel', className: 'btn-excel' },
            { extend: 'csvHtml5', text: '<i class="fa fa-file-text-o"></i>', titleAttr: 'CSV', className: 'btn-csv' },
            { extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf-o"></i>', titleAttr: 'PDF', className: 'btn-pdf' },
            { extend: 'print', text: '<i class="fa fa-print"></i>', titleAttr: 'Print', className: 'btn-print' }
        ],
        ajax: {
            url: '<?php echo base_url("financereports/getcashbook"); ?>',
            type: 'POST',
            data: function (d) {
                d.search_type = $('#search_type').val();
                d.date_from   = $('#date_from').val();
                d.date_to     = $('#date_to').val();
            },
            dataSrc: function (json) {
                if (json.summary) {
                    $('#cb_opening').text(json.summary.opening);
                    $('#cb_income').text(json.summary.income);
                    $('#cb_expense').text(json.summary.expense);
                    $('#cb_closing').text(json.summary.closing);
                    $('#cb_closing_footer').text(json.summary.closing);
                }
                return json.data || [];
            }
        }
    });

    $('#cashbookForm').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload();
    });
});
</script>
