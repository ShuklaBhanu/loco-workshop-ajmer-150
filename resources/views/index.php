<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAV -->
<nav id="mainNav">
  <a href="#" class="nav-logo">
    <div class="nav-logo-wheel">⚙</div>
    <span>The Loco Workshop, Ajmer</span>
  </a>
  <ul class="nav-links">
    <li><a href="#legacy">Legacy</a></li>
    <li><a href="#capabilities">Capabilities</a></li>
    <li><a href="#milestones">Milestones</a></li>
    <li><a href="#visit">Visit</a></li>
    <li><a href="#gallery">Gallery</a></li>
  </ul>
  <a href="#visit" class="nav-cta">Plan a Visit</a>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-gear-pattern"></div>

  <!-- Locomotive SVG silhouette -->
  <svg class="hero-loco-svg" viewBox="0 0 800 400" xmlns="http://www.w3.org/2000/svg" fill="none">
    <!-- Wheels -->
    <circle cx="180" cy="320" r="70" stroke="#C9973A" stroke-width="1.5"/>
    <circle cx="180" cy="320" r="52" stroke="#C9973A" stroke-width="0.7"/>
    <circle cx="180" cy="320" r="18" stroke="#C9973A" stroke-width="1"/>
    <circle cx="180" cy="320" r="6" fill="#C9973A" opacity="0.4"/>
    <!-- Spokes -->
    <g stroke="#C9973A" stroke-width="1" opacity="0.7">
      <line x1="180" y1="250" x2="180" y2="268"/><line x1="180" y1="372" x2="180" y2="390"/>
      <line x1="110" y1="320" x2="128" y2="320"/><line x1="232" y1="320" x2="250" y2="320"/>
      <line x1="130" y1="270" x2="143" y2="283"/><line x1="217" y1="357" x2="230" y2="370"/>
      <line x1="130" y1="370" x2="143" y2="357"/><line x1="217" y1="283" x2="230" y2="270"/>
    </g>
    <circle cx="400" cy="320" r="70" stroke="#C9973A" stroke-width="1.5"/>
    <circle cx="400" cy="320" r="52" stroke="#C9973A" stroke-width="0.7"/>
    <circle cx="400" cy="320" r="18" stroke="#C9973A" stroke-width="1"/>
    <circle cx="400" cy="320" r="6" fill="#C9973A" opacity="0.4"/>
    <g stroke="#C9973A" stroke-width="1" opacity="0.7">
      <line x1="400" y1="250" x2="400" y2="268"/><line x1="400" y1="372" x2="400" y2="390"/>
      <line x1="330" y1="320" x2="348" y2="320"/><line x1="452" y1="320" x2="470" y2="320"/>
      <line x1="350" y1="270" x2="363" y2="283"/><line x1="437" y1="357" x2="450" y2="370"/>
      <line x1="350" y1="370" x2="363" y2="357"/><line x1="437" y1="283" x2="450" y2="270"/>
    </g>
    <circle cx="590" cy="340" r="50" stroke="#C9973A" stroke-width="1.2"/>
    <circle cx="590" cy="340" r="36" stroke="#C9973A" stroke-width="0.6"/>
    <circle cx="590" cy="340" r="5" fill="#C9973A" opacity="0.4"/>
    <g stroke="#C9973A" stroke-width="0.8" opacity="0.6">
      <line x1="590" y1="290" x2="590" y2="304"/><line x1="590" y1="376" x2="590" y2="390"/>
      <line x1="540" y1="340" x2="554" y2="340"/><line x1="626" y1="340" x2="640" y2="340"/>
      <line x1="555" y1="305" x2="565" y2="315"/><line x1="615" y1="365" x2="625" y2="375"/>
      <line x1="555" y1="375" x2="565" y2="365"/><line x1="615" y1="305" x2="625" y2="315"/>
    </g>
    <!-- Connecting rod -->
    <line x1="180" y1="320" x2="400" y2="320" stroke="#C9973A" stroke-width="3" opacity="0.5"/>
    <!-- Body -->
    <rect x="130" y="200" width="540" height="130" stroke="#C9973A" stroke-width="1.2"/>
    <!-- Boiler dome -->
    <ellipse cx="520" cy="200" rx="40" ry="18" stroke="#C9973A" stroke-width="1"/>
    <!-- Cab -->
    <rect x="130" y="150" width="140" height="55" stroke="#C9973A" stroke-width="1"/>
    <!-- Cab windows -->
    <rect x="148" y="162" width="38" height="26" stroke="#C9973A" stroke-width="0.8"/>
    <rect x="200" y="162" width="38" height="26" stroke="#C9973A" stroke-width="0.8"/>
    <!-- Chimney -->
    <rect x="600" y="158" width="28" height="44" stroke="#C9973A" stroke-width="1"/>
    <rect x="594" y="154" width="40" height="10" stroke="#C9973A" stroke-width="0.8"/>
    <!-- Steam lines -->
    <path d="M610 150 Q618 120 608 90" stroke="#C9973A" stroke-width="0.7" stroke-dasharray="4 4" opacity="0.5"/>
    <path d="M620 148 Q632 110 628 70" stroke="#C9973A" stroke-width="0.5" stroke-dasharray="3 5" opacity="0.3"/>
    <!-- Track -->
    <line x1="0" y1="390" x2="800" y2="390" stroke="#C9973A" stroke-width="1.5" opacity="0.4"/>
    <line x1="0" y1="398" x2="800" y2="398" stroke="#C9973A" stroke-width="1.5" opacity="0.4"/>
    <!-- Sleepers -->
    <g stroke="#C9973A" stroke-width="1" opacity="0.2">
      <line x1="40" y1="388" x2="40" y2="400"/><line x1="90" y1="388" x2="90" y2="400"/>
      <line x1="140" y1="388" x2="140" y2="400"/><line x1="190" y1="388" x2="190" y2="400"/>
      <line x1="240" y1="388" x2="240" y2="400"/><line x1="290" y1="388" x2="290" y2="400"/>
      <line x1="340" y1="388" x2="340" y2="400"/><line x1="390" y1="388" x2="390" y2="400"/>
      <line x1="440" y1="388" x2="440" y2="400"/><line x1="490" y1="388" x2="490" y2="400"/>
      <line x1="540" y1="388" x2="540" y2="400"/><line x1="590" y1="388" x2="590" y2="400"/>
      <line x1="640" y1="388" x2="640" y2="400"/><line x1="690" y1="388" x2="690" y2="400"/>
      <line x1="740" y1="388" x2="740" y2="400"/>
    </g>
    <!-- Buffer beam -->
    <rect x="670" y="240" width="20" height="60" stroke="#C9973A" stroke-width="0.8"/>
    <rect x="688" y="252" width="14" height="8" stroke="#C9973A" stroke-width="0.7"/>
    <rect x="688" y="270" width="14" height="8" stroke="#C9973A" stroke-width="0.7"/>
  </svg>

  <div class="hero-content">
    <div class="hero-eyebrow">Ajmer, Rajasthan · Est. 1876</div>
    <h1 class="hero-title">Forged in<br/><em>Steel.</em><br/>Powered by<br/>Legacy.</h1>
    <p class="hero-title-sub">150 years of building India's iron highways</p>
    <div class="hero-actions">
      <a href="#visit" class="btn-primary">Visit the Workshop</a>
      <a href="#legacy" class="btn-ghost">Our 150-Year Story</a>
    </div>
  </div>

  <div class="hero-badge">
    <div class="hero-badge-ring">
      <div class="hero-badge-num">150</div>
      <div class="hero-badge-label">Years of<br/>Excellence<br/>1876 – 2026</div>
    </div>
  </div>

  <div class="hero-scroll">
    <div class="scroll-line"></div>
    Scroll to explore
  </div>
