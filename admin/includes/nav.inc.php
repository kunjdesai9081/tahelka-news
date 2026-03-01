<?php
  require('../includes/functions.inc.php');
  require('../includes/database.inc.php');
  session_start();

  if(!isset($_SESSION['ADMIN_LOGGED_IN'])) {
    alert("Please Login to Enter Editor Panel");
    redirect('./login.php');
  }
  
  $admin_name = "EDITOR";

  // Getting the URI From the Web
  $uri = $_SERVER['REQUEST_URI'];

  // Variable to store the page title used in title tag
  $page_title = "";

  // Flag variables to know which Page we are at
  $home = true; 
  $pass = false; 
  $category = false; 
  $article = false;
  $verify = false;
  $manage = false;
  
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

  if(strpos($uri,"/categories.php") != false){
    $page_title = " Categories";
    $home = false;
    $category = true;
  }

  if(strpos($uri,"/add-category.php") != false){
    $page_title = "Add Category";
    $category = true;
    $home = false;
  }
  
  if(strpos($uri,"/change-password.php") != false){
    $page_title = "Change Password";
    $home = false;
    $pass = true;
  }

  if(strpos($uri,"/verify-authors.php") !== false) {
    $page_title = " Verify Authors";
    $home = false;
    $verify = true;
  }

  if(strpos($uri,"/manage-authors.php") !== false) {
    $page_title = " Manage Authors";
    $home = false;
    $manage = true;
  }

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TAHELKA NEWS - Editor Panel | <?php echo $page_title ?></title>

  <link href="../assets/css/partials/4-component.css" rel="stylesheet" />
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
          <li <?php if($article) echo 'class="active"' ?>><a href="./articles.php">Articles</a></li>
          <li <?php if($category) echo 'class="active"' ?>><a href="./categories.php">Categories</a></li>
          <li <?php if($verify||$manage) echo 'class="active"' ?>><a href="./manage-authors.php">👥 Reporters</a></li>
          <li <?php if($pass) echo 'class="active"' ?>><a href="./change-password.php">Change Password</a></li>
        </ul>
        <ul class="nav navbar-nav navbar-right">
          <li><a style="color:white !important; font-weight:bold;">👤 EDITOR: <?php echo $admin_name ?></a></li>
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
        <?php if($category) { ?>
        <div class="col-md-2 btn-box">
          <a href="./add-category.php" class="btn btn-warning" type="button">
            ➕ Create Category
          </a>
        </div>
        <?php } ?>
      </div>
    </div>
  </header>