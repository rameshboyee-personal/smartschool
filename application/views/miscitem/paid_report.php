<style>
@media print {
    .no-print { display: none !important; }
    .content-wrapper { margin-left: 0 !important; padding: 0 !important; }
    .box { border: none !important; box-shadow: none !important; }
}
.report-header { text-align: center; margin-bottom: 10px; }
.report-title-bar { background: #cccccc; padding: 4px 12px; font-weight: bold; display: inline-block; margin: 6px 0; }
.class-group-row { background: #d9d9d9 !important; font-weight: bold; }
</style>

<div class="content-wrapper">
    <section class="content-header no-print">
        <h1><i class="fa fa-file-text-o"></i> Misc Item Paid - Not Paid</h1>
    </section>

    <section class="content">
        <div class="box box-primary no-print">
            <div class="box-header with-border">
                <h3 class="box-title">Filter Report</h3>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-9">
                        <form action="<?php echo site_url('miscitem/paid_report'); ?>" method="post">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Item</label>
                                    <select name="misc_item_id" id="misc_item_id" class="form-control" required>
                                        <?php foreach ($items as $item) { ?>
                                            <option value="<?php echo $item->id; ?>" <?php echo ($selected_item == $item->id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($item->name); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>Class</label>
                                    <select name="class_id" id="class_id" class="form-control">
                                        <option value="">All</option>
                                        <?php foreach ($classlist as $class) { ?>
                                            <option value="<?php echo $class['id']; ?>" <?php echo ($class_id == $class['id']) ? 'selected' : ''; ?>><?php echo $class['class']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>Section</label>
                                    <select name="section_id" id="section_id" class="form-control">
                                        <option value="">All</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>From Date</label>
                                    <input type="date" name="from_date" class="form-control" value="<?php echo htmlspecialchars($from_date); ?>">
                                </div>
                                <div class="col-md-2">
                                    <label>To Date</label>
                                    <input type="date" name="to_date" class="form-control" value="<?php echo htmlspecialchars($to_date); ?>">
                                </div>
                                <div class="col-md-2">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="all" <?php echo ($status == 'all') ? 'selected' : ''; ?>>All</option>
                                        <option value="paid" <?php echo ($status == 'paid') ? 'selected' : ''; ?>>Paid</option>
                                        <option value="not_paid" <?php echo ($status == 'not_paid') ? 'selected' : ''; ?>>Not Paid (Due)</option>
                                        <option value="not_taken" <?php echo ($status == 'not_taken') ? 'selected' : ''; ?>>Not Taken</option>
                                    </select>
                                </div>
                                <div class="col-md-12" style="margin-top: 10px;">
                                    <button type="button" class="btn btn-default" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
                                    <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-search"></i> Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <form id="paidKeywordForm" action="<?php echo site_url('miscitem/paid_report'); ?>" method="post">
                            <input type="hidden" name="misc_item_id" id="keyword_misc_item_id" value="<?php echo htmlspecialchars((string) $selected_item); ?>">
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Search By Keyword</label>
                                    <input type="text" name="keyword" id="keyword" class="form-control" value="<?php echo htmlspecialchars(isset($keyword) ? $keyword : ''); ?>" placeholder="Student Name, Adm No, Father, Mobile" required>
                                </div>
                                <div class="col-md-12" style="margin-top: 10px;">
                                    <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-search"></i> Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-default">
            <div class="box-body">
                <div class="report-header">
                    <h3 style="margin:0;"><?php echo htmlspecialchars($sch_setting->name); ?></h3>
                    <div>Contact : <?php echo htmlspecialchars($sch_setting->phone); ?></div>
                    <div><?php echo htmlspecialchars($sch_setting->address); ?></div>
                    <div class="report-title-bar">Misc Item Paid - Not Paid</div>
                    <div style="display:flex; justify-content:space-between; border-bottom:1px solid #000; padding-bottom:4px; margin-top:6px;">
                        <span><strong><?php echo $selected_item_obj ? htmlspecialchars($selected_item_obj->name) : ''; ?></strong></span>
                        <span>From: <?php echo $from_date ? date('d/m/Y', strtotime($from_date)) : '-'; ?> &nbsp;&nbsp; To: <?php echo $to_date ? date('d/m/Y', strtotime($to_date)) : '-'; ?></span>
                        <span>Date : <?php echo date('d/m/Y'); ?></span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-condensed">
                        <thead>
                            <tr>
                                <th>SNo</th>
                                <th>Adm No</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>MobileNo</th>
                                <th class="text-right">Actual Cost</th>
                                <th class="text-right">Paid</th>
                                <th class="text-right">Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sno = 1;
                            $current_group = '';
                            foreach ($report_rows as $row) {
                                $group_label = $row->class . '-' . $row->section;
                                if ($group_label !== $current_group) {
                                    $current_group = $group_label;
                                    echo '<tr class="class-group-row"><td colspan="8">' . htmlspecialchars($current_group) . '</td></tr>';
                                }
                            ?>
                                <tr>
                                    <td><?php echo $sno++; ?></td>
                                    <td><?php echo htmlspecialchars($row->admission_no); ?></td>
                                    <td><?php echo htmlspecialchars(trim($row->firstname . ' ' . $row->middlename . ' ' . $row->lastname)); ?></td>
                                    <td><?php echo htmlspecialchars($row->father_name); ?></td>
                                    <td><?php echo htmlspecialchars($row->mobileno); ?></td>
                                    <td class="text-right"><?php echo number_format($row->actual_cost, 0); ?></td>
                                    <td class="text-right"><?php echo number_format($row->paid_amount, 0); ?></td>
                                    <td class="text-right"><?php echo number_format($row->due_amount, 0); ?></td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($report_rows)) { ?>
                                <tr><td colspan="8" class="text-center">No records found</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
$(document).ready(function () {
    var class_id = '<?php echo $class_id; ?>';
    var section_id = '<?php echo $section_id; ?>';
    if (class_id) {
        getSectionByClass(class_id, section_id);
    }
    $(document).on('change', '#class_id', function () {
        getSectionByClass($(this).val(), '');
    });
    function getSectionByClass(class_id, section_id) {
        if (!class_id) {
            $('#section_id').html('<option value="">All</option>');
            return;
        }
        $.ajax({
            type: "GET",
            url: "<?php echo base_url(); ?>sections/getByClass",
            data: {'class_id': class_id},
            dataType: "json",
            success: function (data) {
                var html = '<option value="">All</option>';
                $.each(data, function (i, obj) {
                    var sel = (section_id == obj.section_id) ? 'selected' : '';
                    html += '<option value="' + obj.section_id + '" ' + sel + '>' + obj.section + '</option>';
                });
                $('#section_id').html(html);
            }
        });
    }
    $(document).on('change', '#misc_item_id', function () {
        $('#keyword_misc_item_id').val($(this).val());
    });
});
</script>
