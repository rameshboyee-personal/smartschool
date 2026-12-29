<style>
@media print {
    .no-print { display: none !important; }
    .content-wrapper { margin-left: 0 !important; padding: 0 !important; }
    .box { border: none !important; box-shadow: none !important; }
}
.report-header { text-align: center; margin-bottom: 10px; }
.report-title-bar { background: #cccccc; padding: 4px 12px; font-weight: bold; display: inline-block; margin: 6px 0; }
</style>

<div class="content-wrapper">
    <section class="content-header no-print">
        <h1><i class="fa fa-bar-chart"></i> Misc Item (Student Count)</h1>
    </section>

    <section class="content">
        <div class="box box-primary no-print">
            <div class="box-header with-border">
                <h3 class="box-title">Filter Report</h3>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <form action="<?php echo site_url('miscitem/count_report'); ?>" method="post">
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Item</label>
                                    <select name="misc_item_id" id="misc_item_id" class="form-control" required>
                                        <?php foreach ($items as $item) { ?>
                                            <option value="<?php echo $item->id; ?>" <?php echo ($selected_item == $item->id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($item->name); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-12" style="margin-top: 10px;">
                                    <button type="button" class="btn btn-default" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
                                    <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-search"></i> Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form id="countKeywordForm" action="<?php echo site_url('miscitem/count_report'); ?>" method="post">
                            <input type="hidden" name="misc_item_id" id="keyword_misc_item_id" value="<?php echo htmlspecialchars((string) $selected_item); ?>">
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Search By Keyword</label>
                                    <input type="text" name="keyword" id="keyword" class="form-control" value="<?php echo htmlspecialchars(isset($keyword) ? $keyword : ''); ?>" placeholder="Search By Class, Student Name, Adm No, Father, Mobile" required>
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
                    <div class="report-title-bar">Misc Item (Student Count)</div>
                    <div style="display:flex; justify-content:space-between; border-bottom:1px solid #000; padding-bottom:4px; margin-top:6px;">
                        <span></span>
                        <span><strong><?php echo $selected_item_obj ? htmlspecialchars($selected_item_obj->name) : ''; ?></strong></span>
                        <span>Date : <?php echo date('d/m/Y'); ?></span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-condensed">
                        <thead>
                            <tr>
                                <th>Class Name</th>
                                <th class="text-right">Total Students</th>
                                <th class="text-right">Taken</th>
                                <th class="text-right">Not Taken</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sum_total = 0;
                            $sum_taken = 0;
                            $sum_not_taken = 0;
                            foreach ($report_rows as $row) {
                                $sum_total += (int) $row->total_students;
                                $sum_taken += (int) $row->taken_count;
                                $sum_not_taken += (int) $row->not_taken_count;
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row->class . '-' . $row->section); ?></td>
                                    <td class="text-right"><?php echo (int) $row->total_students; ?></td>
                                    <td class="text-right"><?php echo ((int) $row->taken_count > 0) ? (int) $row->taken_count : ''; ?></td>
                                    <td class="text-right"><?php echo (int) $row->not_taken_count; ?></td>
                                </tr>
                            <?php } ?>
                            <?php if (!empty($report_rows)) { ?>
                                <tr style="font-weight:bold; background:#f5f5f5;">
                                    <td>Total</td>
                                    <td class="text-right"><?php echo $sum_total; ?></td>
                                    <td class="text-right"><?php echo $sum_taken; ?></td>
                                    <td class="text-right"><?php echo $sum_not_taken; ?></td>
                                </tr>
                            <?php } else { ?>
                                <tr><td colspan="4" class="text-center">No records found</td></tr>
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
    $(document).on('change', '#misc_item_id', function () {
        $('#keyword_misc_item_id').val($(this).val());
    });
});
</script>