</section>

<!-- STATS STRIP -->
<div class="stats-strip">
  <div class="stat-item">
    <div class="stat-num">1876</div>
    <div class="stat-label">Year<br/>Founded</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">150</div>
    <div class="stat-label">Years of<br/>Legacy</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">5000+</div>
    <div class="stat-label">Locomotives<br/>Overhauled</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">3000+</div>
    <div class="stat-label">Skilled<br/>Workforce</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">175</div>
    <div class="stat-label">Acres of<br/>Workshop</div>
  </div>
</div>

<!-- LEGACY STORY -->
<section id="legacy">
  <div class="legacy">
    <div class="legacy-visual reveal">
      <div class="legacy-img-outer">
        <div class="legacy-img-inner">
          <!-- Detailed steam loco illustration -->
          <svg viewBox="0 0 340 380" xmlns="http://www.w3.org/2000/svg" fill="none">
            <!-- Large driving wheels -->
            <circle cx="170" cy="280" r="62" stroke="#C9973A" stroke-width="1.5"/>
            <circle cx="170" cy="280" r="46" stroke="#C9973A" stroke-width="0.7"/>
            <circle cx="170" cy="280" r="14" stroke="#C9973A" stroke-width="1.2"/>
            <circle cx="170" cy="280" r="5" fill="#C9973A" opacity="0.5"/>
            <g stroke="#C9973A" stroke-width="1.2" opacity="0.7">
              <line x1="170" y1="218" x2="170" y2="234"/><line x1="170" y1="326" x2="170" y2="342"/>
              <line x1="108" y1="280" x2="124" y2="280"/><line x1="216" y1="280" x2="232" y2="280"/>
              <line x1="126" y1="236" x2="138" y2="248"/><line x1="202" y1="312" x2="214" y2="324"/>
              <line x1="126" y1="324" x2="138" y2="312"/><line x1="202" y1="248" x2="214" y2="236"/>
            </g>
            <!-- Small front wheel -->
            <circle cx="60" cy="300" r="36" stroke="#C9973A" stroke-width="1.2"/>
            <circle cx="60" cy="300" r="24" stroke="#C9973A" stroke-width="0.6"/>
            <circle cx="60" cy="300" r="5" fill="#C9973A" opacity="0.4"/>
            <g stroke="#C9973A" stroke-width="0.8" opacity="0.6">
              <line x1="60" y1="264" x2="60" y2="276"/><line x1="60" y1="324" x2="60" y2="336"/>
              <line x1="24" y1="300" x2="36" y2="300"/><line x1="84" y1="300" x2="96" y2="300"/>
              <line x1="34" y1="274" x2="43" y2="283"/><line x1="77" y1="317" x2="86" y2="326"/>
              <line x1="34" y1="326" x2="43" y2="317"/><line x1="77" y1="283" x2="86" y2="274"/>
            </g>
            <!-- Rear wheel -->
            <circle cx="280" cy="300" r="36" stroke="#C9973A" stroke-width="1.2"/>
            <circle cx="280" cy="300" r="24" stroke="#C9973A" stroke-width="0.6"/>
            <circle cx="280" cy="300" r="5" fill="#C9973A" opacity="0.4"/>
            <!-- Connecting rod -->
            <line x1="60" y1="280" x2="280" y2="280" stroke="#C9973A" stroke-width="2.5" opacity="0.4"/>
            <!-- Crank pin -->
            <circle cx="190" cy="260" r="7" stroke="#C9973A" stroke-width="1" fill="rgba(201,151,58,0.1)"/>
            <!-- Boiler / body -->
            <rect x="40" y="180" width="260" height="110" stroke="#C9973A" stroke-width="1.2"/>
            <!-- Boiler barrel rings -->
            <line x1="110" y1="180" x2="110" y2="290" stroke="#C9973A" stroke-width="0.5" opacity="0.4"/>
            <line x1="180" y1="180" x2="180" y2="290" stroke="#C9973A" stroke-width="0.5" opacity="0.4"/>
            <line x1="240" y1="180" x2="240" y2="290" stroke="#C9973A" stroke-width="0.5" opacity="0.4"/>
            <!-- Cab -->
            <rect x="40" y="130" width="100" height="55" stroke="#C9973A" stroke-width="1"/>
            <!-- Cab roof -->
            <path d="M36 130 L144 130" stroke="#C9973A" stroke-width="1.5"/>
            <!-- Windows -->
            <rect x="56" y="140" width="30" height="22" rx="1" stroke="#C9973A" stroke-width="0.8"/>
            <rect x="98" y="140" width="30" height="22" rx="1" stroke="#C9973A" stroke-width="0.8"/>
            <!-- Dome -->
            <ellipse cx="220" cy="180" rx="28" ry="12" stroke="#C9973A" stroke-width="1"/>
            <path d="M192 180 Q192 156 220 148 Q248 156 248 180" stroke="#C9973A" stroke-width="0.8"/>
            <!-- Safety valves -->
            <rect x="200" y="140" width="8" height="18" stroke="#C9973A" stroke-width="0.7"/>
            <rect x="232" y="140" width="8" height="18" stroke="#C9973A" stroke-width="0.7"/>
            <!-- Chimney -->
            <rect x="280" y="128" width="22" height="55" stroke="#C9973A" stroke-width="1"/>
            <rect x="274" y="122" width="34" height="10" stroke="#C9973A" stroke-width="0.8"/>
            <!-- Steam puffs -->
            <path d="M291 118 Q296 96 289 74" stroke="#C9973A" stroke-width="0.8" stroke-dasharray="3,4" opacity="0.5"/>
            <path d="M298 116 Q308 88 304 58" stroke="#C9973A" stroke-width="0.6" stroke-dasharray="2,5" opacity="0.3"/>
            <path d="M283 120 Q274 100 278 80" stroke="#C9973A" stroke-width="0.5" stroke-dasharray="2,5" opacity="0.25"/>
            <!-- Headlight -->
            <circle cx="300" cy="230" r="12" stroke="#C9973A" stroke-width="0.8"/>
            <circle cx="300" cy="230" r="6" stroke="#C9973A" stroke-width="0.5"/>
            <!-- Buffer -->
            <rect x="308" y="250" width="18" height="50" stroke="#C9973A" stroke-width="0.8"/>
            <!-- Track -->
            <line x1="0" y1="336" x2="340" y2="336" stroke="#C9973A" stroke-width="1.5" opacity="0.35"/>
            <line x1="0" y1="344" x2="340" y2="344" stroke="#C9973A" stroke-width="1.5" opacity="0.35"/>
            <!-- Sleepers -->
            <g stroke="#C9973A" stroke-width="0.8" opacity="0.18">
              <line x1="20" y1="334" x2="20" y2="346"/><line x1="55" y1="334" x2="55" y2="346"/>
              <line x1="90" y1="334" x2="90" y2="346"/><line x1="125" y1="334" x2="125" y2="346"/>
              <line x1="160" y1="334" x2="160" y2="346"/><line x1="195" y1="334" x2="195" y2="346"/>
              <line x1="230" y1="334" x2="230" y2="346"/><line x1="265" y1="334" x2="265" y2="346"/>
              <line x1="300" y1="334" x2="300" y2="346"/>
            </g>
            <!-- Ornamental border -->
            <rect x="4" y="4" width="332" height="372" stroke="#C9973A" stroke-width="0.5" opacity="0.2"/>
            <!-- Workshop building in background -->
            <rect x="10" y="60" width="60" height="90" stroke="#C9973A" stroke-width="0.5" opacity="0.15"/>
            <rect x="20" y="50" width="40" height="18" stroke="#C9973A" stroke-width="0.5" opacity="0.15"/>
          </svg>
        </div>
      </div>
      <div class="year-badge">
        <div class="year-badge-num">1876</div>
        <div class="year-badge-label">Founded</div>
      </div>
    </div>

    <div>
      <div class="section-tag reveal">Our Story</div>
      <h2 class="section-heading reveal rd1">Built on<br/>Iron,<br/><em>Driven by</em><br/><em>Purpose</em></h2>
      <div class="gold-rule reveal rd1"></div>
      <p class="section-body reveal rd2">
        Established in 1876 under the Rajputana-Malwa Railway, The Loco Workshop Ajmer stands as one of the oldest and most distinguished railway workshops in Asia. For 150 years, it has been the beating heart of Indian Railways — manufacturing, overhauling and modernising the locomotives that connect a billion lives.
      </p>
      <p class="section-body reveal rd2" style="margin-top:18px;">
        From steam to diesel, from the colonial era to an independent republic, through partition and progress — every chapter of India's modern story has been powered, in part, by the forges of Ajmer.
      </p>

      <!-- Timeline -->
      <div class="legacy-timeline reveal rd3">
        <div class="timeline-item">
          <div class="timeline-year">1876</div>
          <div>
            <div class="timeline-title">Rajputana-Malwa Railway</div>
            <div class="timeline-text">Workshop established to service the growing rail network across Rajputana under the British Raj.</div>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-year">1944</div>
          <div>
            <div class="timeline-title">Western Railway Integration</div>
            <div class="timeline-text">Consolidated under the Western Railway zone — expanded capacity and overhauled thousands of steam engines.</div>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-year">1990s</div>
          <div>
            <div class="timeline-title">Diesel Modernisation</div>
            <div class="timeline-text">Transitioned from steam to diesel locomotive overhaul, becoming a centre of excellence for diesel traction.</div>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-year">2026</div>
          <div>
            <div class="timeline-title">Sesquicentennial — 150 Years</div>
            <div class="timeline-text">A landmark anniversary celebrating a century and a half of engineering excellence, innovation and national service.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CAPABILITIES -->
