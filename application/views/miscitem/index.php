<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-book"></i> Misc Items (Books &amp; Uniform)</h1>
    </section>

    <section class="content">
        <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>

        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add Misc Item</h3>
                    </div>
                    <form action="<?php echo site_url('miscitem/add_item'); ?>" method="post">
                        <div class="box-body">
                            <div class="form-group">
                                <label>Item Name <small class="req">*</small></label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Books, Uniform" required>
                            </div>
                            <div class="form-group">
                                <label>Default Cost (<?php echo $this->customlib->getSchoolCurrencyFormat(); ?>)</label>
                                <input type="number" step="0.01" min="0" name="default_cost" class="form-control" value="0.00">
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Add Item</button>
                        </div>
                    </form>
                </div>

                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Items List</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th class="text-right">Default Cost</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item->name); ?></td>
                                        <td class="text-right"><?php echo number_format($item->default_cost, 2); ?></td>
                                        <td class="text-right">
                                            <a href="<?php echo site_url('miscitem/delete_item/' . $item->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete this item and its student records?');"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Assign / Update Student Misc Items</h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo site_url('miscitem/paid_report'); ?>" class="btn btn-xs btn-info"><i class="fa fa-file-text-o"></i> Paid - Not Paid Report</a>
                            <a href="<?php echo site_url('miscitem/count_report'); ?>" class="btn btn-xs btn-success"><i class="fa fa-bar-chart"></i> Student Count Report</a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-8">
                                <form id="miscSearchForm" action="<?php echo site_url('miscitem/index'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Item <small class="req">*</small></label>
                                                <select name="misc_item_id" id="misc_item_id" class="form-control" required>
                                                    <option value="">Select</option>
                                                    <?php foreach ($items as $item) { ?>
                                                        <option value="<?php echo $item->id; ?>" data-cost="<?php echo $item->default_cost; ?>" <?php echo ($selected_item == $item->id) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($item->name); ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Class <small class="req">*</small></label>
                                                <select id="class_id" name="class_id" class="form-control" required>
                                                    <option value="">Select</option>
                                                    <?php foreach ($classlist as $class) { ?>
                                                        <option value="<?php echo $class['id']; ?>" <?php echo ($class_id == $class['id']) ? 'selected' : ''; ?>><?php echo $class['class']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Section <small class="req">*</small></label>
                                                <select id="section_id" name="section_id" class="form-control" required>
                                                    <option value="">Select</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary btn-sm pull-right"><i class="fa fa-search"></i> Search</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-4">
                                <form id="miscKeywordForm" action="<?php echo site_url('miscitem/index'); ?>" method="post">
                                    <input type="hidden" name="misc_item_id" id="keyword_misc_item_id" value="<?php echo htmlspecialchars((string) $selected_item); ?>">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Search By Keyword</label>
                                                <input type="text" id="keyword" name="keyword" class="form-control" value="<?php echo htmlspecialchars(isset($keyword) ? $keyword : ''); ?>" placeholder="Search By Student Name, Adm No, Father Name, Mobile" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary btn-sm pull-right"><i class="fa fa-search"></i> Search</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($students)) { ?>
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title">Students — <?php echo htmlspecialchars($selected_item_obj->name); ?></h3>
                        </div>
                        <form action="<?php echo site_url('miscitem/index'); ?>" method="post">
                            <input type="hidden" name="misc_item_id" value="<?php echo $selected_item; ?>">
                            <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                            <input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
                            <input type="hidden" name="keyword" value="<?php echo htmlspecialchars(isset($keyword) ? $keyword : ''); ?>">
                            <input type="hidden" name="save_students" value="1">

                            <div class="box-body table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Adm No</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            <th class="text-center">Taken</th>
                                            <th>Actual Cost</th>
                                            <th>Paid</th>
                                            <th>Due</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $stu) {
                                            $due = (float) $stu->actual_cost - (float) $stu->paid_amount;
                                        ?>
                                            <tr>
                                                <td>
                                                    <?php echo htmlspecialchars($stu->admission_no); ?>
                                                    <input type="hidden" name="student_session_id[]" value="<?php echo $stu->student_session_id; ?>">
                                                </td>
                                                <td><?php echo htmlspecialchars(trim($stu->firstname . ' ' . $stu->middlename . ' ' . $stu->lastname)); ?></td>
                                                <td><?php echo htmlspecialchars($stu->class . ' (' . $stu->section . ')'); ?></td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="taken-chk" name="is_taken[]" value="<?php echo $stu->student_session_id; ?>" <?php echo ($stu->is_taken == 1) ? 'checked' : ''; ?>>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" class="form-control input-sm cost-input" name="actual_cost[<?php echo $stu->student_session_id; ?>]" value="<?php echo number_format($stu->actual_cost, 2, '.', ''); ?>" style="width:95px;">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" class="form-control input-sm paid-input" name="paid_amount[<?php echo $stu->student_session_id; ?>]" value="<?php echo number_format($stu->paid_amount, 2, '.', ''); ?>" style="width:95px;">
                                                </td>
                                                <td class="due-cell text-right" style="vertical-align:middle;font-weight:bold;"><?php echo number_format($due, 2); ?></td>
                                                <td>
                                                    <input type="date" class="form-control input-sm" name="taken_date[<?php echo $stu->student_session_id; ?>]" value="<?php echo $stu->taken_date ? $stu->taken_date : date('Y-m-d'); ?>">
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="box-footer">
                                <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save All</button>
                            </div>
                        </form>
                    </div>
                <?php } ?>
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
            $('#section_id').html('<option value="">Select</option>');
            return;
        }
        $.ajax({
            type: "GET",
            url: "<?php echo base_url(); ?>sections/getByClass",
            data: {'class_id': class_id},
            dataType: "json",
            success: function (data) {
                var html = '<option value="">Select</option>';
                $.each(data, function (i, obj) {
                    var sel = (section_id == obj.section_id) ? 'selected' : '';
                    html += '<option value="' + obj.section_id + '" ' + sel + '>' + obj.section + '</option>';
                });
                $('#section_id').html(html);
            }
        });
    }

    $(document).on('change', '.taken-chk', function () {
        var $tr = $(this).closest('tr');
        var defaultCost = parseFloat($('#misc_item_id option:selected').data('cost')) || 0;
        if ($(this).is(':checked')) {
            var currentCost = parseFloat($tr.find('.cost-input').val()) || 0;
            if (currentCost === 0 && defaultCost > 0) {
                $tr.find('.cost-input').val(defaultCost.toFixed(2));
            }
        }
        recalcRow($tr);
    });

    $(document).on('input', '.cost-input, .paid-input', function () {
        recalcRow($(this).closest('tr'));
    });

    function recalcRow($tr) {
        var cost = parseFloat($tr.find('.cost-input').val()) || 0;
        var paid = parseFloat($tr.find('.paid-input').val()) || 0;
        $tr.find('.due-cell').text((cost - paid).toFixed(2));
    }

    $('#miscKeywordForm').on('submit', function (e) {
        var itemId  = $('#misc_item_id').val();
        var keyword = $.trim($('#keyword').val());
        if (keyword === '') {
            e.preventDefault();
            alert('Please enter a Search By Keyword.');
            $('#keyword').focus();
            return;
        }
        $('#keyword_misc_item_id').val(itemId);
    });
});
</script>
