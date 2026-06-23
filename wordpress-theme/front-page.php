<?php
/**
 * Front page template for Euroclydon Industries.
 *
 * @package euroclydon
 */

get_header();
?>

<div class="scroll-progress" aria-hidden="true"></div>
<a class="skip-link" href="#main">Skip to content</a>

<!-- ============ NAVBAR ============ -->
<header class="nav" id="site-nav">
  <div class="wrap">
    <a class="nav-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Euroclydon Industries home">
      <img src="<?php echo euroclydon_asset( 'logo.png' ); ?>" alt="Euroclydon Industries" width="240" height="38">
    </a>
    <nav class="nav-menu" aria-label="Primary">
      <a href="#services">Services</a>
      <a href="#work">Work</a>
      <a href="#pricing">Plans</a>
      <a href="#testimonials">Clients</a>
      <a href="#faq">FAQ</a>
    </nav>
    <div class="nav-actions">
      <a class="btn btn-primary" href="#contact">Book a consultation
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
      <button class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      </button>
    </div>
  </div>
</header>

<nav class="mobile-menu" id="mobile-menu" aria-label="Mobile">
  <a href="#services">Services</a>
  <a href="#work">Work</a>
  <a href="#pricing">Plans</a>
  <a href="#testimonials">Clients</a>
  <a href="#faq">FAQ</a>
  <a class="btn btn-primary" href="#contact">Book a consultation</a>
</nav>

