<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <?php echo $pagetitle; ?>
        <?php echo $breadcrumb; ?>
    </section>
    <section class="content">
        <br>
        <div class="row">
            <div class="col-lg-12">
                <div class="box box-success">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="customer" class="col-sm-5 control-label">Account no<span class="required">*</span></label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control" required="required"  name="accNo" id="accNo" placeholder="Enter the account number">
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-3">
                                <table>
                                    <tr>
                                        <td>Account no</td>
                                        <td> : </td>
                                        <td><span id="cusCode"></span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                        The consumer</td>
                                        <td> : </td>
                                        <td><span id="city"></span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                        Invoice no</td>
                                        <td> : </td>
                                        <td class="text-right"><span id="creditLimit"></span></td>
                                    </tr>
                           

                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td> </td>
                                    </tr>
                                </table>

                            </div>
                            <div class="col-lg-3">
                           
                            </div>
                            <div class="col-lg-2">
                            </div>
                        </div>





                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="tbl_payment" class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                <th>#</th>
                                    <th>Payment Number</th>
                                    <th >Monthly Installment</th>
                                    <th class="t">Invoice Number</th>
                                    <th>Date Paid</th>
                                    <th>Date Due</th>
                                    <th>Date Difference</th>
                                    <th class="text-right">Amount paid</th>

                                    <th></th>

                                </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                <th></th>
                                <th></th>
                                <th ></th>
                                <th class="text-right"></th>
                                <th></th>
                                <th></th>
                                <th>Total amount paid</th>
                                <th class="text-right" id="totalPaid">0.00</th>
                                <th></th>
                                </tfoot>
                            </table>
                            <label class="alert alert-xs pull-center" id="error"></label>
                        </div>

                        <!--add category modal-->
                        <div class="modal fade bs-add-category-modal-lg" tabindex="-1" role="dialog" aria-hidden="false">
                            <div class="modal-dialog modal-sm">
                                <form role="form" id="form2" data-parsley-validate method="post" action="Controller/Option.php">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                                            <h4 class="modal-title" id="myModalLabel2">Add utility payments</h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="cateogry">Customer Payment Name</label>
                                                <input type="text" required="required" class="form-control" name="category" id="cateogry" placeholder="Enter customer type">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <input type="hidden" name="action" value="addCustomerType" >
                                            <button type="submit" id="submit" class="btn btn-primary">Save</button>
                                        </div>

                                    </div>
                                </form>


                            </div>
                        </div>
                        <!-- /modals -->

                        <!--edit category modal-->
                        <div class="modal fade bs-example2-modal-lg" tabindex="-1" role="dialog" aria-hidden="false">
                            <div class="modal-dialog modal-sm">
                                <form role="form" id="form2" data-parsley-validate method="post" action="Controller/Option.php">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                                            <h4 class="modal-title" id="myModalLabel2">Edit Customer Payment</h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="cateogry">Customer Payment Name</label>
                                                <input type="text" required="required" class="form-control" name="category" id="cateogry" placeholder="Enter category">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <input type="hidden" name="action" value="addCustomerType" >
                                            <button type="submit" id="submit" class="btn btn-primary">Add</button>
                                        </div>

                                    </div>
                                </form>


                            </div>
                        </div>
                        <!-- /modals -->
                    </div><!-- /.box-body -->
                </div><!-- /.box -->
            </div>
        </div>
        <!-- /.box -->
    </section><!-- /.content -->
</div><!-- ./wrapper -->



