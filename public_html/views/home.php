<section class="corporate-hero">
    <video class="hero-reel" autoplay muted loop playsinline poster="<?= e(url('assets/pandbox-operations-poster.jpg')) ?>" preload="metadata" aria-label="Pandbox software operations workflow">
        <source src="<?= e(url('assets/pandbox-operations.mp4')) ?>" type="video/mp4">
    </video>
    <button class="hero-reel-toggle" type="button" aria-label="Pause background video" aria-pressed="false"><i class="bi bi-pause-fill"></i><span>Pause</span></button>
    <div class="hero-operations" aria-hidden="true">
        <div class="operations-window">
            <div class="window-bar"><span></span><span></span><span></span><b>Pandbox / Operations</b></div>
            <div class="terminal-line"><em>01</em><code>AI agent → lead qualification</code><strong>LIVE</strong></div>
            <div class="terminal-line"><em>02</em><code>API gateway → PostgreSQL</code><strong>SYNC</strong></div>
            <div class="terminal-line"><em>03</em><code>QA suite → deployment</code><strong>PASS</strong></div>
            <div class="operations-chart"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        </div>
        <div class="operations-status"><span>System uptime</span><strong>99.98%</strong><small>All services operational</small></div>
    </div>
    <div class="container hero-content">
        <p class="hero-kicker">Pandbox Inc. / Digital &amp; Infrastructure</p>
        <h1><span>Unboxing Hope</span><br> in Technology.</h1>
        <p class="hero-intro">Software, AI, cloud operations, research, and physical infrastructure designed as one dependable operating system.</p>
        <div class="hero-actions">
            <a class="button button-gold" href="<?= e(url('services')) ?>">Explore services <i class="bi bi-arrow-down"></i></a>
            <a class="button button-outline" href="<?= e(url('contact')) ?>">Book a demo</a>
        </div>
    </div>
</section>

<section class="proof-strip">
    <div class="container proof-grid">
        <div><strong>AI + Software</strong><span>Agents, APIs, Django, QA</span></div>
        <div><strong>Cloud Operations</strong><span>CI/CD, containers, DBA</span></div>
        <div><strong>Field Systems</strong><span>PV, CCTV, IoT, electrical</span></div>
    </div>
</section>

<section class="section section-impact">
    <div class="container impact-grid">
        <div><strong>1000+</strong><span>Digital Products</span></div>
        <div><strong>9+</strong><span>Years Experience</span></div>
        <div><strong>30+</strong><span>Cloud Solutions</span></div>
        <div><strong>100%</strong><span>Client Focus</span></div>
    </div>
</section>

<?php if ($projects !== []): ?>
    <section class="section section-soft" id="completed-projects">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Projects completed</p>
                <h2>Work built for real-world impact.</h2><a class="text-link" href="<?= e(url('projects')) ?>">View all projects <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-grid">
                <?php foreach ($projects as $project): ?>
                    <article class="content-card"><span class="category"><?= e(ucfirst($project['project_type'])) ?></span>
                        <h3><?= e($project['title']) ?></h3>
                        <p><?= e($project['summary']) ?></p><span class="meta"><?= e($project['location']) ?><?= $project['project_year'] ? ' / ' . e($project['project_year']) : '' ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($posts !== []): ?>
    <section class="section" id="latest-articles">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">From the blog</p>
                <h2>Latest ideas and field notes.</h2><a class="text-link" href="<?= e(url('blog')) ?>">Read all articles <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="content-card"><?php if ($post['category_name']): ?><span class="category"><?= e($post['category_name']) ?></span><?php endif; ?><h3><a href="<?= e(url('blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
                        <p><?= e($post['summary']) ?></p><span class="meta"><?= e(formatted_date($post['published_at'])) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="capabilities-band" id="offerings">
    <div class="container">
        <div class="capability-heading">
            <p class="eyebrow">Priority capabilities</p>
            <h2>Software intelligence meets physical infrastructure.</h2>
        </div>
        <div class="capability-layout">
            <div class="capability-intro">
                <p class="lead">Pandbox operates across the full stack: the interface people use, the data systems behind it, and the energy and field infrastructure beneath it.</p><a class="text-link" href="<?= e(url('services')) ?>">View every capability <i class="bi bi-arrow-right"></i></a>
            </div>
            <ol class="capability-list">
                <li><span>01</span>
                    <div>
                        <h3>AI Chatbots &amp; Agents</h3>
                        <p>Lead capture, operations workflows, and always-on customer response.</p>
                    </div>
                </li>
                <li><span>02</span>
                    <div>
                        <h3>QA, SDET &amp; Cloud</h3>
                        <p>Testing systems, CI/CD, containers, APIs, and dependable releases.</p>
                    </div>
                </li>
                <li><span>03</span>
                    <div>
                        <h3>DBA &amp; Data Engineering</h3>
                        <p>PostgreSQL operations, indexing, integrations, storage, and analytics.</p>
                    </div>
                </li>
                <li><span>04</span>
                    <div>
                        <h3>PV, IoT &amp; Field Systems</h3>
                        <p>Solar design, electricals, CCTV, telemetry, commissioning, and field proof.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>
