<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>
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
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default">
                    <div class="box-body">
                        <div class="row">
                            <form id="filterform">
                                <!-- <div class="input-daterange input-group" id="datepicker">
                                    <input type="hidden" class="form-control" name="startdate" id="startdate" >

                                    <input type="hidden" class="form-control" name="enddate" id="enddate" >
                                </div>
                                <div class="col-lg-2">
                                    <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                        <i class="fa fa-calendar"></i>&nbsp;
                                        <span></span>
                                        <i class="fa fa-caret-down"></i>
                                    </div>
                                </div> -->
                               

                                <div class="col-md-2">
                                    <select class="form-control" name="inv_loan" id="inv_loan">
                                       
                                        <option value="1">--Inventry Loan--</option>
                                        <option value="2">--Normal loans--</option>
                                        <option value="3">--All loans--</option>
                                    </select> 
                                </div>

                                <div class="col-md-2">
                                    <select class="form-control" name="du_type" id="du_type">
                                        <option value="0">--ALL--</option>
                                        <option value="1">--Monthly--</option>
                                        <option value="2">--Weekly--</option>
                                        <option value="3">--Daily--</option>
                                    </select> 
                                </div>

                                <!-- <div class="col-md-2">
                                    <select class="form-control" name="route" id="route">
                                        <option value="">--Select Route--</option>
                                        <?php foreach ($locations AS $loc) { ?>
                                            <option value="<?php echo $loc->id ?>"><?php echo $loc->name ?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="hidden" name="route_ar" id="route_ar">
                                </div> -->
                                <!-- <div class="col-md-2">
                                    <select class="form-control" name="salesperson" id="salesperson">
                                        <option value="">--Select Salesperson--</option>
                                        <?php foreach ($salesperson AS $loc) { ?>
                                            <option value="<?php echo $loc->RepID ?>"><?php echo $loc->RepName ?></option>
                                        <?php } ?>
                                    </select>
                                </div> -->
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
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table id="saletable" class="table table-bordered">
                            <thead>
                            <tr>
                                <td>Acc No</td>
                                <td>Total Amount</td>
                        
                                <td>Intrest Amount</td>
                                <td>Net Amount</td>
                                <td>Period</td>
                                <td>Installment</td>
                                <td>Principal</td>
                                <td>Intrest</td>
                                <td>Paid Terms</td>
                                <td>Due Terms</td>
                                <td>Paid Capital Amount</td>
                                <td>Pending Capital Amount</td>
                                <td>Paid Intrest Amount</td>
                                <td>Pending Intrest Amount</td>
                            
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr>
                                <th>Total</th>
                                <th class="sum-column" id="GrossAmount"></th>
                                <th class="sum-column" id="Interest"></th>
                                <th class="sum-column" id="FinalAmount"></th>
                                <th class="sum-column" id="Installments"></th>
                                <th class="sum-column" id=""></th>
                                <th class="sum-column" id="Principal"></th>
                                <th class="sum-column" id="TermInterest"></th>
                                <th class="sum-column" id="PaidTerms"></th>
                                <th class="sum-column" id="PendingTerms"></th>
                                <th class="sum-column" id="PaidCapital"></th>
                                <th class="sum-column" id="PendingCapital"></th>
                                <th class="sum-column" id="PaidInterest"></th>
                                <th class="sum-column" id="PendingInterest"></th>
                                </tr>

                                <tr>
                                <th>Total Loans</th>
                                <th class="" id="loantotal"></th>
                            
                                </tr>
                            </tfoot>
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
$('body').addClass('sidebar-collapse');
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

    var payDtl = '';
    $('#filterform').submit(function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: "allAcountTailReport",
            data: $(this).serialize(),
            success: function (data) {
                var result = JSON.parse(data);
                $('#saletable tbody').empty();
                drawTable(result.invHead);

                $('#GrossAmount').html(accounting.formatMoney(sumcolumn('GrossAmount')));
                $('#Interest').html(accounting.formatMoney(sumcolumn('Interest')));
                $('#FinalAmount').html(accounting.formatMoney(sumcolumn('FinalAmount')));
                $('#Principal').html(accounting.formatMoney(sumcolumn('Principal')));
                $('#TermInterest').html(accounting.formatMoney(sumcolumn('TermInterest')));
                $('#PaidTerms').html(accounting.formatMoney(sumcolumn('PaidTerms')));
                $('#PendingTerms').html(accounting.formatMoney(sumcolumn('PendingTerms')));
                $('#PaidCapital').html(accounting.formatMoney(sumcolumn('PaidCapital')));
                $('#PendingCapital').html(accounting.formatMoney(sumcolumn('PendingCapital')));
                $('#PaidInterest').html(accounting.formatMoney(sumcolumn('PaidInterest')));
                $('#PendingInterest').html(accounting.formatMoney(sumcolumn('PendingInterest')));
                $('#loantotal').html(result.invHead.length);
            
            }
        })
    });

 
    function drawTable(rowDataArray) {
        rowDataArray.forEach(rowData => {
            const row = $("<tr/>").append(
                $("<td/>").text(rowData.AccNo),
                $("<td class='GrossAmount' />").text(rowData.GrossAmount),
                $("<td class='Interest'/>").text((parseFloat(rowData.Interest) || 0).toFixed(2)),
                $("<td class='FinalAmount'/>").text(rowData.FinalAmount),
                $("<td/>").text(rowData.Installments),
                $("<td/>").text(rowData.InstallAmount),
                $("<td class='Principal'/>").text((parseFloat(rowData.Principal) || 0).toFixed(2)),
                $("<td class='TermInterest'/>").text((parseFloat(rowData.InstallAmount-rowData.Principal) || 0).toFixed(2)),
                $("<td class='PaidTerms'/>").text((parseFloat(rowData.PaidTerms) || 0).toFixed(2)),
                $("<td class='PendingTerms'/>").text((parseFloat(rowData.Installments - rowData.PaidTerms ) || 0).toFixed(2)),
                $("<td class='PaidCapital'/>").text((parseFloat(rowData.Principal * rowData.PaidTerms) || 0).toFixed(2)),
                $("<td class='PendingCapital'/>").text((parseFloat(rowData.GrossAmount-(rowData.Principal * rowData.PaidTerms)) || 0).toFixed(2)),
                $("<td class='PaidInterest'/>").text((parseFloat((rowData.InstallAmount-rowData.Principal)* rowData.PaidTerms) || 0).toFixed(2)),
                $("<td class='PendingInterest'/>").text((parseFloat((rowData.InstallAmount-rowData.Principal)*(rowData.Installments - rowData.PaidTerms )) || 0).toFixed(2)),
            );
            $("#saletable tbody").append(row);
        });
       
    }


    

    function sumcolumn(rclass){
        var sum = 0;
        var elemnt = document.getElementsByClassName(rclass);
        $(elemnt).each(function () {
            var value = accounting.unformat($(this).text());

            if (!isNaN(value) && value.length != 0) {
                sum += parseFloat(value);
            }
        });
        return sum;
    }

    function loadprint() {
        $('.modal-content').load('<?php echo base_url() ?>admin/report/', function (result) {
            $('#salesbydateprint').modal({show: true});
        });
    }

    function printdiv() {
        $("#saletable").print({
            prepend:"<h3 style='text-align:center'>Date vise Sales Report</h3><hr/>",
            title:'Date vise Sales Report'
        });
    }

    $(function() {

        var start = moment().subtract(29, 'days');
        var end = moment();

        function cb(start, end) {
            $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
            $('#startdate').val(start.format('YYYY-MM-DD'));
            $('#enddate').val(end.format('YYYY-MM-DD'));
        }

        $('#reportrange').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);

        cb(start, end);

    });




</script>

