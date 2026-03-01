<?php
  require('./includes/nav.inc.php');

  // Toggle author verification status (either from pending list or main roster)
  if(isset($_GET['action']) && isset($_GET['id']) && ($_GET['action'] == 'toggle')) {
    $aid = (int)$_GET['id'];
    $admin_id = isset($_SESSION['ADMIN_ID']) ? (int)$_SESSION['ADMIN_ID'] : 0;
    if($aid > 0 && $admin_id > 0) {
      // get current status
      $r = mysqli_query($con, "SELECT author_verified, author_email, author_name FROM author WHERE author_id = {$aid} LIMIT 1");
      $d = mysqli_fetch_assoc($r);
      $current = isset($d['author_verified']) ? (int)$d['author_verified'] : 0;
      if($current === 1) {
        // unverify
        mysqli_query($con, "UPDATE author SET author_verified = 0, verified_by = NULL, verified_at = NULL WHERE author_id = {$aid}");
        alert("Author set to unverified.");
      } else {
        // verify and send notification
        mysqli_query($con, "UPDATE author SET author_verified = 1, verified_by = {$admin_id}, verified_at = NOW() WHERE author_id = {$aid}");
        alert("Author verified.");
        if(!empty($d['author_email'])) {
          $subject = "Your TAHELKA Account Has Been Approved!";
          $body = "<html><head><style>body{font-family:Arial,sans-serif}.container{background:#f5f5f5;padding:20px}.email-content{background:#fff;padding:30px;border-radius:5px;border-left:4px solid #007bff}h2{color:#333}.button{display:inline-block;background:#007bff;color:#fff;padding:10px 20px;border-radius:3px;text-decoration:none}</style></head><body><div class='container'><div class='email-content'><h2>Welcome to TAHELKA, {$d['author_name']}!</h2><p>Great news! Your account has been approved by our editor team.</p><p>You can now log in and start posting articles.</p><p><a href='http://localhost/my projects/NewsGrid-master/NewsGrid-master/author-login.php' class='button'>Login to Your Account</a></p><p>If you have any questions, please contact our support team.</p><p>Best regards,<br>The TAHELKA NEWS Team</p></div></div></body></html>";
          sendEmail($d['author_email'], $subject, $body);
        }
      }
      redirect('./manage-authors.php');
    }
  }

?>

<section id="breadcrumb">
  <div class="container">
    <ol class="breadcrumb">
      <li><a href="./index.php">Dashboard</a></li>
      <li class="active">Manage Reporters</li>
    </ol>
  </div>
</section>

<section id="main">
  <div class="container">
    <div class="row">
      <?php /* quick-links removed for author management page */ ?>
      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-heading main-color-bg">
            <h3 class="panel-title">Reporters</h3>
          </div>
          <div class="panel-body">
            <?php
              // list pending authors at top
              $pendingSql = "SELECT author_id, author_name, author_email FROM author WHERE author_verified = 0 ORDER BY author_name ASC";
              $pendingRes = mysqli_query($con, $pendingSql);
              $pendingCount = mysqli_num_rows($pendingRes);
            ?>
            <?php if($pendingCount > 0) { ?>
              <h4>Awaiting Verification</h4>
              <table class="table table-bordered table-hover">
                <tr><th>Name</th><th>Email</th><th>Action</th></tr>
                <?php while($p = mysqli_fetch_assoc($pendingRes)) { ?>
                  <tr>
                    <td><?php echo htmlspecialchars($p['author_name']); ?></td>
                    <td><?php echo htmlspecialchars($p['author_email']); ?></td>
                    <td><a class="btn btn-success" href="./manage-authors.php?action=toggle&id=<?php echo $p['author_id']; ?>">Approve</a></td>
                  </tr>
                <?php } ?>
              </table>
              <hr />
            <?php } ?>
            <?php
              $sql = "SELECT a.*, (
                        SELECT COUNT(*) FROM article ar WHERE ar.author_id = a.author_id
                      ) AS article_count,
                      (
                        SELECT MAX(article_date) FROM article ar2 WHERE ar2.author_id = a.author_id
                      ) AS last_article
                      FROM author a ORDER BY a.author_name ASC";
              $result = mysqli_query($con, $sql);
              $rows = mysqli_num_rows($result);
            ?>

            <table class="table table-striped table-hover">
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Verified</th>
                <th>Articles</th>
                <th>Last Activity</th>
                <th>Action</th>
              </tr>
              <?php
                if($rows > 0) {
                  while($data = mysqli_fetch_assoc($result)) {
                    $vid = (int)$data['author_verified'];
                    $article_count = (int)$data['article_count'];
                    $last_article = $data['last_article'];
                    $last_activity = $last_article ? date("d M Y", strtotime($last_article)) : '—';
                    echo '<tr>';
                    echo '<td>'.htmlspecialchars($data['author_name']).'</td>';
                    echo '<td>'.htmlspecialchars($data['author_email']).'</td>';
                    echo '<td>'.($vid ? '<span class="label label-success">Verified</span>' : '<span class="label label-default">Pending</span>').'</td>';
                    echo '<td>'.$article_count.'</td>';
                    echo '<td>'.$last_activity.'</td>';
                    echo '<td>';
                    // toggle link
                    echo '<a class="btn btn-'.($vid? 'warning':'success').'" href="./manage-authors.php?action=toggle&id='.$data['author_id'].'">'.($vid? 'Unverify':'Verify').'</a> ';
                    // view articles link
                    echo '<a class="btn btn-info" href="./articles.php?author_id='.$data['author_id'].'">View Articles</a>';
                    echo '</td>';
                    echo '</tr>';
                  }
                }
                else {
                  echo '<tr><td colspan="6" class="text-center">No authors found.</td></tr>';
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
