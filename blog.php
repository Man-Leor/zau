<?php $page_title = 'Blog | ZAURA Homes'; require 'partials/header.php'; ?>
<section class="page-hero" style="background-image:url('assets/images/hero-blog.jpg')">
  <div class="page-hero-overlay"></div>
  <div class="page-hero-content"><h1>ZAURA Journal</h1><p>Stories, guides, and insights from Tanzania</p></div>
</section>
<section class="container" style="padding:4rem 0">
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:2rem">
    <?php
    $images = ['hero-blog.jpg','zanzibar-beach.jpg','zanzibar-sunset.jpg','hero-apartments.jpg','hero-about.jpg','hero-contact.jpg'];
    $posts = [
      ['title'=>'The Ultimate Guide to Luxury Travel in Dar es Salaam','excerpt'=>'Discover the finest dining, shopping, and cultural experiences in Tanzania&rsquo;s vibrant coastal capital.','date'=>'Jun 28, 2026','tags'=>['Travel Guide','Dar es Salaam']],
      ['title'=>'Zanzibar: Where History Meets Paradise','excerpt'=>'Explore the enchanting island of Zanzibar, from the ancient streets of Stone Town to pristine white-sand beaches.','date'=>'Jun 20, 2026','tags'=>['Zanzibar','Destinations']],
      ['title'=>'A Culinary Tour of Tanzanian Flavors','excerpt'=>'From street food to fine dining, embark on a gastronomic journey through Tanzania&rsquo;s diverse culinary landscape.','date'=>'Jun 12, 2026','tags'=>['Food & Culture','Lifestyle']],
      ['title'=>'Corporate Retreats: The Ultimate Guide','excerpt'=>'Plan the perfect corporate retreat with ZAURA Homes. Our luxury serviced apartments provide the ideal blend of work and relaxation.','date'=>'Jun 5, 2026','tags'=>['Corporate','Travel Tips']],
      ['title'=>'Wellness and Relaxation in Paradise','excerpt'=>'Rejuvenate your mind, body, and soul with our curated wellness experiences, from yoga sessions to spa treatments.','date'=>'May 28, 2026','tags'=>['Wellness','Lifestyle']],
      ['title'=>'Exploring Tanzania&rsquo;s National Parks','excerpt'=>'A comprehensive guide to planning your safari adventure, including Serengeti, Ngorongoro, and Tarangire.','date'=>'May 18, 2026','tags'=>['Safari','Tanzania']],
    ];
    foreach ($posts as $i=>$p):
      $img = 'assets/images/' . $images[$i % count($images)];
    ?>
    <article class="post-card">
      <div style="height:220px;overflow:hidden;background-image:url('<?= $img ?>');background-size:cover;background-position:center"></div>
      <div style="padding:1.5rem">
        <p style="font-size:0.8125rem;color:var(--gold);margin-bottom:0.75rem"><?= $p['date'] ?> · <?php foreach ($p['tags'] as $i=>$t){echo '<span class="badge badge-success">'.$t.'</span> ';} ?></p>
        <h2 style="font-family:'Playfair Display',serif;font-size:1.25rem;margin-bottom:0.75rem"><a href="post.php" style="color:var(--primary);text-decoration:none"><?= $p['title'] ?></a></h2>
        <p style="color:var(--muted);font-size:0.9375rem;margin-bottom:1rem"><?= $p['excerpt'] ?></p>
        <a href="post.php" style="color:var(--gold);font-size:0.875rem;font-weight:500">Read More →</a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php require 'partials/footer.php'; ?>