<script type="text/javascript">
    $(document).ready(function() {
        var paymentId = 0;
        var paymentNo = 0;
        var invNo = 0;
        var cusCode = 0;
        var AccNo='';

        $("#accNo").autocomplete({
            source: function(request, response) {

                $.ajax({
                    url: '../EasyPayment/loadAccounts',
                    dataType: "json",
                    data: {
                        name_startsWith: request.term,
                        type: 'loadAccounts',
                        row_num: 1,
                        action: "loadAccounts"
                    },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return {
                                label: item.AccNo,
                                value: item.AccNo,
                                AccNo: item.AccNo,
                                DisplayName: item.DisplayName,
                                InvNo: item.InvNo
                            };
                        }));
                    }
                });
            },
            autoFocus: true,
            minLength: 0,
            select: function(event, ui) {
                AccNo = ui.item.AccNo;
                $("#tbl_payment tbody").html("");
                $("#customer").val();
                $("#totalPaid").html(accounting.formatMoney(0));

                        $("#cusCode").html(AccNo);
                        $("#city").html(ui.item.DisplayName);
                        $("#creditLimit").html(ui.item.InvNo);

                $.ajax({
                    type: "POST",
                    url: "../EasyPayment/getEasyPaymentDataByAccNo",
                    data: {AccNo: AccNo},
                    success: function(data)
                    {
                        if(data!=''){
                            var resultData = JSON.parse(data);
                            var total_paid = 0;
                            $.each(resultData.paymentDtl, function(key, value) {

                                var sheduleMonth = '';
                                var sheduleMonthMoment ='';
                                $.each(resultData.invShedule, function (key, value2) {

                                    if (value.Month == value2.Month) {

                                        sheduleMonth =   moment(value2.PaymentDate).format('YYYY-MM-DD');
                                        sheduleMonthMoment =   moment(value2.PaymentDate, "YYYY-MM-DD");

                                    }
                                });

                                paymentNo = value.PaymentId;
                                var invDate = moment(value.PayDate).format('YYYY-MM-DD');
                                var invDateMoment = moment(value.PayDate, "YYYY-MM-DD");
                                var PayAmount = value.PayAmount;
                                var cusName = value.CusName;
                                var month = value.Month;
                                invNo = value.InvNo;
                                cusCode = value.CusCode;
                                var chequeDate = value.ChequeDate;
                                var dateDiff = sheduleMonthMoment.diff(invDateMoment, 'days');

                                if (dateDiff == 0){
                                    var colorBg = 'background-color: yellow';
                                } else if (dateDiff > 0){
                                    var colorBg = 'background-color: green';
                                } else {
                                    var colorBg = 'background-color: red';
                                }


                                total_paid+=parseFloat(value.PayAmount);
                                $("#totalPaid").html(accounting.formatMoney(total_paid));
                                $("#tbl_payment tbody").append("<tr id='" + (key + 1) + "'>" +
                                    "<td>" + (key + 1) + "</td>" +
                                    "<td  >" + paymentNo + "</td>" +
                                    "<td class='month'>" + month + "</td>" +
                                    "<td class='invoiceNo'>" + invNo + "</td>" +
                                    "<td>" + invDate + "</td>" +
                                    "<td>" + sheduleMonth + "</td>" +
                                    "<td style='"+colorBg+"'}>" + dateDiff + "</td>" +
                                    "<td class='text-right payAmount'>" + accounting.formatMoney(PayAmount) + "</td>" +
                                    "<td><input type='hidden' name='selInvoice' id='selInvoice" + key + "' value='" + paymentNo + "'></td>" +
                                    "</tr>");
                            });

                            $("#tbl_payment").dataTable({

                            }).fnDestroy();
                        }else{
                            $("#error").html('Data not found');
                        }
                    }
                });

            }
        });



        $('#invDate,#chequeReciveDate,#chequeDate').datepicker({
            dateFormat: 'yy-mm-dd',
            startDate: '-3d'
        });

        $('#invDate,#chequeReciveDate').datepicker().datepicker("setDate", new Date());




        $("#pay").click(function() {
            var payDate = $("#invDate").val();
            var remark = $("#remark").val();
            var invUser = $("#invUser").val();
            var totalCancel = parseFloat(accounting.unformat($("#totalPaid").html()));

            var credit_invoice = new Array();
            var cus_settle_amount = new Array();
            var month = new Array();

            var rowCounts = $("#tbl_payment tbody tr").length;

            for (var k = 1; k <= rowCounts; k++) {
                credit_invoice.push($("#" + k + " .invoiceNo").html());
                cus_settle_amount.push(accounting.unformat($("#" + k + " .payAmount").html()));
                month.push(($("#" + k + " .month").html()));
            }

            var sendCredit_invoice = JSON.stringify(credit_invoice);
            var sendCus_settle_amount = JSON.stringify(cus_settle_amount);
            var sendMonth = JSON.stringify(month);

            $.ajax({
                type: "POST",
                url: "../EasyPayment/cancelEasyPayment",
                data: {paymentNo: paymentNo, remark: remark, payDate: payDate, invUser: invUser, cusCode: cusCode, invNo: invNo,credit_invoice:sendCredit_invoice,cus_settle_amount:sendCus_settle_amount,month:sendMonth,totalCancel:totalCancel},
                success: function(data)
                {
                    var resultData = JSON.parse(data);
                    var feedback = resultData['fb'];
                    if (feedback != 1){
                        $.notify("Payment Cancel not saved.", "warning");
                    }
                    else {
                        $.notify("Payment Cancel successfully saved.", "success");
                        rid = 0;
                        paymentNo = 0;

                        $("#tbl_payment tbody").html('');
                        $("#remark").val('');
                        $("#customer").val('');
                    }
                }
            });

        });
    });

</script>
<script type="text/javascript">
    function deleteRecord(fid) {

        var check = confirm("Are you sure want to delete this...");
        if (check == true) {
            window.location.href = "../Admin/Controller/Option.php?action=deleteCustomerType&category_id=" + fid;
        }
        else {
            return  false;
        }
    }

</script>