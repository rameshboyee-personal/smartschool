<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    /*REQUIRED*/
    .carousel-row {
        margin-bottom: 10px;
    }
    .slide-row {
        padding: 0;
        background-color: #ffffff;
        min-height: 150px;
        border: 1px solid #e7e7e7;
        overflow: hidden;
        height: auto;
        position: relative;
    }
    .slide-carousel {
        width: 20%;
        float: left;
        display: inline-block;
    }
    .slide-carousel .carousel-indicators {
        margin-bottom: 0;
        bottom: 0;
        background: rgba(0, 0, 0, .5);
    }
    .slide-carousel .carousel-indicators li {
        border-radius: 0;
        width: 20px;
        height: 6px;
    }
    .slide-carousel .carousel-indicators .active {
        margin: 1px;
    }
    .slide-content {
        position: absolute;
        top: 0;
        left: 20%;
        display: block;
        float: left;
        width: 80%;
        max-height: 76%;
        padding: 1.5% 2% 2% 2%;
        overflow-y: auto;
    }
    .slide-content h4 {
        margin-bottom: 3px;
        margin-top: 0;
    }
    .slide-footer {
        position: absolute;
        bottom: 0;
        left: 20%;
        width: 78%;
        height: 20%;
        margin: 1%;
    }
    /* Scrollbars */
    .slide-content::-webkit-scrollbar {
        width: 5px;
    }
    .slide-content::-webkit-scrollbar-thumb:vertical {
        margin: 5px;
        background-color: #999;
        -webkit-border-radius: 5px;
    }
    .slide-content::-webkit-scrollbar-button:start:decrement,
    .slide-content::-webkit-scrollbar-button:end:increment {
        height: 5px;
        display: block;
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">

    <section class="content-header">
        <h1>
            <i class="fa fa-bus"></i> <?php //echo $this->lang->line('transport'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <?php $this->load->view('financereports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>

                    <form role="form" action="<?php echo site_url('financereports/searchtransportvalidation') ?>" method="post" class="" id="reportform">
                        <div class="box-body row" >

                            <?php echo $this->customlib->getCSRF(); ?>

                            <div class="col-sm-3 col-md-3">
                                <div class="form-group">
                                    <label for="vehicle_no"><?php echo $this->lang->line('vehicle'); ?></label>
                                    <select class="form-control" id="vehicle_no" name="vehicle_no">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php if (!empty($vehicles)) { ?>
                                        <?php foreach ($vehicles as $vehicle) { ?>
                                            <option value="<?php echo htmlspecialchars($vehicle['id']); ?>">
                                                <?php echo htmlspecialchars($vehicle['vehicle_no']); ?>
                                            </option>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <option value=""><?php echo $this->lang->line('no_data_available'); ?></option>
                                    <?php } ?>
                                </select>
                                </div>


                            </div>
                            <div class="col-sm-3 col-md-3">
                                <div class="form-group">
                                    
                                <label for="route_list">Select Route</label>
                                <select class="form-control" id="route_list" name="route_list">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>

                                    <?php if (!empty($routes)) { ?>
                                        <?php foreach ($routes as $route) { ?>
                                            <option value="<?php echo htmlspecialchars($route['id']); ?>">
                                                <?php echo htmlspecialchars($route['route_title']); ?>
                                            </option>
                                        <?php } ?>
                                    <?php } 
                                    
                                    ?>
                                </select>
                                


                                </div>
                            </div>
                            <div class="col-sm-3 col-md-3">
                                <div class="form-group">
                                    <label for="pickup_point"><?php echo $this->lang->line('pickup_point'); ?></label>
                                    <select class="form-control" id="pickup_point" name="pickup_point">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php foreach ($pickup_points as $point) { ?>
                                            <option value="<?php echo $point['id']; ?>"><?php echo $point['point_name']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                        </div>
                    </form>


                    <div class="">
                        <div class="box-header ptbnull"></div>
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-money"></i> Balance Report</h3>
                        </div>
                        <div class="box-body table-responsive">
                            <div class="download_label"><?php echo $this->lang->line('balance_report').' '.
                                                $this->customlib->get_postmessage();
                                                ?></div>
                            
                                <table class="table table-striped table-bordered table-hover expense-list" data-export-title="<?php echo $this->lang->line('balance_report').' '.
                                                $this->customlib->get_postmessage();   ?>">
                                
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('vehicle'); ?></th>
                                        <th>Route Title</th>
                                        <th>PickUp Point</th>
                                        <th><?php echo $this->lang->line('student_name'); ?></th>
                                        <th><?php echo $this->lang->line('father_name'); ?></th>
                                        <th><?php echo $this->lang->line('father_phone'); ?></th>
                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                        <!-- <th><?php echo $this->lang->line('amount'); ?></th> -->
                                        <th>Actual Transport Amount</th>
                                        <!-- <th><?php echo $this->lang->line('actual_amount'); ?></th> -->
                                        <th>Transport Amount Paid</th>
                                        <!-- <th><?php echo $this->lang->line('balance_amount'); ?></th> -->
                                        <th>Transport Balance Amount</th>
                                        <th>Tution Amount</th>
                                        <th>Tution Paid Amount</th>
                                        <th>Tution Balance Amount</th>
                                        <th>Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>   
</div>  
</section>
</div>


<script>
<?php
if ($search_type == 'period') {
    ?>

        $(document).ready(function () {
            showdate('period');
        });

    <?php
}
?>

</script>


<script>
$(document).ready(function() {
     emptyDatatable('expense-list','data');
});
</script>  
<script>
$(document).ready(function() {
    initDatatable('expense-list','financereports/getvehicleduefee');

});
</script>

<script type="text/javascript">
$(document).ready(function() {
    // Fetch route options based on vehicle selection
    $('#vehicle_no').change(function() {
        var vehicle_id = $(this).val(); // Get selected vehicle ID

        if (vehicle_id) {
            $.ajax({
                url: '<?php echo base_url("financereports/getvehicleduefee"); ?>', // Controller URL
                type: 'POST',
                data: { vehicle_id: vehicle_id }, // Send selected vehicle ID to controller
                dataType: 'json',
                beforeSend: function() {
                    $('#route_list').html('<option>Loading...</option>'); // Show loading message
                },
                success: function(response) {
                    $('#route_list').empty(); // Clear existing routes
                    $('#route_list').append('<option value=""><?php echo $this->lang->line("select"); ?></option>');
                    //console.log(response.routes.data)
                    // Populate route dropdown with returned routes
                    if (response.routes.data.length > 0) {
                        $.each(response.routes.data, function(index, route) {
                            $('#route_list').append('<option value="' + route.id + '">' + route.route_title + '</option>');
                        });
                    } else {
                        $('#route_list').append('<option value=""><?php echo "No data"; ?></option>');
                    }
                },
                error: function() {
                    alert('Failed to fetch routes. Please try again.');
                }
            });
        } else {
            $('#route_list').html('<option value=""><?php echo $this->lang->line("select"); ?></option>'); // Reset route dropdown if no vehicle selected
        }
    });
});
</script>

<script type="text/javascript">
$(document).ready(function() {
    // Fetch route options based on vehicle selection
    $('#vehicle_no').change(function() {
        var vehicle_id = $(this).val(); // Get selected vehicle ID

        if (vehicle_id) {
            $.ajax({
                url: '<?php echo base_url("financereports/getvehicleduefee"); ?>', // Controller URL
                type: 'POST',
                data: { vehicle_id: vehicle_id }, // Send selected vehicle ID to controller
                dataType: 'json',
                beforeSend: function() {
                    $('#pickup_point').html('<option>Loading...</option>'); // Show loading message
                },
                success: function(response) {
                    $('#pickup_point').empty(); // Clear existing routes
                    $('#pickup_point').append('<option value=""><?php echo $this->lang->line("select"); ?></option>');
                    console.log(response.pickup_points.data.length)
                    // Populate route dropdown with returned routes
                    if (response.pickup_points.data.length > 0) {
                        $.each(response.pickup_points.data, function(index, pickup_point) {
                            $('#pickup_point').append('<option value="' + pickup_point.route_id + '">' + pickup_point.pickup_point_name + '</option>');
                        });
                    } else {
                        $('#pickup_point').append('<option value=""><?php echo "No data"; ?></option>');
                    }
                },
                error: function() {
                    alert('Failed to fetch routes. Please try again.');
                }
            });
        } else {
            $('#pickup_point').html('<option value=""><?php echo $this->lang->line("select"); ?></option>'); // Reset route dropdown if no vehicle selected
        }
    });
});
</script>

<!-- <script type="text/javascript">
$(document).ready(function(){ 
    $(document).on('submit','#reportform',function(e){
        e.preventDefault(); // Avoid to execute the actual submit of the form.
        
        var $this = $(this).find("button[type=submit]:focus");  
        var form = $(this);
        var url = form.attr('action'); // Get the form's action URL
        
        // Get the selected values from the form's dropdowns
        
        var vehicle_id = $('#vehicle_no').val();
        var route_id = $('#route_list').val();
        var pickup_point_id = $('#pickup_point').val();
        
        // Prepare the data to be sent in the form
        var form_data = form.serializeArray();
        form_data.push({ name: 'vehicle_no', value: vehicle_id });
        form_data.push({ name: 'route_list', value: route_id });
        form_data.push({ name: 'pickup_point', value: pickup_point_id });

        $.ajax({
            url: url, // Controller URL
            type: "POST",
            dataType: 'JSON',
            data: form_data, // Send serialized form data along with the selected dropdown values
            beforeSend: function () {
                $('[id^=error]').html(""); // Clear previous errors
                $this.button('loading'); // Show loading state for the submit button
            },
            success: function(response) { // Your success handler
                if (!response.status) {
                    // If validation errors occur, display them
                    $.each(response.error, function(key, value) {
                        $('#error_' + key).html(value);
                    });
                } else {
                    // If the request is successful, initialize the datatable
                    initDatatable('expense-list', 'financereports/getvehicleduefee', response.params);
                }
            },
            error: function() { // Your error handler
                $this.button('reset'); // Reset button loading state on error
            },
            complete: function() {
                $this.button('reset'); // Reset button after the request completes
            }
        });
    });
});
</script> -->

<script type="text/javascript">
$(document).ready(function() { 
    $(document).on('submit', '#reportform', function(e) {
        e.preventDefault(); // Avoid to execute the actual submit of the form.
        
        var $this = $(this).find("button[type=submit]:focus");  
        var form = $(this);
        var url = form.attr('action'); // Get the form's action URL
        
        // Get the selected values from the form's dropdowns
        var vehicle_id = $('#vehicle_no').val();  // Value of vehicle_no dropdown
        var route_id = $('#route_list').val();  // Value of route_list dropdown
        var pickup_point_id = $('#pickup_point').val();  // Value of pickup_point dropdown
        
        // Prepare the data to be sent in the form
        var form_data = form.serializeArray();  // Serialize the form's elements
        
        // Update the data to use vehicle_id instead of vehicle_no
        form_data.push({ name: 'vehicle_id', value: vehicle_id });  // Rename to vehicle_id
        form_data.push({ name: 'route_id', value: route_id });  // Rename to route_id
        form_data.push({ name: 'pickup_point_id', value: pickup_point_id });  // Rename to pickup_point_id

        $.ajax({
            url: url, // Controller URL
            type: "POST",
            dataType: 'JSON',
            data: form_data, // Send serialized form data along with the selected dropdown values
            beforeSend: function () {
                $('[id^=error]').html(""); // Clear previous errors
                $this.button('loading'); // Show loading state for the submit button
            },
            success: function(response) { // Your success handler
                if (!response.status) {
                    // If validation errors occur, display them
                    $.each(response.error, function(key, value) {
                        $('#error_' + key).html(value);
                    });
                } else {
                    // If the request is successful, initialize the datatable
                    initDatatable('expense-list', 'financereports/getvehicleduefee', response.params);
                }
            },
            error: function() { // Your error handler
                $this.button('reset'); // Reset button loading state on error
            },
            complete: function() {
                $this.button('reset'); // Reset button after the request completes
            }
        });
    });
});
</script>


<!-- <script type="text/javascript">
$(document).ready(function(){ 
$(document).on('submit','#reportform',function(e){
    e.preventDefault(); // avoid to execute the actual submit of the form.
    
    var $this = $(this).find("button[type=submit]:focus");  
    var form = $(this);
    var url = form.attr('action');
    var form_data = form.serializeArray();
    $.ajax({
           url: url,
           type: "POST",
           dataType:'JSON',
           data: form_data, // serializes the form's elements.
            //data:  data: { vehicle_id: vehicle_id , route_id: route_id,pickup_point_id: pickup_point_id }, 
              beforeSend: function () {
                $('[id^=error]').html("");
                $this.button('loading');
                
               },
              success: function(response) { // your success handler
                //console.log(response)
                if(!response.status){
                    $.each(response.error, function(key, value) {
                    $('#error_' + key).html(value);
                    });
                }else{
                 
                   initDatatable('expense-list','financereports/getvehicleduefee',response.params);
                }
              },
             error: function() { // your error handler
                 $this.button('reset');
             },
             complete: function() {
             $this.button('reset');
             }
         });

});

    });
    
</script> -->