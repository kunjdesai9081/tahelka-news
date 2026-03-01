<?php
  // migrate to unified management page
  header('Location: ./manage-authors.php');
  exit;

  require('./includes/nav.inc.php');

  // Approve an author
  if(isset($_GET['action']) && $_GET['action'] == 'approve' && isset($_GET['id'])) {
    $aid = (int)$_GET['id'];
    $admin_id = isset($_SESSION['ADMIN_ID']) ? (int)$_SESSION['ADMIN_ID'] : 0;
    if($aid > 0 && $admin_id > 0) {
      // Get author email and name
      $author_sql = "SELECT author_email, author_name FROM author WHERE author_id = {$aid}";
      $author_res = mysqli_query($con, $author_sql);
      $author_data = mysqli_fetch_assoc($author_res);
      
      // Update approval status
      $update_sql = "UPDATE author SET author_verified = 1, verified_by = {$admin_id}, verified_at = NOW() WHERE author_id = {$aid}";
      mysqli_query($con, $update_sql);
      
      // Send approval email if email function exists
      if(isset($author_data['author_email']) && isset($author_data['author_name'])) {
        $author_email = $author_data['author_email'];
        $author_name = $author_data['author_name'];
        $subject = "Your TAHELKA Account Has Been Approved!";
        $body = "
          <html>
          <head>
            <style>
              body { font-family: Arial, sans-serif; }
              .container { background-color: #f5f5f5; padding: 20px; }
              .email-content { background-color: white; padding: 30px; border-radius: 5px; border-left: 4px solid #007bff; }
              h2 { color: #333; }
              .button { display: inline-block; background-color: #007bff; color: white; padding: 10px 20px; border-radius: 3px; text-decoration: none; }
            </style>
          </head>
          <body>
            <div class='container'>
              <div class='email-content'>
                <h2>Welcome to TAHELKA, {$author_name}!</h2>
                <p>Great news! Your account has been approved by our admin team.</p>
                <p>You can now log in and start posting articles.</p>
                <p>
                  <a href='http://localhost/my projects/NewsGrid-master/NewsGrid-master/author-login.php' class='button'>Login to Your Account</a>
                </p>
                <p>If you have any questions, please contact our support team.</p>
                <p>Best regards,<br>The TAHELKA NEWS Team</p>
              </div>
            </div>
          </body>
          </html>
        ";
        sendEmail($author_email, $subject, $body);
      }
      
      alert("Author approved successfully. Email notification sent.");
      redirect('./verify-authors.php');
    }
  }

?>

<section id="breadcrumb">
  <div class="container">
    <ol class="breadcrumb">
      <li><a href="./index.php">Dashboard</a></li>
      <li class="active">Verify Authors</li>
    </ol>
  </div>
</section>

<section id="main">
  <div class="container">
    <div class="row">
      <?php require('./includes/quick-links.inc.php'); ?>
      <div class="col-md-9">
        <div class="panel panel-default">
          <div class="panel-heading main-color-bg">
            <h3 class="panel-title">Authors Awaiting Verification</h3>
          </div>
          <div class="panel-body">
            <?php
              $sql = "SELECT author_id, author_name, author_email FROM author WHERE author_verified = 0 ORDER BY author_name ASC";
              $result = mysqli_query($con, $sql);
              $rows = mysqli_num_rows($result);
            ?>

            <table class="table table-striped table-hover">
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
              </tr>
              <?php
                if($rows > 0) {
                  while($data = mysqli_fetch_assoc($result)) {
                    echo '<tr>';
                    echo '<td>'.htmlspecialchars($data['author_name']).'</td>';
                    echo '<td>'.htmlspecialchars($data['author_email']).'</td>';
                    echo '<td><a class="btn btn-success" href="./verify-authors.php?action=approve&id='.$data['author_id'].'">Approve</a></td>';
                    echo '</tr>';
                  }
                }
                else {
                  echo '<tr><td colspan="3" class="text-center">No authors awaiting verification.</td></tr>';
                }
              ?>
            </table>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require('./includes/footer.inc.php') ?>
