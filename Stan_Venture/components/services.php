<?php

require_once 'data/services.php';

?>

<section class="our-services">
    <h2>Our SEO Services That <span>Drive Scalable Growth</span></h2>
    <div class="services-intro">
        <p>Flexible, white-label, and built for long-term results.</p>
        <a href="#">View Full Catalog</a>
    </div>

    <div class="service-list">
        <?php foreach($services as $service) { ?>
        <div class="service-list-box">
            <img src="<?php echo $service['img']; ?>" alt="<?php echo $service['title']; ?>">
            <h3><?php echo $service['title']; ?></h3>
            <p><?php echo $service['description']; ?></p>
            <a href="#">Learn More →</a>
        </div>
        <?php } ?>
    </div>
</section>
