<?php
/**
 * Template Name: Front Page
 *
 * Template for displaying a page without sidebar even if a sidebar widget is published.
 *
 * @package understrap
 */

get_header();
$container = get_theme_mod( 'understrap_container_type' );
?>



<section class="jj-hero jj-hero--statement" aria-label="Introduction">
  <div class="jj-hero__inner">
    <h1 class="jj-hero__lede"><span class="jj-hero__role">Designer &amp; front-end developer.</span> <span class="jj-hero__bio">Over ten years of agency and marketing experience. Based in Atlanta.</span></h1>
  </div>
</section>
<script>
(function () {
  var hero = document.querySelector('.jj-hero--statement');
  var lede = hero && hero.querySelector('.jj-hero__lede');
  if (!lede || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  lede.setAttribute('aria-label', lede.textContent.replace(/\s+/g, ' ').trim());
  var n = 0;
  Array.prototype.forEach.call(lede.children, function (part) {
    var words = part.textContent.split(' ');
    part.textContent = '';
    part.setAttribute('aria-hidden', 'true');
    words.forEach(function (w, k) {
      var mask = document.createElement('span');
      mask.className = 'jj-hero__mask';
      var word = document.createElement('span');
      word.className = 'jj-hero__word';
      word.style.setProperty('--i', n++);
      word.textContent = w;
      mask.appendChild(word);
      part.appendChild(mask);
      if (k < words.length - 1) part.appendChild(document.createTextNode(' '));
    });
  });
  hero.classList.add('is-animating');
})();
</script> 


<section class="jj-clients" aria-labelledby="clients-title">
  <div class="jj-clients__inner">
    <h2 class="jj-clients__title" id="clients-title">Clients</h2>
    <ul class="jj-clients__list">
      <li class="jj-clients__item"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/florida-state-parks.svg" alt="Florida State Parks" width="500" height="126" loading="lazy" decoding="async"></li>
      <li class="jj-clients__item"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/veterans-florida.png" alt="Veterans Florida" width="800" height="282" loading="lazy" decoding="async"></li>
      <li class="jj-clients__item"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/word-of-south.png" alt="Word of South" width="400" height="185" loading="lazy" decoding="async"></li>
      <li class="jj-clients__item"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/visit-wakulla.svg" alt="Visit Wakulla" width="185" height="63" loading="lazy" decoding="async"></li>
      <li class="jj-clients__item"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/golds-gym.svg" alt="Gold&#8217;s Gym" width="128" height="128" loading="lazy" decoding="async"></li>
      <li class="jj-clients__item"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/laguna-caribe.png" alt="Laguna Caribe" width="400" height="160" loading="lazy" decoding="async"></li>
      <li class="jj-clients__item"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/kitchen-law.svg" alt="The Kitchen Law Firm" width="776" height="402" loading="lazy" decoding="async"></li>
      <li class="jj-clients__item is-mono"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/img/clients/warshauer-atkins.png" alt="Warshauer Atkins" width="441" height="362" loading="lazy" decoding="async"></li>
    </ul>
  </div>
</section>

<section class="csx" style="padding-top:124px;">
  <div class="csx__inner">
    <header class="csx__header" id="work" style="scroll-margin-top:40px;">
      <div>
        <!-- <p class="csx__eyebrow">Selected Work</p> -->
        <h2 class="csx__title">Case Studies</h2>
      </div>
      <!-- <p class="csx__lede">Hover or focus a panel to open it. Each project below shipped to production — real teams, real numbers.</p> -->
    </header>

    <div class="csx__row" id="csxRow">
      
      <article class="csx__panel">
        <a class="csx__link" href="/visit-wakulla/" aria-label="View the Visit Wakulla case study"></a>
        <img class="csx__img" src="/wp-content/themes/JJD/img/swamp-thumb.jpg" alt="">
        <div class="csx__scrim"></div>
        <div class="csx__content">
          <!-- <span class="csx__content-industry">Eco-tourism / Branding, UX/UI & developmentv</span> -->
          <h2 class="csx__content-title">Visit Wakulla</h2>
          <p class="csx__content-blurb">Rebuilt and rebranded one of North Florida's most prominent tourism organizations.</p>
          <span class="csx__cta">View case study <span class="csx__arrow" aria-hidden="true">&rarr;</span></span>
        </div>
        <!-- <span class="csx__index">01</span> -->
      </article>

      <article class="csx__panel">
        <a class="csx__link" href="/veterans-florida/" aria-label="View the Veterans Florida case study"></a>
        <img class="csx__img" src="/wp-content/themes/JJD/img/rocket-thumb.jpg" alt="">
        <div class="csx__scrim"></div>
        <div class="csx__content">
          <!-- <span class="csx__content-industry">Non-profit / UX/UI & development</span> -->
          <h2 class="csx__content-title">Veterans Florida</h2>
          <p class="csx__content-blurb">Developed the online presence for Florida's largest veteran-focused non-profits.</p>
          <span class="csx__cta">View case study <span class="csx__arrow" aria-hidden="true">&rarr;</span></span>
        </div>
        <!-- <span class="csx__index">02</span> -->
      </article>

      <article class="csx__panel">
        <a class="csx__link" href="/saint-johns-episcopal-church/" aria-label="View the St. John&#8217;s Episcopal Church case study"></a>
        <img class="csx__img" src="/wp-content/themes/JJD/img/church-thumb.jpg" alt="">
        <div class="csx__scrim"></div>
        <div class="csx__content">
          <!-- <span class="csx__content-industry">Religious Organization / UX/UI & developmen</span> -->
          <h2 class="csx__content-title">St. John's Episcopal Church</h2>
          <p class="csx__content-blurb">Reimagined the online reputation for Tallahassee's largest Episcopal church.</p>
          <span class="csx__cta">View case study <span class="csx__arrow" aria-hidden="true">&rarr;</span></span>
        </div>
        <!-- <span class="csx__index">03</span> -->
      </article>

      <article class="csx__panel">
        <a class="csx__link" href="/stahl-meyer-foods-inc/" aria-label="View the Stahl-Meyer Foods, Inc. case study"></a>
        <img class="csx__img" src="/wp-content/themes/JJD/img/hotdog-thumb.jpg" alt="">
        <div class="csx__scrim"></div>
        <div class="csx__content">
          <!-- <span class="csx__content-industry">Food Manufacturing / UX/UI & development</span> -->
          <h2 class="csx__content-title">Stahl-Meyer Foods, Inc.</h2>
          <p class="csx__content-blurb">Designed and developed the website for one of the nation's oldest food manufacturers.</p>
          <span class="csx__cta">View case study <span class="csx__arrow" aria-hidden="true">&rarr;</span></span>
        </div>
        <!-- <span class="csx__index">04</span> -->
      </article>

    </div>
  </div>
</section>

<div class="jjd-otherwork__wrap" style="background:#14110D;">
    <div class="jjd-otherwork__inner">
      <header class="jjd-otherwork__head">
        <div>
          
          <h2 class="jjd-otherwork__title">Other Work</h2>
        </div>
        
      </header>

      <div class="jjd-otherwork__grid" id="jjd-otherwork-grid"><!-- cards injected by JS --></div>
    </div>
  </div>

  <script>
    (function () {
      var tiles = [
        { label:"Design & Dev", meta:"Web / Product",
          blurb:"Front-end builds with UX/UI principles at the forefront.",
          href:"/design-development/",
          image:"https://jasonjones.design/wp-content/uploads/2024/05/alltrails-new.jpg",
          alt:"AllTrails redesign" },
        { label:"Branding", meta:"Identity / Logos",
          blurb:"Logos, systems, and deliverables that tell your story.",
          href:"/branding/",
          image:"https://jasonjones.design/wp-content/uploads/2024/04/LHSArtboard-13.jpg",
          alt:"Florida State Parks" },
        { label:"Email Design", meta:"Campaigns / Newsletters",
          blurb:"Responsive HTML builds that get seen in customers' inboxes.",
          href:"/email-design",
          image:"https://jasonjones.design/wp-content/uploads/2026/02/email-thumbnail.jpg",
          alt:"Word of South" },
        { label:"Social Media Design", meta:"Content / Templates",
          blurb:"Eye-catching social designs and reusable content templates.",
          href:"/social-ads",
          image:"https://jasonjones.design/wp-content/uploads/2024/11/LC-social_nov-dec-01.jpg",
          alt:"Laguna Caribe" }
      ];

      var esc = function (s) {
        return String(s).replace(/[&<>"']/g, function (c) {
          return { "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#39;" }[c];
        });
      };

      var grid = document.getElementById("jjd-otherwork-grid");
      if (!grid) return;

      grid.innerHTML = tiles.map(function (t) {
        return '' +
          '<a class="jjd-otherwork__card" href="' + esc(t.href) + '">' +
            '<div class="jjd-otherwork__media">' +
              '<img class="jjd-otherwork__img" loading="lazy" src="' + esc(t.image) + '" alt="' + esc(t.alt) + '">' +
              '<div class="jjd-otherwork__scrim"></div>' +
              
            '</div>' +
            '<div class="jjd-otherwork__body">' +
              // '<span class=".csx__content-industry">' + esc(t.meta) + '</span>' +
              '<h3 class="jjd-otherwork__label">' + esc(t.label) + '</h3>' +
              '<p class="jjd-otherwork__blurb">' + esc(t.blurb) + '</p>' +
              '<span class="jjd-otherwork__view">VIEW <span class="jjd-otherwork__arrow">&rarr;</span></span>' +
            '</div>' +
          '</a>';
      }).join("");
    })();
  </script>
</section>
<!-- ============================================================
     END "OTHER WORK"
     • Swap each tile's href:"#" for the real page (e.g. "/branding/").
     • Replace the Unsplash image URLs with your own uploads.
     ============================================================ -->



<!-- <div class="container-fluid" style="background:#14110d;">
	<div class="row">
 <?php /* Start the Loop */ ?>
<?php while(have_posts()) : the_post(); ?>
<?php the_content();?>
<?php endwhile; ?>
</div>
</div> -->




<section class="panel four">
<div class="m-scroll">
  <div class="m-scroll__title">
    <div class="clip-text">
      <h2>
        <a href="mailto:hello@jasonjones.design">HELLO@JASONJONES.DESIGN</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="mailto:hello@jasonjones.design" tabindex="-1" aria-hidden="true">HELLO@JASONJONES.DESIGN</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="mailto:hello@jasonjones.design" tabindex="-1" aria-hidden="true">HELLO@JASONJONES.DESIGN</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </h2>
     <h2>
        <a href="mailto:hello@jasonjones.design" tabindex="-1" aria-hidden="true">HELLO@JASONJONES.DESIGN</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="mailto:hello@jasonjones.design" tabindex="-1" aria-hidden="true">HELLO@JASONJONES.DESIGN</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="mailto:hello@jasonjones.design" tabindex="-1" aria-hidden="true">HELLO@JASONJONES.DESIGN</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </h2>
    </div>
  </div>
</div>
</section>

<div id="contact"></div>

<?php get_footer(); ?>