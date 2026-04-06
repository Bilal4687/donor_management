<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <div class="row justify-content-between">
                <div class="col-md-2">
                    <label for="from_date">Donation Report Type</label>
                    <select class="form-control" name="report_type" id="report_type">
                        <option value="" disabled selected>Select Report Type</option>
                        <option value="All Donor Donation Summary">All Donor Donation Summary</option>
                        <option value="period_wise_donation">Period Wise Donation</option>
                        <option value="amount_wise_donation">Amount Wise Donation</option>
                        <option value="donor_gift_history">Donor's Gift History</option>
                        <option value="purpose_wise_donation">Purpose Wise Donation</option>
                    </select>
                </div>

                <div class="col-md-10">
                    <div class="period_wise_donation" style="display: none;">
                        <form id="filterForm" method="GET" action="">
                            <div class="row mb-3 align-items-center">

                                <div class="col-md-2">
                                    <label for="from_date">From Date</label>
                                    <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                </div>

                                <div class="col-md-2">
                                    <label for="to_date">To Date</label>
                                    <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                </div>

                                <div class="col-md-5" style="margin-top: 30px;">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Apply Filter</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="amount_wise_donation" style="display: none;">
                        <form id="filterForm" method="GET" action="">
                            <div class="row mb-3 align-items-center">

                                <div class="col-md-2">
                                    <label for="from_date">Enter Amount</label>
                                    <input type="text" id="amount" name="amount" class="form-control" placeholder="Enter Amount">
                                </div>


                                <div class="col-md-5" style="margin-top: 30px;">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Apply Filter</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="donor_gift_history" style="display: none;">
                        <form id="filterForm" method="GET" action="">
                            <div class="row mb-3 align-items-center">

                                <div class="col-md-2">
                                    <label for="">Select Donor</label>
                                    <select class="form-control" name="donor_id" id="donor_id">
                                        <option value="" disabled selected>Select Donor</option>
                                        <?php
                                        $sql = "SELECT * FROM `donors` WHERE `status` = 'Active'";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-5" style="margin-top: 30px;">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Apply Filter</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="purpose_wise_donation" style="display: none;">
                        <form id="filterForm" method="GET" action="">
                            <div class="row mb-3 align-items-center">

                                <div class="col-md-2">
                                    <label for="">Select Purpose</label>
                                    <select class="form-control" name="donation_purpose_id" id="donation_purpose_id">
                                        <option value="" disabled selected>Select Donation Purpose</option>
                                        <?php
                                        $sql = "SELECT * FROM `donations__purposes` WHERE `status` = 'Active'";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<option value='" . $row['id'] . "'>" . $row['purpose_name'] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-5" style="margin-top: 30px;">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Apply Filter</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>



        <!-- /.card-header -->
        <!-- /.card-body -->
    </div>
</div>