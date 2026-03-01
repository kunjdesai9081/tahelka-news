<?php
  // Fetching all the Navbar Data
  require('./includes/nav.inc.php');
?>

<!-- Main page container: articles main + sidebar -->
<section class="page-container">
  <main>

  <!-- Hero Section: Featured Article -->
  <div class="hero">
    <?php
      // Fetch the first trending article for hero section
      $heroQuery = "SELECT category.category_name, category.category_color, article.*
                    FROM category, article
                    WHERE article.category_id = category.category_id
                    AND article.article_trend = 1
                    AND article.article_active = 1
                    ORDER BY article.article_date DESC LIMIT 1";
      
      $heroResult = mysqli_query($con, $heroQuery);
      $heroRow = mysqli_num_rows($heroResult);
      
      if($heroRow > 0) {
        $heroData = mysqli_fetch_assoc($heroResult);
        $hero_image = './assets/images/articles/'. $heroData['article_image'];
        $hero_category = $heroData['category_name'];
        $hero_title = $heroData['article_title'];
        ?>
        <img src="<?php echo $hero_image; ?>" alt="Featured">
        <div class="hero-category"><?php echo htmlspecialchars($hero_category); ?></div>
        <h1 class="hero-headline"><?php echo substr($hero_title, 0, 70); ?></h1>
    <?php } ?>
  </div>

  <!-- Article List Container -->
  <section class="category-list">
    <h2 class="headings">ताज़े समाचार</h2>
    <div class="card-container">
      <?php

        // Article Query to fetch maximum 5 random articles
        $articleQuery = " SELECT category.category_name, category.category_color, article.*
                          FROM category, article
                          WHERE article.category_id = category.category_id
                          AND article.article_active = 1
                          ORDER BY RAND() LIMIT 10";
        
        // Running Article Query 
        $result = mysqli_query($con,$articleQuery);

        // Row stores the no of rows in the return data from Query
        $row = mysqli_num_rows($result);
        
        // If query has any result (records) => If any articles are present
        if($row > 0) {
          
          // Fetching the data of particular record as an Associative Array
          while($data = mysqli_fetch_assoc($result)) {
            
            // Storing the article data in variables
            $category_color = $data['category_color'];
            $category_name = $data['category_name'];
            $category_id = $data['category_id'];
            $article_id = $data['article_id'];
            $article_title = $data['article_title'];
            $article_image = $data['article_image'];
            $article_desc = $data['article_description'];
            $article_date = $data['article_date'];
            $article_trend = $data['article_trend'];
            
            // Updating the title with a substring containing at most length of 55 characters
            $article_title = substr($article_title,0,55).' . . . . .';
            
            // Updating the description with a substring containing at most length of 150 characters
            $article_desc = substr($article_desc,0,150).' . . . . .';
            
            // New variable to determine if the article is NEW
            $new = false;

            // Fetching present timestamp
            $tdy = time();

            // Article date is updated to a timestamp 
            $article_date = strtotime($article_date);
            
            // Found the difference between the article release timestamp and present timestamp
            $datediff = $tdy - $article_date;

            // Converting the difference into no of days
            $datediff = round($datediff / (60*60*24));

            // If the difference is less than 2 => article is less than 2 days older
            if($datediff < 2) {
              
              // Updating the variable to true to have a new tag on article card
              $new = true;
            }
            
            // Bookmarked variable to determine if the article is bookmarked by the user
            $bookmarked = false;
            
            // Checking if the user is logged in
            if(isset($_SESSION['USER_ID'])) {
              
              // Bookmark Query to check if the particular article is bookmarked by user
              $bookmarkQuery = "SELECT * FROM bookmark 
                                WHERE user_id = {$_SESSION['USER_ID']}
                                AND article_id = {$article_id}";
              
              // Running the Bookmark Query
              $bookmarkResult = mysqli_query($con, $bookmarkQuery);
              
              // Returns the number of rows from the result retrieved.
              $bookmarkRow = mysqli_num_rows($bookmarkResult);
              
              // If query has any result (records) => User has the article bookmarked
              if($bookmarkRow > 0) {
                
                // Updating the variable to true to have bookmarked icon on article card
                $bookmarked = true;
              }
            }

            // Fetch author info
            $author_name = '';
            $author_verified = 0;
            if(isset($data['author_id'])) {
              $authorSql = "SELECT author_name, author_verified FROM author WHERE author_id = {$data['author_id']}";
              $authorRes = mysqli_query($con, $authorSql);
              if($authorRes && mysqli_num_rows($authorRes) > 0) {
                $aData = mysqli_fetch_assoc($authorRes);
                $author_name = $aData['author_name'];
                $author_verified = $aData['author_verified'];
              }
            }

            // Calling user defined function to create an article card based upon given data
            createArticleCard($article_title, $article_image, 
                  $article_desc, $category_name, $category_id, $article_id, 
                  $category_color, $new, $article_trend, $bookmarked, $author_name, $author_verified);

          }
        }
        // Calling user defined function to create a Addmore Card which directs to All Article Page
        createMoreCard('./articles.php');
      ?>

    </div>
  </section>


  <!-- Category List Container -->
  <section class="category-list">
    <h2 class="category-title">ગુજરાત સમાચાર</h2>
    <div class="card-container">
      <?php
        // Category Query to fetch maximum 5 random category
        $categoryQuery= " SELECT * 
                          FROM category 
                          ORDER BY RAND() LIMIT 5";
        
        // Running Category Query
        $result = mysqli_query($con,$categoryQuery);
        
        // Returns the number of rows from the result retrieved.
        $row = mysqli_num_rows($result);

        // If query has any result (records) => If any categories are present
        if($row > 0) {
        
          // Fetching the data of particular record as an Associative Array
          while($data = mysqli_fetch_assoc($result)) {
            
            // Storing the category data in variables
            $category_id = $data['category_id'];
            $category_name = $data['category_name'];
            $category_image = $data['category_image'];
            $category_desc = $data['category_description'];
            
            // Calling user defined function to create an category card based upon given data
            createCategoryCard($category_name,$category_image,$category_desc,$category_id,);   
          }
        }
        // Calling user defined function to create a Addmore Card which directs to All Categories Page
        createMoreCard('./categories.php');
      ?>
    </div>
  </section>

  </main>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="widget">
      <h3 class="aside-title">Trending News</h3>
      <?php
        $trendQuery = "SELECT category.category_name, article.article_id, article.article_title, article.article_image, article.article_date
                       FROM article, category
                       WHERE article.category_id = category.category_id
                       AND article.article_trend = 1
                       AND article.article_active = 1
                       ORDER BY article.article_date DESC LIMIT 5";
        $trendRes = mysqli_query($con, $trendQuery);
        if($trendRes && mysqli_num_rows($trendRes) > 0) {
          while($t = mysqli_fetch_assoc($trendRes)) {
            $t_title = substr($t['article_title'],0,80);
            echo '<div class="aside-card">';
            echo '<div class="aside-card-img"><img src="./assets/images/articles/'.$t['article_image'].'" alt=""/></div>';
            echo '<div style="flex:1;"><a href="news.php?id='.$t['article_id'].'" style="color:#0A1F44;text-decoration:none;font-weight:600;font-size:0.85rem;">'.$t_title.'</a>';
            echo '<p style="font-size:0.75rem;color:#999;margin-top:4px;">'.date('d M Y', strtotime($t['article_date'])).'</p></div>';
            echo '</div>';
          }
        } else {
          echo '<p>No trending news right now.</p>';
        }
      ?>
    </div>

    <div class="widget">
      <h3 class="aside-title">Advertisement</h3>
      <div class="ad-box">Advertisement Box</div>
    </div>

    <div class="widget">
      <div class="live-box">
        <h3 style="margin:0 0 8px 0; font-size:0.95rem;">📡 Live Updates</h3>
        <p style="font-size:0.85rem; margin:0;">Breaking news and updates will appear here in real-time.</p>
      </div>
    </div>
  </aside>

</section>


<?php
  // Fetching all the Footer Data
  require('./includes/footer.inc.php');
?>
