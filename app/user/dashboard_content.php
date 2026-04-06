  <!-- Main content -->
  <section class="content">
  <div class="container">

  
    <div class="row">

      <div class="col-12 col-lg-12 col-md-12 col-sm-12">
        <div class="card">
          <div class="card-header">
            <!-- <h3 class="card-title">Today Donor's Birthday</h3> -->

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="tab-content">
              <div class="active tab-pane table-responsive" id="tableList">
                <?php
                // Get the current date
                $currentDate = date('m-d'); // Format as month-day

                // Query to get donors with today's birthday
                 $sql = "SELECT DID as id, DFullName AS 'Full Name', DCN1 AS 'Contact', Email1 AS 'Email', DAddL1 AS 'Address', DOB AS 'Date Of Birth'
                FROM donor_master
                WHERE DATE_FORMAT(DOB, '%m-%d') = '$currentDate'";

                $result = $conn->query($sql);
                ?>


                <table id="TodayBirthday" class="table table-sm table-bordered table-hover table-striped">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Full Name</th>
                      <th>Contact</th>
                      <th>Email</th>
                      <th>Address</th>
                      <th>Date Of Birth</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Fetch and display data
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['Full Name']}</td>
                            <td>{$row['Contact']}</td>
                            <td>{$row['Email']}</td>
                            <td>{$row['Address']}</td>
                            <td>" . date('d - F - Y', strtotime($row['Date Of Birth'])) . "</td>
                        </tr>";
                      }
                    } else {
                      echo "<tr><td colspan='6' class='text-center'>No donors with today's birthday</td></tr>";
                    }
                    ?>
                  </tbody>
                </table>

              </div>



            </div>


          </div>

        </div>
      </div>
      <!-- <div class="col-10 col-lg-10 col-md-10 col-sm-10">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Today Donor's Anniversary</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div> -->
          <!-- /.card-header -->
          <!-- <div class="card-body">
            <div class="tab-content">
              <div class="active tab-pane table-responsive" id="tableList">
                <?php
                // Get the current date
                $currentDate_for_todaysAnniversary = date('m-d'); // Format as month-day

                // Query to get donors with today's birthday
               $todaysAnniversary = "SELECT id, name AS 'Full Name', primary_contact_no AS 'Contact', email AS 'Email', address AS 'Address', date_of_birth AS 'Date Of Birth'
                    FROM donors
                    WHERE DATE_FORMAT(marriage_date, '%m-%d') = '$currentDate_for_todaysAnniversary'";

                $resulttodaysAnniversary = $conn->query($todaysAnniversary);
                ?>


                <table id="TodayBirthday" class="table table-sm table-bordered table-hover table-striped">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Full Name</th>
                      <th>Contact</th>
                      <th>Email</th>
                      <th>Address</th>
                      <th>Date Of Anniversary</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Fetch and display data
                    if ($resulttodaysAnniversary->num_rows > 0) {
                      while ($row = $resulttodaysAnniversary->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['Full Name']}</td>
                            <td>{$row['Contact']}</td>
                            <td>{$row['Email']}</td>
                            <td>{$row['Address']}</td>
                            <td>" . date('d - F - Y', strtotime($row['Date Of Birth'])) . "</td>
                        </tr>";
                      }
                    } else {
                      echo "<tr><td colspan='6' class='text-center'>No donors with today's Anniversary</td></tr>";
                    }
                    ?>
                  </tbody>
                </table>

              </div>



            </div> -->

<!-- 
          </div>

        </div>
      </div>

    </div>-->
    </div>
    </div>
  </section> 

  <!-- /.content -->