<section class="capabilities" id="capabilities">
  <div class="cap-header">
    <div>
      <div class="section-tag reveal">What We Do</div>
      <h2 class="section-heading reveal rd1">Engineering<br/><em>Excellence</em></h2>
    </div>
    <p class="section-body reveal" style="max-width:360px;">
      From precision machining to full locomotive overhauls — our workshops command every discipline of railway engineering, refined across 150 years.
    </p>
  </div>
  <div class="cap-grid">
    <div class="cap-card reveal">
      <div class="cap-card-bg bg-forge"></div>
      <div class="cap-card-hatch"></div>
      <div class="cap-card-overlay"></div>
      <div class="cap-card-num">01</div>
      <div class="cap-card-content">
        <div class="cap-card-icon">🔧</div>
        <div class="cap-card-tag">Primary Overhaul</div>
        <h3 class="cap-card-title">Locomotive<br/>Overhaul &<br/>Rehabilitation</h3>
        <p class="cap-card-desc">Comprehensive Periodic Overhauling (POH) of diesel and electric locomotives — rebuilding every component to restore peak performance and extend operational life.</p>
        <a href="#" class="cap-link">Learn more <span>→</span></a>
      </div>
    </div>
    <div class="cap-card reveal rd1">
      <div class="cap-card-bg bg-machine"></div>
      <div class="cap-card-hatch"></div>
      <div class="cap-card-overlay"></div>
      <div class="cap-card-num">02</div>
      <div class="cap-card-content">
        <div class="cap-card-icon">⚙️</div>
        <div class="cap-card-tag">Precision Engineering</div>
        <h3 class="cap-card-title">Machine Shop &<br/>Component<br/>Manufacturing</h3>
        <p class="cap-card-desc">State-of-the-art CNC machining, forge works and foundry operations producing precision railway components for the national fleet.</p>
        <a href="#" class="cap-link">Learn more <span>→</span></a>
      </div>
    </div>
    <div class="cap-card reveal rd2">
      <div class="cap-card-bg bg-paint"></div>
      <div class="cap-card-hatch"></div>
      <div class="cap-card-overlay"></div>
      <div class="cap-card-num">03</div>
      <div class="cap-card-content">
        <div class="cap-card-icon">🏗️</div>
        <div class="cap-card-tag">Modernisation</div>
        <h3 class="cap-card-title">Loco Upgrades &<br/>Technology<br/>Retrofit</h3>
        <p class="cap-card-desc">Upgrading ageing diesel fleet with modern electronics, improved braking systems and fuel efficiency enhancements — future-proofing India's traction assets.</p>
        <a href="#" class="cap-link">Learn more <span>→</span></a>
      </div>
    </div>
  </div>
