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
                                    <label for="customer" class="col-sm-5 control-label">
                                    The customer <span class="required">*</span></label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control" required="required"  name="accNo" id="accNo" placeholder="Customer or NIC number">
                                    </div>
                                </div>
                           
                            </div>
                            <div class="col-lg-3">
                                <table>
                                    <tr>
                                        <td>Customer no</td>
                                        <td> : </td>
                                        <td><span id="cusCode"></span></td>
                                    </tr>
                                    <tr>
                                        <td>the consumer</td>
                                        <td> : </td>
                                        <td><span id="city"></span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                        ID No</td>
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
                                <!--<span class="img-thumbnail "  id="cusImage"><img  style="width: 100px;height: 100px;" src=""> </span>-->
                            </div>
                        </div>

                   



                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="tbl_payment" class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                <th>#</th>
                                    <th>Account Number</th>
                                    <th >Invoice Number</th>
                                    <th class="">Invoice Date</th>
                                    <th class="">deadline</th>
                                    <th>Number of installments</th>
                                    <th>Loan Amount</th>
                                    <th>amount with interest</th>
                                    <th class="text-right">Guarantors</th>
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
                                <th></th>
                                <th class="text-right"></th>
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
                    url: '../EasyPayment/loadCustomers',
                    dataType: "json",
                    data: {
                        name_startsWith: request.term,
                        type: 'loadCustomers',
                        row_num: 1,
                        action: "loadCustomers"
                    },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return {
                                label: item.DisplayName,
                                value: item.CusCode,
                                DisplayName: item.DisplayName,
                                Nic: item.Nic
                            };
                        }));
                    }
                });
            },
            autoFocus: true,
            minLength: 0,
            select: function(event, ui) {
                cusCode = ui.item.value;
                $("#tbl_payment tbody").html("");
                $("#customer").val();
                $("#totalPaid").html(accounting.formatMoney(0));

                $("#cusCode").html(cusCode);
                $("#city").html(ui.item.DisplayName);
                $("#creditLimit").html(ui.item.Nic);

                $.ajax({
                    type: "POST",
                    url: "../EasyPayment/getCustomerHistory",
                    data: {cusCode: cusCode},
                    success: function(data)
                    {

                        if(data!=''){
                            var resultData = JSON.parse(data);
                            $.each(resultData.BasicDetails, function(key, value) {

                                var invDate = moment(value.InvDate).format('YYYY-MM-DD');
                                var lastDate = moment(value.lastDate).format('YYYY-MM-DD');
                                var AccNo = value.AccNo;
                                var loanAmount = value.TotalAmount;
                                var loanAmountWithInter = value.FinalAmount;
                                var  invNo = value.InvNo;
                                var  InterestTerm = value.InterestTerm;
                                cusCode = value.CusCode;


                                $.ajax({
                                    type: "POST",
                                    url: "../EasyPayment/getGuaranteeDetails",
                                    data: {AccNo: AccNo},
                                    success: function(data)
                                    {
                                        var resultData2 = JSON.parse(data);
                                        const gure = [];

                                        $.each(resultData2.guaranteeDtl, function(key, value2) {

                                             gure.push(value2.DisplayName + ' <br>(' + value2.GuranteeNic + ') <br>' + value2.Address01 + '<br> ' + value2.MobileNo);
                                        });


                                    $("#tbl_payment tbody").append("<tr id='" + (key + 1) + "'>" +
                                        "<td>" + (key + 1) + "</td>" +
                                        "<td  >" + AccNo + "</td>" +
                                        "<td class='month'>" + invNo + "</td>" +
                                        "<td class='invoiceNo'>" + invDate + "</td>" +
                                        "<td class=''>" + lastDate + "</td>" +
                                        "<td>" + InterestTerm + "</td>" +
                                        "<td>" + loanAmount + "</td>" +
                                        "<td>" + loanAmountWithInter + "</td>" +
                                        "<td class='text-left payAmount'>" + gure + "</td>" +
                                        "</tr>");


                                    }
                                });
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