<?php
  // Fetching all the Functions and DB Code
  require('./includes/functions.inc.php');
  require('./includes/database.inc.php');
  
  // Creates a session or resumes the current one based on a session identifier. 
  session_start();

  // Getting the URI From the Web
  $uri = $_SERVER['REQUEST_URI'];

  // Variable to store the page title used in title tag
  $page_title = "";

  // Flag variables to know which Page we are at
  $home = true; 
  $login = false; 
  $bookmark = false; 
  $changePass = false; 
  $category = false; 
  $search = false;
  
  // Strpos returns the position of the search string in the main string or returns 0 (false)
  // Checking if the page is Home Page
  if(strpos($uri,"index.php") != false){
    $page_title = " Home";
  }

  // Checking if the page is Login Page
  if(strpos($uri,"login.php") != false){
    $page_title = " Login";
    $home = false;
    $login = true;
  }
  
  // Checking if the page is Bookmarks Page
  if(strpos($uri,"bookmarks.php") != false){
    $page_title = " Bookmarks";
    $home = false;
    $bookmark = true;
  }
  
  // Checking if the page is Bookmarks Page
  if(strpos($uri,"user-change-password.php") != false){
    $page_title = " Change Password";
    $home = false;
    $changePass = true;
  }
  
  // Checking if the page is Home Page
  if(strpos($uri,"categories.php") != false){
    $page_title = " Categories";
    $home = false;
    $category = true;
  }
  
  // Checking if the page is Search Page
  if(strpos($uri,"search.php") != false){
    $page_title = " Search";
    $home = false;
    $search = true;
  }
  
  // Checking if the page is Articles Page
  if(strpos($uri,"articles.php") != false){
    $home = false;
    $page_title = "All Article";
  }

  // Checking if the page is New Article Page
  if(strpos($uri,"news.php") != false){
    $home = false;
    $page_title = "News Article";
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- PARTIAL CSS INCLUSIONS -->
  <link rel="stylesheet" href="./assets/css/partials/0-fonts.css" />
  <link rel="stylesheet" href="./assets/css/partials/1-variables.css" />
  <link rel="stylesheet" href="./assets/css/partials/2-reset.css" />
  <link rel="stylesheet" href="./assets/css/partials/3-typography.css" />
  <link rel="stylesheet" href="./assets/css/partials/4-component.css" />

  <!-- CUSTOM CSS INCLUSIONS -->
  <link rel="stylesheet" href="./assets/css/style.css" />

  <!-- RESPONSIVITY CSS INCLUSIONS -->
  <link rel="stylesheet" href="./assets/css/responsivity/media-queries.css" />

  <!-- FAVICON LINK -->
  <link rel="icon" href="./assets/images/favicon.ico" type="image/x-icon" />

  <!-- TITLE OF THE PAGE -->
  <title>TAHELKA NEWS | The Official News Portal | <?php echo $page_title; ?></title>

  <!-- FONTAWESOME LINK -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" />
  
  <!-- TAHELKA NEWS BRANDING STYLES -->
  <style>
    .navbar {
      background: linear-gradient(90deg, #C41E3A 0%, #1E3A8A 100%) !important;
      padding: 0.5rem 0 !important;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2) !important;
    }
    .logo a img {
      max-height: 50px;
      margin: 5px 0;
    }
    .navbar ul li a {
      color: white !important;
      font-weight: 500;
      transition: all 0.3s ease;
      border-bottom: 3px solid transparent;
      background-color: transparent !important;
    }
    .navbar ul li {
      background-color: transparent !important;
    }
    .navbar ul li a:hover {
      background-color: rgba(255,255,255,0.1) !important;
      border-bottom: 3px solid #FFD700;
    }
    .navbar ul li a.current {
      background-color: rgba(255,255,255,0.2) !important;
      border-bottom: 3px solid #FFD700;
      font-weight: bold;
      color: white !important;
    }
    .navbar .icon {
      color: white;
    }
    .navbar ul li ul {
      background-color: white !important;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
    }
    .navbar ul li ul li {
      background-color: white !important;
    }
    .navbar ul li ul li a {
      color: #333 !important;
      border: none;
    }
    .navbar ul li ul li a:hover {
      background-color: #f0f0f0 !important;
      border-bottom: none;
    }
    body {
      background-color: #f8f9fa;
    }
  </style>
</head>

<body>

  <!-- ======== BACK TO TOP BUTTON ======== -->
  <button onclick="topFunction()" class="topNavBtn" id="topNavBtn" title="Go to top"><i
      class="fa fa-arrow-up"></i></button>


  <!-- ======== BREAKING NEWS BAR ======== -->
  <div class="breaking-bar">
    <div class="label">તાજી ખુશખબર</div>
    <div class="ticker"><p>ગુજરાતમાં ઝડપથી બદલાતા સમાચાર • આજે પ્રધાનમંત્રીનું સંકલન સંમેલન • તਾਜા અપડેટ માટે તપાસો...</p></div>
  </div>

  <!-- ======== SITE HEADER ======== -->
  <header class="site-header">
    <div class="site-brand">
      <div class="title"><span class="tahelka">TAHELKA</span> <span class="news">NEWS</span></div>
      <div class="tagline">Print &amp; Electronic Media</div>
    </div>
    <div class="header-widgets">
      <!-- placeholder for e-paper / subscription buttons -->
    </div>
  </header>

  <!-- ======== NAVBAR ======== -->
  <nav class="navbar">
    <div class="logo"><a href="./index.php"><span style="color: white; font-weight: bold; font-size: 1.4rem; text-transform: uppercase; letter-spacing: 1px;">📰</span></a></div>
    <label for="btn" class="icon">
      <span class="fa fa-bars"></span>
    </label>
    <input type="checkbox" id="btn" class="input" />
    <ul class="ul">
      <li><a href="./index.php" <?php if($home) echo 'class="current"' ?>>Home</a></li>
      <li>
        <label for="btn-1" class="show">Categories +</label>
        <a href="./categories.php">Categories</a>
        <input type="checkbox" id="btn-1" class="input" />
        <ul>
          <?php
            // Category Query to fetch random 6 categories
            $categoryQuery= " SELECT  category_id, category_name
                              FROM category 
                              ORDER BY RAND() LIMIT 6";
            $result = mysqli_query($con,$categoryQuery);
            $row = mysqli_num_rows($result);
            if($row > 0) {
              while($data = mysqli_fetch_assoc($result)) {
                $category_id = $data['category_id'];
                $category_name = $data['category_name'];
                ?>
          <li><a href="articles.php?id=<?php echo $category_id ?>"><?php echo $category_name ?></a></li>
          <?php  
              }
            }
          ?>
          <li><a href="./categories.php">More +</a></li>
        </ul>
      </li>
      <li><a href="./bookmarks.php" <?php if($bookmark) echo 'class="current"' ?>>Bookmarks</a></li>
      <li><a href="./epaper.php">E-Paper</a></li>
      <?php
        // If an editor is logged in, show editor dashboard link
        if(isset($_SESSION['ADMIN_LOGGED_IN']) && $_SESSION['ADMIN_LOGGED_IN'] == 'YES') {
          echo '<li><a href="./admin/index.php">Editor Panel</a></li>';
        }
        // If reporter is logged in, show reporter dashboard link
        else if(isset($_SESSION['AUTHOR_LOGGED_IN']) && $_SESSION['AUTHOR_LOGGED_IN'] == 'YES') {
          echo '<li><a href="./author/index.php">Reporter Panel</a></li>';
        }
        // If normal user not logged in, show login dropdown
        else if(!isset($_SESSION['USER_NAME'])) {
      ?>
      <li>
        <label for="btn-2" class="show">Login +</label>
        <a href="./user-login.php" <?php if($login) echo 'class="current"' ?>>Login</a>
        <input type="checkbox" id="btn-2" class="input" />
        <ul>
          <li><a href="./user-login.php">Reader</a></li>
          <li><a href="./author-login.php">Reporter</a></li>
        </ul>
      </li>
      <?php
        }
      ?>
      <li>
        <a href="./search.php" <?php if($search) echo 'class="current"' ?>>
          <span>Search</span>
          <i id="search-icon" class="fas fa-search"></i>
        </a>
      </li>
      <?php
        // If user is logged in
        if(isset($_SESSION['USER_NAME'])) {
          echo '\n          <li>\n            <label for="btn-3" class="show">Settings</label>\n            <a href="#"';
            if($changePass){
              echo 'class="current" '; 
            }
          echo
            '>Settings</a>\n            <input type="checkbox" id="btn-3" class="input" />\n            <ul>\n              <li><a href="./user-change-password.php">Change Password</a></li>\n              <li><a href="./logout.php">Logout</a></li>\n              </ul>\n          </li>\n          ';
          echo '<li><a disabled>Hello '.$_SESSION["USER_NAME"].' !</a></li>';
        }
      ?>
    </ul>
  </nav>