</section>

<section class="infrastructure-band">
    <div class="container infrastructure-layout">
        <div class="infrastructure-media"><img src="<?= e(url('assets/pandbox-flyer.png')) ?>" alt="Pandbox digital and sustainable infrastructure capability"></div>
        <div class="infrastructure-copy">
            <p class="eyebrow">Physical + digital</p>
            <h2>Infrastructure you can inspect, measure, and maintain.</h2>
            <p>PV system design, electrical systems, CCTV, and IoT instrumentation become a connected physical twin for software operations.</p>
            <dl>
                <div>
                    <dt>4</dt>
                    <dd>Connected disciplines</dd>
                </div>
                <div>
                    <dt>End-to-end</dt>
                    <dd>Design through delivery</dd>
                </div>
            </dl>
        </div>
    </div>
</section>

<section class="section technology-section">
    <div class="container panel">
        <div class="section-intro">
            <p class="eyebrow">Built with the right tools</p>
            <h2>Our technology stack</h2>
            <p>Modern, proven technologies for dependable and future-ready work.</p>
        </div>
        <div class="technology-grid">
            <?php foreach (['Python', 'C++', 'SQL', 'R', 'VS Code', 'PyCharm', 'WSL', 'Linux', 'AWS', 'Azure', 'Google Cloud', 'Docker', 'Kubernetes', 'Django', 'PV systems', 'Git', 'SketchUp', 'HOMER', 'LLMs', 'Word', 'PowerPoint'] as $technology): ?>
                <span><?= e($technology) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="contact-banner">
    <div class="container banner-inner">
        <div>
            <p class="eyebrow">Have a project in mind?</p>
            <h2>Let's make it happen.</h2>
            <p>Call or text us for inquiries, quotations, and project consultations.</p>
        </div>
        <a class="banner-phone" href="tel:0726785925"><i class="bi bi-telephone-fill"></i><span>CALL / TEXT<strong>0726 789 525</strong></span></a>
    </div>
</section>

<?php if ($jobs !== []): ?>
    <section class="section section-soft">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Careers</p>
                <h2>Grow with Pandbox Inc.</h2><a class="text-link" href="<?= e(url('careers')) ?>">View opportunities <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-grid">
                <?php foreach ($jobs as $job): ?>
                    <article class="content-card">
                        <h3><?= e($job['title']) ?></h3>
                        <p><?= e($job['location']) ?> / <?= e(ucwords(str_replace('_', '-', $job['employment_type']))) ?></p><a class="text-link" href="<?= e(url('careers/' . $job['slug'])) ?>">See role <i class="bi bi-arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>