<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default">
                    <div class="box-body">
                        <div class="row">
                            <form id="filterform">
                                <div class="col-lg-4">
                                <div class="input-daterange input-group" id="datepicker">
                                        <input type="text" class="form-control" name="startdate" value="<?php echo date("Y-m-d") ?>"/>
                                        <span class="input-group-addon">to</span>
                                        <input type="text" class="form-control" name="enddate"  id="enddate" value="<?php echo date("Y-m-d") ?>"/>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <select class="form-control" name="loan_type" id="loan_type">
                                        <option value="">--select Type--</option>
                                        <option value="1">Loan</option>
                                        <option value="2">Inventory</option>
                                
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <select class="form-control" name="route" id="route" multiple="multiple">
                                        <option value="">--Select the location--</option>
                                        <?php foreach ($locations AS $loc) { ?>
                                            <option value="<?php echo $loc->id ?>"><?php echo $loc->name ?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="hidden" name="route_ar" id="route_ar">
                                </div>
                                <div class="col-md-2">
                                    <select class="form-control" name="salesperson" id="salesperson">
                                        <option value="">--Select  Salesperson--</option>
                                        <?php foreach ($salesperson AS $loc) { ?>
                                            <option value="<?php echo $loc->RepID ?>"><?php echo $loc->RepName ?></option>
                                        <?php } ?>
                                    </select>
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
                    <div class="box-body table-responsive">
                        <table id="saletable" class="table table-bordered">
                            <thead>
                            <tr style="background-color: #1fbfb8">
                                <td>Date</td>
                                <td>Collection Income Profit</td>
                                <td>Expences</td>
                                <td>Net Profit</td>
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

    $("#route").select2({
        placeholder: "Select a Route"
    });
    var loc =[];
    $("#route").change(function(){
        loc.length=0;

        $("#route :selected").each(function(){
            loc.push($(this).val());
        });
        $("#route_ar").val(JSON.stringify(loc));
    });


    $('#filterform').submit(function (e) {
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: "getTotalIncomeAndSummury",
        data: $(this).serialize(),
        success: function (data) {
            if (typeof data === 'string') {
                try {
                    data = JSON.parse(data);
                    console.log(data);
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                    return;
                }
            }

            let totalPaidAmount = 0;
            let totalCashOutAmount = 0;
            let totalProfit = 0;

            if (data.invHead && Array.isArray(data.invHead) && data.invHead.length > 0) {
                $('#saletable tbody').empty(); 
                $.each(data.invHead, function(index, item) {
                    let paidAmount = parseFloat(item.totalProfit);
                    let totalCashOut = parseFloat(item.TotalCashOutAmount);
                    let profit = paidAmount - totalCashOut; 

                    totalPaidAmount += paidAmount;
                    totalCashOutAmount += totalCashOut;
                    totalProfit += profit;

                    var row = `
                        <tr>
                            <td>${item.Paydate}</td>
                            <td>${paidAmount.toFixed(2)}</td>
                            <td>${totalCashOut.toFixed(2)}</td>
                            <td>${profit.toFixed(2)}</td>
                        </tr>
                    `;
                    $('#saletable tbody').append(row);
                });

                var totalsRow = `
                    <tr style="font-weight: bold;">
                        <td>Total</td>
                        <td>${totalPaidAmount.toFixed(2)}</td>
                        <td>${totalCashOutAmount.toFixed(2)}</td>
                        <td>${totalProfit.toFixed(2)}</td>
                    </tr>
                `;
                $('#saletable tbody').append(totalsRow);
            } else {
                var row = `<tr><td colspan="4">No data available</td></tr>`;
                $('#saletable tbody').append(row);
            }
        }
    });
});



    function loadprint() {
        $('.modal-content').load('<?php echo base_url() ?>admin/report/', function (result) {
            $('#salesbydateprint').modal({show: true});
        });
    }
    function printdiv() {
        var datebalance = $("#enddate").val();
        $("#printReport").print({
            prepend:"<h3 style='text-align:center'>Total Income Expenses and Profit Summary "+datebalance+"</h3><hr/>",
            title:'Total Income Expenses and Profit Summary '+datebalance
        });
    }

    </script>