</section>

<!-- QUOTE -->
<div class="quote-band">
  <div class="quote-bg-num">"</div>
  <p class="quote-text reveal">"The railways are the lifeline of the nation — and behind every locomotive runs the soul of Ajmer."</p>
  <div class="quote-attr reveal rd1">— Celebrating 150 Years · 1876–2026</div>
</div>

<!-- MILESTONES -->
<section class="milestones" id="milestones">
  <div class="milestone-header">
    <div class="section-tag reveal">150 Years in Numbers</div>
    <h2 class="section-heading reveal rd1">A Century &<br/>Half of <em>Milestones</em></h2>
  </div>
  <div class="milestone-track">
    <div class="ms-card reveal">
      <div class="ms-icon">🚂</div>
      <div class="ms-year">1876</div>
      <div class="ms-title">Founded under Rajputana-Malwa Railway</div>
      <div class="ms-desc">The first workshops were established in Ajmer as the rail network expanded across the Rajputana region under British administration.</div>
    </div>
    <div class="ms-card reveal rd1">
      <div class="ms-icon">⚒️</div>
      <div class="ms-year">1920s</div>
      <div class="ms-title">Steam Age Expansion</div>
      <div class="ms-desc">Peak steam era — the workshop overhauled over 200 steam locomotives annually, with a workforce of over 8,000 artisans and engineers.</div>
    </div>
    <div class="ms-card reveal rd2">
      <div class="ms-icon">🇮🇳</div>
      <div class="ms-year">1947</div>
      <div class="ms-title">Independent India's Workshop</div>
      <div class="ms-desc">Post-independence, the workshop became a symbol of self-reliance — continuing operations under the new Indian Railways administration.</div>
    </div>
    <div class="ms-card reveal rd3">
      <div class="ms-icon">🏆</div>
      <div class="ms-year">2026</div>
      <div class="ms-title">Sesquicentennial Celebrations</div>
      <div class="ms-desc">150 years of unbroken service — marked with national recognition, a heritage museum, and the commissioning of a next-gen overhaul facility.</div>
    </div>
  </div>