<main id="main">

  <!-- ============ HERO ============ -->
  <section class="hero">
    <video class="hero-video" autoplay loop muted playsinline preload="auto" aria-hidden="true">
      <source src="<?php echo euroclydon_asset( 'media/hero.mp4' ); ?>" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="wrap">
      <div class="hero-inner">
        <span class="eyebrow hero-eyebrow">Albuquerque IT, since 1999</span>
        <h1>When your tech goes sideways, <span class="accent">we're already on it</span>.</h1>
        <p class="hero-sub">Euroclydon runs the IT a New Mexico business actually depends on. Networks, security, the software nobody else will build you, and a real person on the line when a machine quits five minutes before a deadline.</p>
        <div class="hero-cta">
          <a class="btn btn-primary" href="#contact">Get a free assessment
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
          <div class="play-row">
            <button class="btn-play" aria-label="Watch how we work">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <span>See how we work</span>
          </div>
        </div>
      </div>
      <div class="hero-stats">
        <div class="stat-grid">
          <div class="stat"><div class="num"><span class="count" data-count="25">0</span><span class="unit">+</span></div><div class="label">Years keeping Albuquerque running</div></div>
          <div class="stat"><div class="num"><span class="count" data-count="1">0</span><span class="unit"> day</span></div><div class="label">Typical reply, often the same hour</div></div>
          <div class="stat"><div class="num"><span class="count" data-count="5">0</span><span class="unit"> ways</span></div><div class="label">From help desk to custom builds</div></div>
          <div class="stat"><div class="num"><span class="count" data-count="2">0</span><span class="unit"> phones</span></div><div class="label">Real numbers, not a ticket queue</div></div>
        </div>
      </div>
    </div>
    <span class="wind-line" aria-hidden="true"></span>
  </section>

  <!-- ============ ABOUT ============ -->
  <section class="section" id="about">
    <div class="wrap about-grid">
      <div class="about-visual reveal" aria-hidden="true">
        <span class="ring r2"></span>
        <span class="ring r1"></span>
        <img class="globe" src="<?php echo euroclydon_asset( 'favicon.png' ); ?>" alt="">
        <div class="about-badge">
          <span class="big">1999</span>
          <span class="cap">Trusted by New Mexico<br>businesses ever since</span>
        </div>
      </div>
      <div class="about-copy reveal">
        <span class="eyebrow">Who we are</span>
        <h2 style="font-size:var(--step-3);margin:var(--s-2) 0 var(--s-2);">Your tech should be the boring part of your day.</h2>
        <p class="lede">Euroclydon is the name of the storm that wrecked Paul's ship in Acts 27. We picked it on purpose. Every business hits rough weather sooner or later, and our job is to be the crew that keeps you upright. The folks here cut their teeth at Intel, Motorola and on enterprise finance systems. Now we put that experience to work for businesses around Albuquerque that would rather call a person than open a ticket and wait.</p>
        <div class="about-list">
          <div class="about-item"><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><div><h4>We pick up</h4><p>Remote help when you need it, and someone in a truck heading your way when you don't.</p></div></div>
          <div class="about-item"><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><div><h4>We lock it down</h4><p>We catch the threats to your network and data before they ever reach a single person on your team.</p></div></div>
          <div class="about-item"><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><div><h4>We build what you need</h4><p>When the off-the-shelf tool doesn't fit, we write the software and wire up the hardware that does.</p></div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ SERVICES (interactive tabs) ============ -->
  <section class="section" id="services">
    <div class="wrap">
      <div class="services-top reveal">
        <div class="section-head" style="margin-bottom:0;">
          <span class="eyebrow">What we handle</span>
          <h2>Pick a problem. We've got that covered.</h2>
        </div>
        <a class="btn btn-ghost" href="#contact">Talk to a human</a>
      </div>

      <div class="svc-tabs reveal">
        <div class="svc-tablist" role="tablist" aria-label="Services">
          <?php
          $tabs = array(
            array( 'id' => 'p-managed',  'label' => 'Managed IT',     'icon' => '<path d="M3 5h18v11H3z"/><path d="M8 21h8M12 16v5"/>' ),
            array( 'id' => 'p-security', 'label' => 'Cyber security',  'icon' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>' ),
            array( 'id' => 'p-network',  'label' => 'Networks',        'icon' => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.5v4M12 11.5 6.5 17M12 11.5 17.5 17"/>' ),
            array( 'id' => 'p-software', 'label' => 'Software builds', 'icon' => '<path d="M8 18l-5-6 5-6M16 6l5 6-5 6"/>' ),
            array( 'id' => 'p-hardware', 'label' => 'Hardware',        'icon' => '<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M4 12h16M9 20h6M12 16v4"/>' ),
          );
          foreach ( $tabs as $i => $tab ) :
          ?>
          <button class="svc-tab<?php echo 0 === $i ? ' active' : ''; ?>" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $tab['id'] ); ?>" id="t-<?php echo esc_attr( $tab['id'] ); ?>" data-target="<?php echo esc_attr( $tab['id'] ); ?>">
            <span class="t-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $tab['icon']; // phpcs:ignore ?></svg></span>
            <?php echo esc_html( $tab['label'] ); ?>
          </button>
          <?php endforeach; ?>
        </div>

        <div class="svc-stage" data-tilt>
          <?php
          $panels = array(
            array(
              'id' => 'p-managed', 'icon' => '<path d="M3 5h18v11H3z"/><path d="M8 21h8M12 16v5"/>',
              'title' => 'Managed IT',
              'desc'  => "Hand us the network, the apps, the servers and the security, and we keep them running so you don't have to think about any of it. Most days the work happens before you'd ever notice a problem.",
              'points' => array( 'Round-the-clock monitoring', 'Patches and updates on schedule', 'One predictable monthly bill', 'The same engineers every time' ),
              'cta' => 'Get this set up',
            ),
            array(
              'id' => 'p-security', 'icon' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
              'title' => 'Cyber security',
              'desc'  => "Most breaches don't kick the door in. They wait for one tired click on one bad email. We watch for that, lock down what attackers go after, and have a plan ready for the day something gets through.",
              'points' => array( 'Threat monitoring and response', 'Email and endpoint protection', 'Backups you can actually restore', 'Staff training that sticks' ),
              'cta' => 'Check my exposure',
            ),
            array(
              'id' => 'p-network', 'icon' => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.5v4M12 11.5 6.5 17M12 11.5 17.5 17"/>',
              'title' => 'Network management',
              'desc'  => "Slow Wi-Fi and dropped connections cost you more than you think. We design the network, run the cable, set up the firewall and keep the whole thing fast and locked down, across one office or a dozen.",
              'points' => array( 'Wired and wireless design', 'Firewalls and secure VPN', 'Multi-site connectivity', 'Coverage that reaches every corner' ),
              'cta' => 'Fix my network',
            ),
            array(
              'id' => 'p-software', 'icon' => '<path d="M8 18l-5-6 5-6M16 6l5 6-5 6"/>',
              'title' => 'Software & app development',
              'desc'  => "When you're stuck duct-taping spreadsheets together, that's our cue. We build the app or dashboard that fits the way your business already works, instead of forcing you into someone else's tool.",
              'points' => array( 'Custom business apps', 'Reporting dashboards', 'Tools that talk to what you own', 'Built, then actually supported' ),
              'cta' => 'Scope a build',
            ),
            array(
              'id' => 'p-hardware', 'icon' => '<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M4 12h16M9 20h6M12 16v4"/>',
              'title' => 'Hardware & products',
              'desc'  => "Need a machine built, an old one revived, or a rack of new gear sourced without the markup games? We spec it, build it and stand behind it, through our partnerships with Dell, Microsoft and the names you already trust.",
              'points' => array( 'Custom-built systems', 'Repairs and upgrades', 'Infrastructure sourcing', 'Trusted vendor partnerships' ),
              'cta' => 'Get a quote',
            ),
          );
          foreach ( $panels as $i => $p ) :
          ?>
          <div class="svc-panel<?php echo 0 === $i ? ' active' : ''; ?>" id="<?php echo esc_attr( $p['id'] ); ?>" role="tabpanel" aria-labelledby="t-<?php echo esc_attr( $p['id'] ); ?>">
            <span class="p-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $p['icon']; // phpcs:ignore ?></svg></span>
            <h3><?php echo esc_html( $p['title'] ); ?></h3>
            <p><?php echo esc_html( $p['desc'] ); ?></p>
            <ul class="svc-points">
              <?php foreach ( $p['points'] as $pt ) : ?>
              <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> <?php echo esc_html( $pt ); ?></li>
              <?php endforeach; ?>
            </ul>
            <a class="btn btn-primary" href="#contact"><?php echo esc_html( $p['cta'] ); ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ PROCESS ============ -->
  <section class="section" id="process" style="padding-top:0;">
    <div class="wrap">
      <div class="section-head center reveal">
        <span class="eyebrow">How working with us goes</span>
        <h2>No drawn-out sales dance. Four steps.</h2>
      </div>
      <div class="process-grid">
        <?php
        $steps = array(
          array( 'no' => '01', 'h' => 'We listen', 'p' => "A short call about what's breaking, what's slow, and what's keeping you up at night." ),
          array( 'no' => '02', 'h' => 'We look under the hood', 'p' => "A free assessment of your setup, security and the gaps you can't see from the inside." ),
          array( 'no' => '03', 'h' => 'We get to work', 'p' => "A plan in plain English, then we fix, build and secure, on a timeline you signed off on." ),
          array( 'no' => '04', 'h' => 'We stick around', 'p' => "Ongoing support from people who already know your systems. No re-explaining every time." ),
        );
        foreach ( $steps as $i => $st ) :
        ?>
        <div class="process-step reveal" data-delay="<?php echo esc_attr( $i * 80 ); ?>">
          <div class="step-no"><?php echo esc_html( $st['no'] ); ?></div>
          <h4><?php echo esc_html( $st['h'] ); ?></h4>
          <p><?php echo esc_html( $st['p'] ); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ TRUST STRIP (marquee) ============ -->
  <section class="trust" aria-label="Technology partners">
    <div class="wrap">
      <div class="marquee">
        <?php
        $brands = array( 'Microsoft', 'Apple', 'Dell', 'Gigabyte', 'NVIDIA' );
        // Render twice for a seamless loop; second pass is decorative.
        foreach ( array( false, true ) as $dup ) :
          foreach ( $brands as $b ) :
        ?>
        <span class="trust-item"<?php echo $dup ? ' aria-hidden="true"' : ''; ?>>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <?php echo esc_html( $b ); ?>
        </span>
        <?php
          endforeach;
        endforeach;
        ?>
      </div>
    </div>
  </section>

  <!-- ============ 24/7 SUPPORT ============ -->
  <section class="section" id="support">
    <div class="wrap support-grid">
      <div class="support-copy reveal">
        <span class="eyebrow">Always on</span>
        <h2 style="font-size:var(--step-3);margin:var(--s-2) 0 var(--s-2);">The kind of help that picks up</h2>
        <p class="lede">A server going quiet at 4:55 on a Friday is not a "submit a ticket" moment. It's a "call the people who already know your setup" moment. We watch your systems so we often spot the trouble first, and when you do reach out, you get a human who knows your name.</p>
        <div class="about-list" style="margin-top:var(--s-4);">
          <div class="about-item"><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><div><h4>We watch so you don't have to</h4><p>Quiet, constant monitoring that handles most issues before they ever land on your desk.</p></div></div>
          <div class="about-item"><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><div><h4>Big-company chops, small-company care</h4><p>People who built systems at Intel and Motorola, now sweating the details for your business.</p></div></div>
        </div>
        <a class="btn btn-primary" style="margin-top:var(--s-4);" href="#contact">Start a support plan <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>
      <div class="support-visual reveal" aria-hidden="true"><div class="pill"><small>Support coverage</small>24/7</div></div>
    </div>
  </section>

  <!-- ============ WORK ============ -->
  <section class="section" id="work">
    <div class="wrap">
      <div class="section-head center reveal">
        <span class="eyebrow">Recent work</span>
        <h2>How we put technology to work for clients</h2>
      </div>
      <div class="work-grid">
        <?php
        $work = array(
          array( 'tag' => 'Software', 'title' => 'Operations dashboard build', 'icon' => '<path d="M3 13h7V3H3zM14 21h7V8h-7zM14 5h7V3h-7zM3 21h7v-5H3z"/>' ),
          array( 'tag' => 'Networking', 'title' => 'Multi-site network rollout', 'icon' => '<circle cx="12" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/><path d="M12 7v4M12 11 6 17M12 11l6 6"/>' ),
          array( 'tag' => 'Security', 'title' => 'Endpoint protection program', 'icon' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>' ),
          array( 'tag' => 'Hardware', 'title' => 'Custom workstation deployment', 'icon' => '<rect x="3" y="4" width="18" height="12" rx="1"/><path d="M3 12h18M9 20h6"/>' ),
          array( 'tag' => 'Managed IT', 'title' => 'Full infrastructure handoff', 'icon' => '<path d="M4 6h16v4H4zM4 14h16v4H4z"/><circle cx="7" cy="8" r="1"/><circle cx="7" cy="16" r="1"/>' ),
          array( 'tag' => 'Support', 'title' => 'Disaster recovery setup', 'icon' => '<path d="M12 3v9l6 3"/><circle cx="12" cy="12" r="9"/>' ),
        );
        foreach ( $work as $w ) :
        ?>
        <article class="work-card reveal" data-tilt>
          <span class="work-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $w['icon']; // phpcs:ignore ?></svg></span>
          <div class="work-meta">
            <span class="tag"><?php echo esc_html( $w['tag'] ); ?></span>
            <h3><?php echo esc_html( $w['title'] ); ?></h3>
            <a href="#contact">View details <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ STATS CTA ============ -->
  <section class="statcta">
    <div class="wrap section statcta-grid" style="padding-block:clamp(3.5rem,8vw,7rem);">
      <div class="statcta-copy reveal">
        <span class="eyebrow">Why this matters</span>
        <h2>The IT bill is never the expensive part</h2>
        <p>The expensive part is the morning nobody can log in. The files that don't come back. The breach you find out about from a customer. That's the math we're here to change, and where we point our effort.</p>
        <div class="meters">
          <div class="meter"><div class="num"><span class="count" data-count="100">0</span>%</div><div class="bar" data-value="100"><i></i></div><div class="label">Of issues, our problem not yours</div></div>
          <div class="meter"><div class="num"><span class="count" data-count="0">0</span></div><div class="bar" data-value="6"><i></i></div><div class="label">Mystery fees on the invoice</div></div>
          <div class="meter"><div class="num"><span class="count" data-count="1">0</span></div><div class="bar" data-value="100"><i></i></div><div class="label">Team that already knows you</div></div>
        </div>
        <div class="statcta-actions">
          <a class="btn btn-primary" href="#contact">Get your IT assessment <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="btn btn-ghost" href="#contact">Contact us</a>
        </div>
      </div>
      <div class="statcta-visual reveal" aria-hidden="true">
        <img class="globe" style="width:55%;max-width:240px;filter:drop-shadow(0 0 60px rgba(91,200,255,.5));animation:float 7s ease-in-out infinite;" src="<?php echo euroclydon_asset( 'favicon.png' ); ?>" alt="">
      </div>
    </div>
  </section>

  <!-- ============ PRICING ============ -->
  <section class="section" id="pricing">
    <div class="wrap">
      <div class="section-head center reveal">
        <span class="eyebrow">Support plans</span>
        <h2>Pick a plan, change it whenever</h2>
        <p>Flat monthly pricing you can read in one glance. Move up or down as the business does. Every plan is a starting point, so if your setup is unusual, we'll just build the right one with you.</p>
      </div>
      <div class="price-grid">
        <?php
        $plans = array(
          array(
            'feat' => false, 'ribbon' => '', 'name' => 'Essential', 'desc' => 'A small team that just wants things to work.', 'cost' => '$99',
            'icon' => '<path d="M3 7h18v10H3z"/><path d="M3 11h18"/>',
            'feats' => array( 'Remote help desk', 'Up to 10 devices', 'Patching and updates', 'Antivirus monitoring' ),
            'btn' => 'Choose Essential', 'btnclass' => 'btn-ghost',
          ),
          array(
            'feat' => true, 'ribbon' => 'Most popular', 'name' => 'Business', 'desc' => "A growing company that can't afford to be down.", 'cost' => '$199',
            'icon' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
            'feats' => array( 'Everything in Essential', 'Up to 50 devices', 'Managed network and firewall', 'On-site support included' ),
            'btn' => 'Choose Business', 'btnclass' => 'btn-primary',
          ),
          array(
            'feat' => false, 'ribbon' => '', 'name' => 'Enterprise', 'desc' => 'Several sites, real complexity, custom needs.', 'cost' => '$299',
            'icon' => '<path d="M3 21V9l9-6 9 6v12z"/><path d="M9 21v-6h6v6"/>',
            'feats' => array( 'Everything in Business', 'Unlimited devices and sites', 'Custom software and dashboards', 'Dedicated account engineer' ),
            'btn' => 'Choose Enterprise', 'btnclass' => 'btn-ghost',
          ),
        );
        foreach ( $plans as $pl ) :
        ?>
        <article class="price-card<?php echo $pl['feat'] ? ' featured' : ''; ?> reveal" data-tilt>
          <?php if ( $pl['ribbon'] ) : ?><span class="ribbon"><?php echo esc_html( $pl['ribbon'] ); ?></span><?php endif; ?>
          <span class="price-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><?php echo $pl['icon']; // phpcs:ignore ?></svg></span>
          <h3><?php echo esc_html( $pl['name'] ); ?></h3>
          <p class="lede" style="font-size:var(--step-0);"><?php echo esc_html( $pl['desc'] ); ?></p>
          <div class="cost"><?php echo esc_html( $pl['cost'] ); ?><span>/mo</span></div>
          <ul class="price-feats">
            <?php foreach ( $pl['feats'] as $f ) : ?>
            <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> <?php echo esc_html( $f ); ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="btn <?php echo esc_attr( $pl['btnclass'] ); ?>" href="#contact"><?php echo esc_html( $pl['btn'] ); ?></a>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ TESTIMONIALS ============ -->
  <section class="section" id="testimonials">
    <div class="wrap">
      <div class="section-head center reveal">
        <span class="eyebrow">In their words</span>
        <h2>What it's like to have us in your corner</h2>
      </div>
      <div class="testi-grid">
        <?php
        $testi = array(
          array( 'q' => 'Euroclydon Industries is more than an IT service provider. They are a trusted partner. Their expertise, reliability and customer-first approach make them an outstanding choice.', 'name' => 'Paul L.', 'role' => 'Operations lead', 'i' => 'P' ),
          array( 'q' => 'Our annual IT support contract gives us professional, experienced and efficient help. They are unfailingly responsive, kind and patient with our whole team.', 'name' => 'Debbie D.', 'role' => 'Office manager', 'i' => 'D' ),
          array( 'q' => '"We have got your back" is a statement Euroclydon stands by. Their team is always available to answer our questions, no matter how technical the problem gets.', 'name' => 'Rosie W.', 'role' => 'Business owner', 'i' => 'R' ),
        );
        foreach ( $testi as $t ) :
        ?>
        <article class="testi-card reveal" data-tilt>
          <div class="stars" aria-label="Five out of five stars">
            <?php for ( $i = 0; $i < 5; $i++ ) : ?>
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.9 21l1.2-6.8-5-4.9 6.9-1z"/></svg>
            <?php endfor; ?>
          </div>
          <blockquote><?php echo esc_html( $t['q'] ); ?></blockquote>
          <div class="testi-foot">
            <span class="avatar"><?php echo esc_html( $t['i'] ); ?></span>
            <span class="who"><strong><?php echo esc_html( $t['name'] ); ?></strong><span><?php echo esc_html( $t['role'] ); ?></span></span>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ TEAM ============ -->
  <section class="section" id="team">
    <div class="wrap team-grid">
      <div class="team-copy reveal">
        <span class="eyebrow">Our people</span>
        <h2 style="font-size:var(--step-3);margin:var(--s-2) 0 var(--s-2);">The same faces, every time you call</h2>
        <p class="lede">Our engineers learned this trade inside Intel, Motorola and enterprise finance, then decided they'd rather do it for businesses down the road in Albuquerque. So you get the senior person who knows your setup, not whoever happens to be next in the queue.</p>
        <a class="btn btn-primary" style="margin-top:var(--s-3);" href="#contact">Meet the team <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>
      <div class="team-people reveal">
        <?php
        $team = array(
          array( 'n' => 'Systems Engineering', 'r' => 'Infrastructure & networks' ),
          array( 'n' => 'Security Operations', 'r' => 'Threat monitoring & response' ),
          array( 'n' => 'Software Development', 'r' => 'Custom apps & dashboards' ),
          array( 'n' => 'Client Support', 'r' => 'Help desk & on-site' ),
        );
        foreach ( $team as $m ) :
        ?>
        <article class="team-card">
          <div class="team-photo" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
          </div>
          <div class="team-info">
            <strong><?php echo esc_html( $m['n'] ); ?></strong>
            <span><?php echo esc_html( $m['r'] ); ?></span>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ FAQ ============ -->
  <section class="section" id="faq">
    <div class="wrap">
      <div class="section-head center reveal">
        <span class="eyebrow">Before you ask</span>
        <h2>The questions we hear most</h2>
      </div>
      <div class="faq-wrap reveal">
        <?php
        $faqs = array(
          array( 'q' => 'Are you only for big companies?', 'a' => "Not at all. We work with a two-person shop and a multi-site operation in the same week. The plan scales to you, and the Essential tier exists for exactly the small team that just needs the basics handled." ),
          array( 'q' => 'We already have an IT guy. Now what?', 'a' => "Then you're ahead of most. Plenty of clients keep an internal person and bring us in for the heavy lifting: security, networks, the after-hours coverage one person can't carry alone. We back up your team, we don't replace them." ),
          array( 'q' => 'How fast do you actually respond?', 'a' => "Within one business day as a rule, and far quicker when something's down. Because we monitor your systems, we often reach out before you've noticed anything is wrong." ),
          array( 'q' => 'Do I have to sign a long contract?', 'a' => "No lock-in games. Plans run month to month, you can change tiers as you grow, and the free assessment comes first so you know what you're getting before any money changes hands." ),
          array( 'q' => 'Are you local, or is this a call center?', 'a' => "Local since 1999. We're on Wyoming NE in Albuquerque, and when remote help isn't enough, someone you've already met drives out to you." ),
        );
        foreach ( $faqs as $f ) :
        ?>
        <div class="faq-item">
          <button class="faq-q" aria-expanded="false"><?php echo esc_html( $f['q'] ); ?><svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button>
          <div class="faq-a"><p><?php echo esc_html( $f['a'] ); ?></p></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ CONTACT ============ -->
  <section class="section news" id="contact">
    <div class="wrap">
      <div class="news-card reveal" data-tilt>
        <span class="eyebrow" style="margin-bottom:var(--s-2);">Let's talk</span>
        <h2>Tell us what's driving you up the wall</h2>
        <p>Drop your email and we'll book a free look at your IT, security and support. No sales pitch, no acronym soup, no obligation to sign anything.</p>
        <form class="news-form" novalidate>
          <label for="email" style="position:absolute;left:-9999px;">Email address</label>
          <input id="email" type="email" name="email" inputmode="email" autocomplete="email" placeholder="you@yourcompany.com" required>
          <button class="btn btn-primary" type="submit">Request assessment</button>
        </form>
        <p class="form-note" aria-live="polite">We reply within one business day. Or call (505) 797-3042.</p>
      </div>
    </div>
  </section>

</main>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <img src="<?php echo euroclydon_asset( 'logo.png' ); ?>" alt="Euroclydon Industries" width="240" height="40">
        <p>IT services, cybersecurity and custom software for New Mexico businesses since 1999. We keep your technology steady so you can keep moving.</p>
        <div class="footer-social">
          <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 9h4v12H3zM10 9h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05 4 0 4.75 2.6 4.75 6V21H18v-5.3c0-1.26-.02-2.9-1.77-2.9s-2.03 1.38-2.03 2.8V21H10z"/></svg></a>
          <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 22v-8h2.7l.4-3H13V9c0-.9.25-1.5 1.55-1.5H16V4.9c-.3 0-1.3-.1-2.45-.1C11.1 4.8 9.5 6.3 9.5 9v2H7v3h2.5v8z"/></svg></a>
          <a href="#" aria-label="X"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 3h3l-7 8 8 10h-6l-5-6-5 6H3l7-9L2 3h6l4 5z"/></svg></a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="#services">Managed IT</a></li>
          <li><a href="#services">Cyber security</a></li>
          <li><a href="#services">Network management</a></li>
          <li><a href="#services">Software development</a></li>
          <li><a href="#services">Hardware &amp; products</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="#about">About</a></li>
          <li><a href="#work">Our work</a></li>
          <li><a href="#testimonials">Clients</a></li>
          <li><a href="#faq">FAQ</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Get in touch</h4>
        <ul class="footer-contact">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 16.5v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3-8.6A2 2 0 013.2 2H6a2 2 0 012 1.7c.1 1 .4 2 .8 2.9a2 2 0 01-.5 2.1L7.1 9.9a16 16 0 006 6l1.2-1.2a2 2 0 012.1-.5c.9.4 1.9.7 2.9.8a2 2 0 011.7 2z"/></svg><span>(505) 797-3042<br>(505) 338-4864</span></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="m4 6 8 6 8-6"/></svg><a href="mailto:info@euroclydon.com">info@euroclydon.com</a></li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.2-7-11a7 7 0 0114 0c0 5.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>5325 Wyoming NE, Suite 100<br>Albuquerque, NM 87109</span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Euroclydon Industries, Inc. All rights reserved.</span>
      <span><a href="#">Privacy policy</a> &nbsp;&middot;&nbsp; <a href="#">Terms of use</a></span>
    </div>
  </div>
</footer>

<?php get_footer(); ?>
