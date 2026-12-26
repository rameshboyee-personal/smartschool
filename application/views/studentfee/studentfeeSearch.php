<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$saved_class_id   = isset($saved_search_params['class_id']) ? $saved_search_params['class_id'] : set_value('class_id');
$saved_section_id = isset($saved_search_params['section_id']) ? $saved_search_params['section_id'] : set_value('section_id', 0);
$saved_search_txt = isset($saved_search_params['search_text']) ? $saved_search_params['search_text'] : set_value('search_text');
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form  action="<?php echo site_url('studentfee/search') ?>" method="post" class="class_search_form">
                                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('class'); ?></label><small class="req">  *</small>
                                                <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                        foreach ($classlist as $class) {
                                                            ?>
                                                            <option value="<?php echo $class['id'] ?>" <?php if ($saved_class_id == $class['id']) {
                                                                echo "selected=selected";
                                                            }
                                                            ?>><?php echo $class['class'] ?></option>
                                                            <?php
                                                        }
                                                    ?>
                                                                                    </select>
                                                 <span class="text-danger" id="error_class_id"></span>
                                            </div>

                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('section'); ?></label>
                                                <select  id="section_id" name="section_id" class="form-control" >
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">

                                              

                                             <button type="submit" class="btn btn-primary btn-sm pull-right" name="class_search" data-loading-text="Please wait.." value="class_search"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>

                                            </div>
                                        </div>
                                    
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="row">
                                   
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('search_by_keyword'); ?></label>
            <input type="text" name="search_text" id="search_text" class="form-control" value="<?php echo htmlspecialchars($saved_search_txt); ?>" placeholder="<?php echo $this->lang->line('search_by_student_name'); ?>">
                                                 <span class="text-danger" id="error_search_text"></span>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                               <button type="submit" class="btn btn-primary btn-sm pull-right" name="keyword_search" data-loading-text="Please wait.." value="keyword_search"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                            </div>
                                        </div>
                                  
                                </div>
                            </div>
                        </div>
                    </form>
                    </div>


                        <div class="">
                            <div class="box-header ptbnull"></div>
                            <div class="box-header ptbnull">
                                <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('list'); ?>
                                    <?php echo form_error('student'); ?></h3>
                                <div class="box-tools pull-right"></div>
                            </div>
                            <div class="box-body">
                                <div class="table-responsive">
                                    
                              
                                <table class="table table-striped table-bordered table-hover student-list" data-export-title="<?php echo $this->lang->line('student')." ".$this->lang->line('list'); ?>">
                                    <thead>

                                        <tr>
                                            <th><?php echo $this->lang->line('class'); ?></th>
                                            <th><?php echo $this->lang->line('section'); ?></th>

                                            <th><?php echo $this->lang->line('admission_no'); ?></th>

                                            <th><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('name'); ?></th>
                                            <?php if ($sch_setting->father_name) {?>
                                                <th><?php echo $this->lang->line('father_name'); ?></th>
                                            <?php }?>
                                            <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                            <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                            <th class="text-right noExport"><?php echo $this->lang->line('action'); ?></th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                                  </div>
                            </div><!--./box-body-->
                        </div>
                    </div>

            </div>

        </div>

    </section>
</div>

<script type="text/javascript">
    var saved_params = <?php echo !empty($saved_search_params) ? json_encode($saved_search_params) : 'null'; ?>;

    function getSectionByClass(class_id, section_id) {
        if (class_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                beforeSend: function () {
                    $('#section_id').addClass('dropdownloading');
                },
                success: function (data) {
                    $.each(data, function (i, obj) {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                },
                complete: function () {
                    $('#section_id').removeClass('dropdownloading');
                }
            });
        }
    }

    function initStudentFeeDatatable(params) {
        if ($.fn.DataTable.isDataTable('.student-list')) {
            $('.student-list').DataTable().destroy();
        }
        initDatatable('student-list', 'studentfee/ajaxSearch', params, [], 50, [
            {
                targets: [0,1,2,3,4,5,6,7], 
                className: 'dt-body-left dt-head-left'
            },
            {
                targets: [-1],
                orderable: false,
                className: 'dt-body-right dt-head-right'
            }
        ]);

        var dtSearchTerm = sessionStorage.getItem('studentfee_dt_search_term');
        if (dtSearchTerm) {
            $('.student-list').one('init.dt', function() {
                var api = $(this).DataTable();
                api.search(dtSearchTerm).draw();
            });
        }

        $('.student-list').on('search.dt', function() {
            var api = $(this).DataTable();
            var searchVal = api.search();
            if (searchVal) {
                sessionStorage.setItem('studentfee_dt_search_term', searchVal);
            } else {
                sessionStorage.removeItem('studentfee_dt_search_term');
            }
        });
    }

    $(document).ready(function () {
        var activeParams = null;
        var storedParamsStr = sessionStorage.getItem('studentfee_search_params');

        if (storedParamsStr) {
            try {
                activeParams = JSON.parse(storedParamsStr);
            } catch(e) {}
        } else if (saved_params) {
            activeParams = saved_params;
        }

        if (activeParams) {
            var srchType = activeParams.search_type;
            if (srchType === 'class_search') {
                if (activeParams.class_id) {
                    $('#class_id').val(activeParams.class_id);
                    getSectionByClass(activeParams.class_id, activeParams.section_id);
                }
            } else if (srchType === 'keyword_search') {
                if (activeParams.search_text) {
                    $('#search_text').val(activeParams.search_text);
                }
            }

            initStudentFeeDatatable(activeParams);
        } else {
            var initialClassId = $('#class_id').val();
            var initialSectionId = '<?php echo $saved_section_id; ?>';
            if (initialClassId) {
                getSectionByClass(initialClassId, initialSectionId);
            }
            emptyDatatable('student-list', 'fees_data');
        }

        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            getSectionByClass(class_id, 0);
        });

        $("form.class_search_form button[type=submit]").click(function() {
            $("button[type=submit]", $(this).parents("form")).removeAttr("clicked");
            $(this).attr("clicked", "true");
        });

        $(document).on('submit', '.class_search_form', function(e) {
            e.preventDefault();
            var $this = $("button[type=submit][clicked=true]");
            var form = $(this);
            var url = form.attr('action');
            var form_data = form.serializeArray();
            form_data.push({name: 'search_type', value: $this.attr('value')});
            $.ajax({
                url: url,
                type: "POST",
                dataType: 'JSON',
                data: form_data,
                beforeSend: function () {
                    $('[id^=error]').html("");
                    $this.button('loading');
                    resetFields($this.attr('name'));
                },
                success: function(response) {
                    if (!response.status) {
                        $.each(response.error, function(key, value) {
                            $('#error_' + key).html(value);
                        });
                    } else {
                        sessionStorage.setItem('studentfee_search_params', JSON.stringify(response.params));
                        sessionStorage.removeItem('studentfee_dt_search_term');
                        initStudentFeeDatatable(response.params);
                    }
                },
                error: function() {
                    $this.button('reset');
                },
                complete: function() {
                    $this.button('reset');
                }
            });
        });
    });

    function resetFields(search_type) {
        if (search_type == "keyword_search") {
            $('#class_id').prop('selectedIndex', 0);
            $('#section_id').find('option').not(':first').remove();
        } else if (search_type == "class_search") {
            $('#search_text').val("");
        }
    }
</script>