</section>

<!-- ANNIVERSARY BAND -->
<div class="anniversary-band">
  <div class="ab-left">
    Celebrating <em>150 years</em><br/>of building<br/>India's railways
  </div>
  <div class="ab-right">
    <div class="ab-tag">Sesquicentennial · 1876 – 2026</div>
    <div class="ab-num">150</div>
  </div>
</div>

<!-- VISIT -->
<section class="visit" id="visit">
  <div class="visit-inner">
    <div>
      <div class="section-tag reveal">Plan Your Visit</div>
      <h2 class="section-heading reveal rd1">Witness<br/><em>History</em><br/>in Motion</h2>
      <div class="gold-rule reveal rd1"></div>
      <p class="section-body reveal rd2">Open to the public through guided heritage tours and the newly inaugurated 150-year anniversary museum — a tribute to the artisans, engineers and railwaymen who forged modern India.</p>
      <div class="visit-info-grid">
        <div class="reveal rd1">
          <div class="vi-label">Open Days</div>
          <div class="vi-value">Tuesday – Sunday</div>
        </div>
        <div class="reveal rd2">
          <div class="vi-label">Tour Hours</div>
          <div class="vi-value">9:00 AM – 5:00 PM</div>
        </div>
        <div class="reveal rd1">
          <div class="vi-label">Location</div>
          <div class="vi-value">Railway Colony Road,<br/>Ajmer, Rajasthan 305001</div>
        </div>
        <div class="reveal rd2">
          <div class="vi-label">Nearest Station</div>
          <div class="vi-value">Ajmer Junction<br/>0.8 km away</div>
        </div>
        <div class="reveal rd1">
          <div class="vi-label">Group Bookings</div>
          <div class="vi-value">Min. 15 persons,<br/>advance required</div>
        </div>
        <div class="reveal rd2">
          <div class="vi-label">Dress Code</div>
          <div class="vi-value">Closed-toe shoes<br/>mandatory (workshop)</div>
        </div>
      </div>
    </div>
    <div>
      <div class="visit-card reveal rd2">
        <div class="visit-card-header">Book Your Experience</div>
        <div class="visit-card-body">
          <div class="ticket-row">
            <div>
              <div class="ticket-name">Heritage Museum Tour</div>
              <div class="ticket-sub">150-year anniversary exhibition</div>
            </div>
            <div class="ticket-price">₹50</div>
          </div>
          <div class="ticket-row">
            <div>
              <div class="ticket-name">Workshop Floor Tour</div>
              <div class="ticket-sub">Live overhaul & machining bays</div>
            </div>
            <div class="ticket-price">₹100</div>
          </div>
          <div class="ticket-row">
            <div>
              <div class="ticket-name">Student Group Tour</div>
              <div class="ticket-sub">Educational — engineering colleges</div>
            </div>
            <div class="ticket-price">₹25</div>
          </div>
          <div class="ticket-row">
            <div>
              <div class="ticket-name">Full Day Experience</div>
              <div class="ticket-sub">Museum + workshop + steam display</div>
            </div>
            <div class="ticket-price">₹200</div>
          </div>
        </div>
        <div class="visit-card-footer">
          <button class="visit-btn">Reserve Your Visit →</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section class="gallery" id="gallery">
  <div class="gallery-header">
    <div>
      <div class="section-tag reveal">Through the Lens</div>
      <h2 class="section-heading reveal rd1">Workshop<br/><em>Gallery</em></h2>
    </div>
    <a href="#" class="btn-ghost reveal" style="margin-bottom:6px;">View All →</a>
  </div>
  <div class="gallery-track">
    <div class="g-item"><div class="g-item-bg gi1"></div><div class="g-item-lines"></div><div class="g-item-label">The Erecting Shop, c.1920</div></div>
    <div class="g-item" style="flex:0 0 220px;aspect-ratio:2/3;align-self:flex-end;"><div class="g-item-bg gi2"></div><div class="g-item-lines"></div><div class="g-item-label">Steam Locomotive No. 42</div></div>
    <div class="g-item"><div class="g-item-bg gi3"></div><div class="g-item-lines"></div><div class="g-item-label">Forge & Foundry Works</div></div>
    <div class="g-item" style="flex:0 0 260px;"><div class="g-item-bg gi4"></div><div class="g-item-lines"></div><div class="g-item-label">The Machine Shop Today</div></div>
    <div class="g-item" style="flex:0 0 200px;aspect-ratio:2/3;align-self:center;"><div class="g-item-bg gi5"></div><div class="g-item-lines"></div><div class="g-item-label">150th Anniversary Ceremony</div></div>
  </div>
</section>

<!-- FOOTER -->



</body>