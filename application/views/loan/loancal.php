<!-- <?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
<section class="content-header">
    <?php echo $pagetitle; ?>
    <?php echo $breadcrumb; ?>
</section>
<section class="content">
    <div class="container">
    <h3 class="text-center">Mini Calculator</h3>
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
        <form id="calcForm">
            <div class="form-group">
            <label>Number 1:</label>
            <input type="number" id="num1" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Number 2:</label>
            <input type="number" id="num2" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Number 3:</label>
            <input type="number" id="num3" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Number 4:</label>
            <input type="number" id="num4" class="form-control" required>
            </div>
            <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block">Calculate Total</button>
            </div>
            <div class="form-group">
            <label>Total:</label>
            <input type="text" id="result" class="form-control" readonly>
            </div>
        </form>
        </div>
    </div>
    </div>
</section>
<script>
  document.getElementById("calcForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const n1 = parseFloat(document.getElementById("num1").value) || 0;
    const n2 = parseFloat(document.getElementById("num2").value) || 0;
    const n3 = parseFloat(document.getElementById("num3").value) || 0;
    const n4 = parseFloat(document.getElementById("num4").value) || 0;
    const total = n1 + n2 + n3 + n4;
    document.getElementById("result").value = total;
  });
</script> -->



<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
<section class="content-header">
    <?php echo $pagetitle; ?>
    <?php echo $breadcrumb; ?>
</section>
<section class="content">
    <?php //echo $dashboard_alert_file_install; ?>
     <div class="row">
         <h3 class="text-center">Mini Loan Calculator</h3>
        <div class="col-md-4 col-md-offset-4">
        <form id="calcForm">
            <div class="form-group">
            <label>Loan Amount:</label>
            <input type="number" id="num1" step="0.01" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Loan Type:</label>
            <input type="Text" id="num2" class="form-control"  value = "Monthly" readonly>
            </div>
            <div class="form-group">
            <label>Callection Installment:</label>
            <input type="number" id="num3" step="0.01" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Intrest Rate:</label>
            <input type="number" id="num4" step="0.01" class="form-control" required>
            </div>
            <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block">Calculate Total</button>
            </div>
             <div class="form-group">
            <button type="button" id="resetBtn" class="btn btn-danger btn-block">Refresh</button>
            </div>
            <div class="form-group">
            <label>Total:</label>
            <input type="text" id="result" class="form-control" readonly>
            </div>
        </form>
        </div>
    </div>
   
 
    </section>
</div>


<script>
  document.getElementById("calcForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const loanAmount = parseFloat(document.getElementById("num1").value) || 0;
    const installment = parseFloat(document.getElementById("num3").value) || 0;
    const interestRate = parseFloat(document.getElementById("num4").value) || 0;

    const total = (loanAmount * interestRate/100) + (loanAmount / installment);
    document.getElementById("result").value = total.toFixed(2);
  });

  document.getElementById("resetBtn").addEventListener("click", function () {
    document.getElementById("calcForm").reset();
    document.getElementById("result").value = '';
  });
</script>

