<?php
  require('../includes/functions.inc.php');
  require('../includes/database.inc.php');
  session_start();

  if(!isset($_SESSION['AUTHOR_LOGGED_IN'])) {
    alert("Please Login to Enter Reporter Portal");
    redirect('../author-login.php');
  }
  $author_name = $_SESSION['AUTHOR_NAME'];
  $author_role = "REPORTER";
  
  // Get verification status
  $verify_sql = "SELECT author_verified FROM author WHERE author_id = {$author_id} LIMIT 1";
  $verify_res = mysqli_query($con, $verify_sql);
  $verify_data = mysqli_fetch_assoc($verify_res);
  $is_verified = isset($verify_data['author_verified']) && $verify_data['author_verified'] == 1;
  $badge_text = $is_verified ? "✓ VERIFIED" : "⏳ PENDING";
  $badge_color = $is_verified ? "green" : "orange";

  // Getting the URI From the Web
  $uri = $_SERVER['REQUEST_URI'];

  // Variable to store the page title used in title tag
  $page_title = "";

  // Flag variables to know which Page we are at
  $home = true; 
  $pass = false; 
  $name = false; 
  $article = false; 
  $edit = false; 
  
  // Strpos returns the position of the search string in the main string or returns 0 (false)
  // Checking if the page is Home Page
  if(strpos($uri,"/index.php") != false){
    $page_title = " Dashboard";
  }

  if(strpos($uri,"/articles.php") != false){
    $page_title = " Articles";
    $home = false;
    $article = true;
  }

  if(strpos($uri,"/edit-article.php") != false){
    $page_title = "Edit Article";
    $home = false;
  }

  if(strpos($uri,"/add-article.php") != false){
    $page_title = "Add Article";
    $home = false;
  }
  
  if(strpos($uri,"/change-password.php") != false){
    $page_title = "Change Password";
    $home = false;
    $pass = true;
  }
  if(strpos($uri,"/change-name.php") != false){
    $page_title = "Change Name";
    $home = false;
    $name = true;
  }


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TAHELKA NEWS - Reporter Portal | <?php echo $page_title ?></title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" />
  <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon" />
  <link href="../assets/css/admin/style.css" rel="stylesheet" />
  <link href="../assets/css/partials/1-variables.css" rel="stylesheet" />
  <style>
    .navbar-brand {
      color: white !important;
      font-weight: bold;
      font-size: 1.8rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .navbar {
      background: linear-gradient(90deg, #C41E3A 0%, #1E3A8A 100%) !important;
      border: none;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }
    .navbar-nav > li > a {
      color: white !important;
      font-weight: 500;
      transition: all 0.3s ease;
      border-bottom: 3px solid transparent;
    }
    .navbar-nav > li > a:hover {
      background-color: rgba(255,255,255,0.1) !important;
      border-bottom: 3px solid white;
    }
    .navbar-nav > li.active > a {
      background-color: rgba(255,255,255,0.2) !important;
      border-bottom: 3px solid white;
    }
    .badge-status {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 4px;
      font-weight: bold;
      font-size: 0.85rem;
      background-color: <?php echo $badge_color == 'green' ? '#28a745' : '#ffc107'; ?>;
      color: <?php echo $badge_color == 'green' ? 'white' : '#333'; ?>;
    }
    #header {
      background: linear-gradient(135deg, #C41E3A 0%, #1E3A8A 100%);
      color: white;
      padding: 2rem 0;
      border-bottom: 4px solid #fff;
    }
    #header h1 {
      color: white;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 2.5rem;
    }
    .btn-warning {
      background-color: #FFD700 !important;
      border: none;
      color: #333 !important;
      font-weight: bold;
      transition: all 0.3s ease;
    }
    .btn-warning:hover {
      background-color: #FFC700 !important;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-static-top" style="margin: 0;">
    <div class="container">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar"
          aria-expanded="false" aria-controls="navbar">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand">📰 TAHELKA NEWS</a>
      </div>
      <div id="navbar" class="collapse navbar-collapse">
        <ul class="nav navbar-nav">
          <li <?php if($home) echo 'class="active"' ?>><a href="./index.php">Dashboard</a></li>
          <li <?php if($article) echo 'class="active"' ?>><a href="./articles.php">My Articles</a></li>
          <li <?php if($pass) echo 'class="active"' ?>><a href="./change-password.php">Change Password</a></li>
          <li <?php if($name) echo 'class="active"' ?>><a href="./change-name.php">Change Name</a></li>
        </ul>
        <ul class="nav navbar-nav navbar-right">
          <li style="padding-right: 15px;">
            <span class="badge-status"><?php echo $badge_text; ?></span>
          </li>
          <li><a style="color:white !important; font-weight:bold;">👤 <?php echo $author_role; ?>: <?php echo $author_name ?></a></li>
          <li><a href="./logout.php" style="color:#FFD700 !important;">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header id="header">
    <div class="container">
      <div class="row">
        <div class="col-md-10">
          <h1><?php echo $page_title ?></h1>
        </div>
        <div class="col-md-2 btn-box">
          <a href="./add-article.php" class="btn btn-warning" type="button" <?php echo !$is_verified ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : ''; ?>>
            ✏️ Write Article
          </a>
        </div>
      </div>
    </div>
  </header>