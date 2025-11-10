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

                                <!-- <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="isall" class="control-label">
                                            <input checked required="required" class="prd_icheck" type="radio" name="loan" id="loan" value="1">
                                                Monthly Loan
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="isall" class="control-label">
                                            <input checked required="required" class="prd_icheck" type="radio" name="loan" id="loan" value="2">
                                                Weekly loans
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="isall" class="control-label">
                                            <input checked required="required" class="prd_icheck" type="radio" name="loan" id="loan" value="3" >
                                                Day loans
                                        </label>
                                    </div>
                                </div> -->

                                <div class="col-md-2">
                                    <select class="form-control" name="loan" id="loan">
                                       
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
                                        <option value="">--Select Location--</option>
                                        <?php foreach ($locations AS $loc) { ?>
                                            <option value="<?php echo $loc->id ?>"><?php echo $loc->name ?></option>
                                        <?php } ?>
                                    </select>
                                    
                                </div>
                                <div class="col-md-2">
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
        <div class="row" id="printReport">
            <div class="col-md-12">
                <div class="box box-default">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table id="saletable" class="table table-bordered">
                            <thead>
                            <tr style="background-color: #1fbfb8">
                              
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>



        <div class="row"> 
                              
            <div class="col-md-2">
                    <h4><span style="color: rgb(96, 211, 96); font-size: 30px; padding: 10px 20px; border-radius: 5px;">●</span>Full Payment paid</h4>
            </div>

            <div class="col-md-2">
                <h4><span style="color: rgb(211, 96, 96); font-size: 30px; padding: 10px 20px; border-radius: 5px;">●</span> Not paid</h4>
            </div>
            <div class="col-md-2">
                <h4><span style="color: rgb(209, 117, 12); font-size: 30px; padding: 10px 20px; border-radius: 5px;">●</span>Half Payment paid</h4>
            </div>  
            <div class="col-md-2">
                <h4><span style="color: rgb(210, 216, 127);font-size: 30px; padding: 10px 20px; border-radius: 5px;">●</span>No any terms</h4>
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
        placeholder: "Select a location"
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
            url: "loadmonthlywiseTarget",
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
                    renderVerticalTable(data); 
                } else {
                    console.error('Received data is not an array:', data);
                }
            },
        })
    });

    function renderVerticalTable(data) {
    console.log(data);
    const months = [...new Set(data.map(item => item.MonthName))];  
    let tableHTML = '<table class="table table-bordered"><thead><tr><th>AccNo</th>';

    months.forEach(month => {
        tableHTML += `<th>${month}</th>`;
    });
    tableHTML += '<th>Total</th></tr></thead><tbody>';
    const groupedData = {};
    const monthTotals = { Payment: {}, Settlement: {}, Balance: {} };
    const statusCounts = {}; 

    data.forEach(item => {
        if (!groupedData[item.AccNo]) {
            groupedData[item.AccNo] = {}; 
        }
        if (!groupedData[item.AccNo][item.MonthName]) {
            groupedData[item.AccNo][item.MonthName] = { Payment: 0, Settlement: 0, Balance: 0 }; 
        }

        const payment = parseFloat(item.TotalPayment) || 0.00;
        const settlement = parseFloat(item.TotalSettleAmount) || 0.00;

        groupedData[item.AccNo][item.MonthName].Payment = payment;
        groupedData[item.AccNo][item.MonthName].Settlement = settlement;
        groupedData[item.AccNo][item.MonthName].Balance = payment - settlement;

      
        if (!statusCounts[item.MonthName]) {
            statusCounts[item.MonthName] = { Paid: 0, Unpaid: 0 };
        }

        
        if (settlement !== 0) {
            statusCounts[item.MonthName].Paid += 1;
        } else if (settlement == 0) {
            statusCounts[item.MonthName].Unpaid += 1;
        }

        ['Payment', 'Settlement', 'Balance'].forEach(key => {
            if (!monthTotals[key][item.MonthName]) {
                monthTotals[key][item.MonthName] = 0;
            }
            monthTotals[key][item.MonthName] += groupedData[item.AccNo][item.MonthName][key];
        });
    });


    Object.keys(groupedData).forEach(accNo => {
        tableHTML += `<tr><td>${accNo}</td>`;
        let accountTotal = { Payment: 0, Settlement: 0, Balance: 0 };

        months.forEach(month => {
            const payment = groupedData[accNo][month]?.Payment || 0.00;
            const settlement = groupedData[accNo][month]?.Settlement || 0.00;
            const balance = groupedData[accNo][month]?.Balance || 0.00;

            const balanceClass = settlement !== 0 && payment !== 0  && balance === 0
                ? 'style="color:rgb(96, 211, 96);"' 
                : balance !== 0 && payment !== 0 && settlement !== 0
                ? 'style="color:rgb(197, 137, 7);"' 
                : balance !== 0 && payment !== 0 && settlement === 0 
                ? 'style="color:rgb(211, 96, 96);"' 
                : payment === 0 
                ? 'style="color:rgb(210, 216, 127);"' 
                : ''; 

            let cellContent = payment === 0 
                ? '-' 
                : `P:${payment.toFixed(2)}<br>S:${settlement.toFixed(2)}<br>B:${balance.toFixed(2)}`;

            tableHTML += `<td ${balanceClass}>${cellContent}</td>`;

            accountTotal.Payment += payment;
            accountTotal.Settlement += settlement;
            accountTotal.Balance += balance;
        });

        const totalBalanceClass = accountTotal.Balance !== 0 ? 'style="color:rgb(230, 31, 31);"' : '';
        tableHTML += `<td ${totalBalanceClass}>TP:${accountTotal.Payment.toFixed(2)}<br>TS:${accountTotal.Settlement.toFixed(2)}<br>TB:${accountTotal.Balance.toFixed(2)}</td></tr>`;
    });


    tableHTML += '<tr><td><strong>Monthly Installment</strong></td>';
    months.forEach(month => {
        const paymentTotal = monthTotals.Payment[month] || 0.00;
        const settlementTotal = monthTotals.Settlement[month] || 0.00;
        const balanceTotal = monthTotals.Balance[month] || 0.00;
        const balanceTotalClass = balanceTotal !== 0 ? 'style="color:rgb(153, 99, 99);"' : '';

        tableHTML += `<td ${balanceTotalClass}>MP:${paymentTotal.toFixed(2)}</td>`;
    });
    const overallTotals = {
        Payment: Object.values(monthTotals.Payment).reduce((acc, val) => acc + val, 0),
        Settlement: Object.values(monthTotals.Settlement).reduce((acc, val) => acc + val, 0),
        Balance: Object.values(monthTotals.Balance).reduce((acc, val) => acc + val, 0)
    };

    const overallBalanceClass = overallTotals.Balance !== 0 ? 'color:rgb(104, 64, 64);' : '';
    tableHTML += `<td style="${overallBalanceClass}">OP:${overallTotals.Payment.toFixed(2)}</td></tr>`;

    tableHTML += '<tr><td><strong>Monthly Paid Installment</strong></td>';
    months.forEach(month => {
        const paymentTotal = monthTotals.Payment[month] || 0.00;
        const settlementTotal = monthTotals.Settlement[month] || 0.00;
        const balanceTotal = monthTotals.Balance[month] || 0.00;
        const balanceTotalClass = balanceTotal !== 0 ? 'style="color:rgb(153, 99, 99);"' : '';

        tableHTML += `<td ${balanceTotalClass}>MS:${settlementTotal.toFixed(2)}</td>`;
    });

    tableHTML += `<td style="${overallBalanceClass}">OS:${overallTotals.Settlement.toFixed(2)}</td></tr>`;

    tableHTML += '<tr><td><strong>Monthly Arress Installment </strong></td>';
    months.forEach(month => {
        const paymentTotal = monthTotals.Payment[month] || 0.00;
        const settlementTotal = monthTotals.Settlement[month] || 0.00;
        const balanceTotal = monthTotals.Balance[month] || 0.00;
        const balanceTotalClass = balanceTotal !== 0 ? 'style="color:rgb(153, 99, 99);"' : '';

        tableHTML += `<td ${balanceTotalClass}>MB:${balanceTotal.toFixed(2)}</td>`;
    });

    tableHTML += `<td style="${overallBalanceClass}">OB:${overallTotals.Balance.toFixed(2)}</td></tr>`;

   
    tableHTML += '<tr><td><strong>Total Customer</strong></td>';
    months.forEach(month => {
        const paidCount = statusCounts[month]?.Paid || 0;
        const unpaidCount = statusCounts[month]?.Unpaid || 0;
        const totalCustomer = paidCount + unpaidCount;
        tableHTML += `<td>${totalCustomer}</td>`;
    });

    tableHTML += '<tr><td><strong>  Paid Customer</strong></td>';
    months.forEach(month => {
        const paidCount = statusCounts[month]?.Paid || 0;
        const unpaidCount = statusCounts[month]?.Unpaid || 0;
        tableHTML += `<td>${paidCount}</td>`;
    });

    tableHTML += '<tr><td><strong>Un Paid Customer</strong></td>';
    months.forEach(month => {
        const paidCount = statusCounts[month]?.Paid || 0;
        const unpaidCount = statusCounts[month]?.Unpaid || 0;
        tableHTML += `<td>${unpaidCount}</td>`;
    });

    tableHTML += `<td></td></tr>`; 

    tableHTML += '</tbody></table>';

    $('#saletable').html(tableHTML);
}


function loadprint() {
        $('.modal-content').load('<?php echo base_url() ?>admin/report/', function (result) {
            $('#salesbydateprint').modal({show: true});
        });
    }
    function printdiv() {
        var datebalance = $("#enddate").val();
        $("#printReport").print({
            prepend:"<h3 style='text-align:center'>Monthly Collection Target Report "+datebalance+"</h3><hr/>",
            title:'Monthly Collection Target Report '+datebalance
        });
    }
    
</script>