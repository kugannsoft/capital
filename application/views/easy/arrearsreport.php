<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
        <style>
        #saletable thead {
            position: sticky;
            top: 0;
            background-color: #a3e4d7;
            z-index: 1;  
        }

        .table-responsive {
            max-height: 800px;  /* Adjust the height as needed */
            overflow-y: auto;
        }

    </style>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default">
                    <div class="box-body">
                        <div class="row">
                            <form id="filterform">
                                <div class="col-md-4">
                                    <div class="input-daterange input-group" id="datepicker">
                                        <input type="text" class="form-control" name="startdate" value="<?php echo date("Y-m-d") ?>"/>
                                        <span class="input-group-addon">to</span>
                                        <input type="text" class="form-control" name="enddate"  id="enddate" value="<?php echo date("Y-m-d") ?>"/>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <button type="submit" class="btn btn-flat btn-success">Show</button>
                                </div>
                            </form>
                            <div class="col-md-1">
                                <button onclick="printdiv()" class="btn btn-flat btn-default">Print</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" id="printReport">
            <div class="col-md-12">
                <div class="box box-default">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table id="saletable" class="table table-bordered">
                            <thead>
                            <tr>
                                <td>Month</td>
                                <td>No of Account</td>
                                <td>Arrears Amount</td>
                                <td>Paid Amount</td>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>




       
        <!--print view modal-->
        <div id="salesbydateprint" class="modal fade bs-add-category-modal-lg" tabindex="-1" role="dialog" aria-hidden="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- load data -->
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    $('.input-daterange').datepicker({
        autoclose: true,
        format: 'yyyy-mm-dd'
    });


    $('#filterform').submit(function (e) {
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: "loadmonthlywiseArrears",
        data: $(this).serialize(),
        success: function (data) {
            if (typeof data === 'string') {
                try {
                    data = JSON.parse(data);
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                    return;
                }
            }

            if (Array.isArray(data)) {
                let tbody = $('#saletable tbody');
                tbody.empty(); 

                data.forEach(row => {
                    tbody.append(`
                        <tr>
                            <td>${row.month}</td>
                            <td>${row.no_of_accounts}</td>
                            <td>${row.arrears_amount}</td>
                            <td>${row.paid_amount}</td>
                        </tr>
                    `);
                });
            } else {
                console.error('Received data is not an array:', data);
            }
        },
    });
});

</script>

